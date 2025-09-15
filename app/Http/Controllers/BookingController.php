<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Movie;
use App\Models\Show;
use App\Models\Hall;
use App\Models\Seat;
use App\Models\Booking;
use App\Models\BookingDetail;
use App\Models\Payment;
use App\Models\Point;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Services\PaymentGateway\PaymentGatewayFactory;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $movie_id = $request->movie_id;
        $movie = Movie::findOrFail($movie_id);

        $shows = Show::where('movie_id', $movie_id)
            ->whereHas('hall', function ($q) {
                $q->whereNull('deleted_at');
            })
            ->get();

        $today = Carbon::today();
        $shows = $shows->filter(function ($show) use ($today) {
            $showDate = Carbon::parse($show->show_time)->startOfDay();

            return $showDate->gte($today);
        });

        return view('booking.index', compact('movie', 'shows'));
    }

    public function seat(Request $request)
    {
        $show_id = $request->show_id;
        $show = Show::findOrFail($show_id);

        $hall = Hall::findOrFail($show->hall_id);
        if (!$hall || $hall->trashed()) {
            abort(404, 'Hall not available.');
        }

        $seats = Seat::where('hall_id', $hall->id)
            ->orderBy('seat_row')
            ->orderBy('seat_number')
            ->get()
            ->groupBy('seat_row');

        $bookedSeatIds = BookingDetail::whereHas('booking', function ($q) use ($show) {
            $q->where('show_id', $show->id)->where('status', 'confirmed');
        })
            ->pluck('seat_id')
            ->unique()
            ->toArray();

        $soldIds = [];
        if (!empty($bookedSeatIds)) {
            $bookedSeats = Seat::whereIn('id', $bookedSeatIds)->get();
            foreach ($bookedSeats as $s) {
                $label = strtoupper($s->seat_row) . str_pad($s->seat_number, 2, '0', STR_PAD_LEFT);
                $soldIds[] = $label;
            }
            $soldIds = array_values(array_unique($soldIds));
        }

        return view('booking.seat', compact('show', 'hall', 'seats', 'soldIds'));
    }

    public function confirm(Request $request)
    {
        $userId = Auth::id();

        $request->validate([
            'selected_seats' => 'required|string',
            'total_price' => 'required|numeric',
            'payment_method' => 'required|in:card,ewallet,online_banking,stripe',
            'show_id' => 'required|integer',
            'point_used' => 'integer',
            'cardname'   => 'required_if:payment_method,card',
            'cardnumber' => 'required_if:payment_method,card',
            'expmonth'   => 'required_if:payment_method,card',
            'expyear'    => 'required_if:payment_method,card',
            'cvv'        => 'required_if:payment_method,card',
            'provider'   => 'required_if:payment_method,ewallet',
            'phone'      => 'required_if:payment_method,ewallet',
            'bankName'      => 'required_if:payment_method,online_banking',
            'accountNumber' => 'required_if:payment_method,online_banking',
            'stripe_payment_method' => 'required_if:payment_method,stripe',
        ]);

        $point_used = $request->point_used ?? 0;

        $rawLabels = array_filter(array_map('trim', explode(',', $request->selected_seats)));
        $seatLabels = array_map(function ($s) {
            return strtoupper(str_replace(' ', '', $s));
        }, $rawLabels);

        if (empty($seatLabels)) {
            return back()->with('error', 'No seats selected.');
        }

        $point = Point::where('user_id', $userId)->first();
        if (!$point) {
            return back()->with('error', 'Points not found.');
        }
        if ($point_used > $point->points) {
            return back()->with('error', 'Not enough points.');
        }

        $show = Show::findOrFail($request->show_id);
        $hallId = $show->hall_id;

        DB::beginTransaction();
        try {
            $seatIds = [];
            $labelToSeatId = [];
            foreach ($seatLabels as $label) {
                if (!preg_match('/^([A-Z]+)(\d+)$/i', $label, $m)) {
                    throw new \Exception("Invalid seat label: {$label}");
                }
                $row = strtoupper($m[1]);
                $number = ltrim($m[2], '0') ?: 0;

                $seatModel = Seat::where('hall_id', $hallId)
                    ->where('seat_row', $row)
                    ->where('seat_number', $number)
                    ->first();

                if (!$seatModel) {
                    throw new \Exception("Seat not found in DB for label {$label}");
                }

                $seatIds[] = $seatModel->id;
                $labelToSeatId[$label] = $seatModel->id;
            }

            $seatIds = array_values(array_unique($seatIds));
            if (count($seatIds) === 0) {
                throw new \Exception('No valid seats to book.');
            }

            $conflictingSeatIds = BookingDetail::whereIn('seat_id', $seatIds)
                ->whereHas('booking', function ($q) use ($show) {
                    $q->where('show_id', $show->id)->where('status', 'confirmed');
                })
                ->pluck('seat_id')->unique()->toArray();

            if (!empty($conflictingSeatIds)) {
                $conflictingLabels = [];
                foreach ($labelToSeatId as $lbl => $sid) {
                    if (in_array($sid, $conflictingSeatIds)) {
                        $conflictingLabels[] = $lbl;
                    }
                }
                throw new \Exception('Some seats are already taken: ' . implode(', ', $conflictingLabels));
            }

            $booking = Booking::create([
                'user_id' => $userId,
                'show_id' => $show->id,
                'total_price' => $request->total_price,
                'status' => 'confirmed',
            ]);

            if ($point_used > 0) {
                $point->log_reason = 'Used on Booking';
                $point->log_from_id = $booking->id;
                $point->log_from_type = 'booking';
                $point->decrement('points', $point_used);
            }

            $perSeatPrice = count($seatIds) ? $request->total_price / count($seatIds) : 0;
            foreach ($seatIds as $sid) {
                BookingDetail::create([
                    'booking_id' => $booking->id,
                    'seat_id' => $sid,
                    'price' => $perSeatPrice,
                ]);
            }

            $point_multipler = 1;
            if (!empty($request->applied_code)) {
                $discount = \App\Models\DiscountCode::where('code', $request->applied_code)->first();
                if ($discount) {
                    // Lock & fetch ONE unused voucher for this user+discount

                    $voucher = \App\Models\UserVoucher::where('user_id', $userId)
                        ->where('discount_id', $discount->id)
                        ->whereNull('used_at')
                        ->where(function ($q) {
                            // treat non-"used" as eligible; if you only store 'active' or null, this covers both
                            $q->whereNull('status')->orWhere('status', '!=', 'used');
                        })
                        ->orderBy('id')           // choose the earliest claimed
                        ->lockForUpdate()         // prevent race conditions
                        ->first();
                    if ($voucher) {
                        $voucher->used_at = now();
                        $voucher->status  = 'used';
                        $voucher->save();
                        $point_multipler = $discount->type == "reward_multiplier" ?  (int) $discount->value ?? 1 : 1;
                    }
                }
            }

            $payment = null;

            if ($request->payment_method === 'stripe') {
                \Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));

                $paymentIntent = \Stripe\PaymentIntent::create([
                    'amount' => intval($request->total_price * 100),
                    'currency' => 'myr',
                    'payment_method' => $request->stripe_payment_method,
                    'confirm' => true,
                    'payment_method_types' => ['card'],
                ]);


                if ($paymentIntent->status !== 'succeeded') {
                    throw new \Exception('Stripe payment failed.');
                }

                $payment = Payment::create([
                    'booking_id' => $booking->id,
                    'payment_method' => $request->payment_method,
                    'amount' => $request->total_price,
                    'payment_date' => Carbon::now(),
                    'status' => 'completed',
                ]);
            } else {
                $gateway = PaymentGatewayFactory::create($request->payment_method);

                $gatewayData = [
                    'cardnumber'     => $request->cardnumber,
                    'expmonth'       => $request->expmonth,
                    'expyear'        => $request->expyear,
                    'cvv'            => $request->cvv,
                    'provider'       => $request->provider,
                    'phone'          => $request->phone,
                    'bankName'       => $request->bankName,
                    'accountNumber'  => $request->accountNumber,
                    'amount'         => (float) $request->total_price,
                ];

                $gatewayResponse = $gateway->pay($gatewayData);

                if (!$gatewayResponse) {
                    throw new \Exception('Payment gateway returned failure or empty response.');
                }

                $payment = Payment::create([
                    'booking_id' => $booking->id,
                    'payment_method' => $request->payment_method,
                    'amount' => $request->total_price,
                    'payment_date' => Carbon::now(),
                    'status' => 'completed',
                ]);
            }

            // --- earn points ---
            $point_earned = floor($request->total_price) * $point_multipler;
            $point->log_reason = 'Earned on Booking';
            $point->log_from_id = $booking->id;
            $point->log_from_type = 'booking';
            $point->increment('points', $point_earned);

            DB::commit();

            return redirect()->route('booking.history', $booking->id)
                ->with('success', "Payment successful!")
                ->with('booking_id', $booking->id);
        } catch (\Exception $e) {
            \Log::error('Stripe error: ' . $e->getMessage());

            DB::rollBack();
            return back()->with('error', 'Booking failed: ' . $e->getMessage());
        }
    }

    public function history()
    {
        $userId = Auth::id();

        $bookings = Booking::with(['show.movie', 'show.hall', 'payment'])
            ->where('user_id', $userId)
            ->orderByDesc('created_at')
            ->get();

        return view('booking.history', compact('bookings'));
    }

    public function historyDetail($id)
    {
        $userId = Auth::id();

        $booking = Booking::with(['show.movie', 'show.hall', 'bookingDetails.seat', 'payment'])
            ->where('user_id', $userId)
            ->findOrFail($id);

        return view('booking.history_detail', compact('booking'));
    }
}
