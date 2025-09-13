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

class BookingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $movie_id = $request->movie_id;
        $movie = Movie::findOrFail($movie_id);

        // Get all shows for this movie
        $shows = Show::where('movie_id', $movie_id)->get();

        // Filter: remove shows before today (yesterday or older)
        $today = Carbon::today();
        $shows = $shows->filter(function ($show) use ($today) {
            $showDate = Carbon::parse($show->show_time)->startOfDay();

            // Keep if show date is today or later
            return $showDate->gte($today);
        });

        return view('booking.index', compact('movie', 'shows'));
    }

    public function seat(Request $request)
    {
        // Expect ?show_id=123
        $show_id = $request->show_id;
        $show = Show::findOrFail($show_id);

        $hall = Hall::findOrFail($show->hall_id);

        // seats grouped by row (same structure you already use)
        $seats = Seat::where('hall_id', $hall->id)->orderBy('seat_row')->orderBy('seat_number')->get()->groupBy('seat_row');

        // Get booked seat IDs for this particular show (only confirmed bookings)
        $bookedSeatIds = BookingDetail::whereHas('booking', function ($q) use ($show) {
            $q->where('show_id', $show->id)->where('status', 'confirmed');
        })
            ->pluck('seat_id')
            ->unique()
            ->toArray();

        // Convert booked seat model IDs into labels like "A01"
        $soldIds = [];
        if (!empty($bookedSeatIds)) {
            $bookedSeats = Seat::whereIn('id', $bookedSeatIds)->get();
            foreach ($bookedSeats as $s) {
                $label = strtoupper($s->seat_row) . str_pad($s->seat_number, 2, '0', STR_PAD_LEFT);
                $soldIds[] = $label;
            }
            $soldIds = array_values(array_unique($soldIds));
        }

        // pass $soldIds to blade — seat.blade.php will use this to mark unavailable seats
        return view('booking.seat', compact('show', 'hall', 'seats', 'soldIds'));
    }

    public function confirm(Request $request)
    {
        $userId = Auth::id();
        $request->validate([
            'selected_seats' => 'required|string',
            'total_price' => 'required|numeric',
            'payment_method' => 'required|string',
            'show_id' => 'required|integer',
            'point_used' => 'integer',
        ]);
        // normalize and split seat labels
        $rawLabels = array_filter(array_map('trim', explode(',', $request->selected_seats)));
        $seatLabels = array_map(function ($s) {
            return strtoupper(str_replace(' ', '', $s));
        }, $rawLabels);

        if (empty($seatLabels)) {
            return back()->with('error', 'No seats selected.');
        }

        $point = Point::where('user_id', $userId)->first();
        if (!$point) {
            return back()->withErrors('error', 'Points not found');
        }

        if ($request['point_used'] > $point->points) {
            return back()->withErrors('error', 'Points not enough');
        }
        // find show early (we need hall_id for seat lookups)
        $show = Show::findOrFail($request->show_id);
        $hallId = $show->hall_id;

        DB::beginTransaction();
        try {
            // resolve seat model IDs for every label and validate labels
            $seatIds = [];
            $labelToSeatId = []; // helpful for error messages
            foreach ($seatLabels as $label) {
                if (!preg_match('/^([A-Z]+)(\d+)$/i', $label, $m)) {
                    throw new \Exception("Invalid seat label: {$label}");
                }
                $row = strtoupper($m[1]);
                $number = ltrim($m[2], '0');
                if ($number === '') {
                    $number = 0;
                }

                // find seat record in this hall
                $seatModel = Seat::where('hall_id', $hallId)->where('seat_row', $row)->where('seat_number', $number)->first();

                if (!$seatModel) {
                    throw new \Exception("Seat not found in DB for label {$label}");
                }

                $seatIds[] = $seatModel->id;
                $labelToSeatId[$label] = $seatModel->id;
            }

            // dedupe seat ids (in case the client sent duplicates)
            $seatIds = array_values(array_unique($seatIds));
            $seatCount = count($seatIds);
            if ($seatCount === 0) {
                throw new \Exception('No valid seats to book.');
            }

            // check if any of these seats are already booked for this show (confirmed bookings)
            $conflictingSeatIds = BookingDetail::whereIn('seat_id', $seatIds)
                ->whereHas('booking', function ($q) use ($show) {
                    $q->where('show_id', $show->id)->where('status', 'confirmed');
                })
                ->pluck('seat_id')
                ->unique()
                ->toArray();

            if (!empty($conflictingSeatIds)) {
                // map back to labels for a friendly error message
                $conflictingLabels = [];
                foreach ($labelToSeatId as $lbl => $sid) {
                    if (in_array($sid, $conflictingSeatIds)) {
                        $conflictingLabels[] = $lbl;
                    }
                }
                throw new \Exception('Some seats are already taken: ' . implode(', ', $conflictingLabels));
            }

            // create booking
            $booking = Booking::create([
                'user_id' => $userId,
                'show_id' => $show->id,
                'total_price' => $request->total_price,
                'status' => 'confirmed',
            ]);

            // redeem points
            if ($request['point_used'] > 0) {
                $point->log_reason = 'Used on Booking';
                $point->log_from_id = $booking->id;
                $point->log_from_type = 'booking';

                $point->decrement('points', $request['point_used']);
            }

            // create booking details
            $perSeatPrice = $seatCount ? $request->total_price / $seatCount : 0;
            foreach ($seatIds as $sid) {
                BookingDetail::create([
                    'booking_id' => $booking->id,
                    'seat_id' => $sid,
                    'price' => $perSeatPrice,
                ]);
            }

            // record payment
            Payment::create([
                'booking_id' => $booking->id,
                'payment_method' => $request->payment_method,
                'amount' => $request->total_price,
                'payment_date' => Carbon::now(),
                'status' => 'pending', // keep pending if you need to reconcile later
            ]);

            // earned points
            $point_earned = floor($request->total_price);

            $point->log_reason = 'Earned on Booking';
            $point->log_from_id = $booking->id;
            $point->log_from_type = 'booking';

            $point->increment('points', $point_earned);

            DB::commit();

            return redirect()->route('booking.history', $booking->id)->with('success', 'Payment successfully! Your booking is confirmed.')->with('booking_id', $booking->id);
        } catch (\Exception $e) {
            DB::rollBack();
            // optionally log($e->getMessage());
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

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
