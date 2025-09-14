<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingDetail;
use App\Models\Payment;
use App\Models\Point;
use App\Models\Show;
use App\Models\User;
use App\Models\Seat;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $sortType = $request->query('sort_type') ?? 'created_at';
        $sort = $request->query('sort') ?? 'desc';

        $bookings = Booking::with(['user', 'show.movie', 'show.hall']);

        if ($search) {
            $bookings->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($sortType && in_array($sortType, ['total_price', 'status', 'created_at'])) {
            $bookings->orderBy($sortType, $sort);
        } else {
            $bookings->orderByDesc('created_at');
        }

        $bookings = $bookings->paginate(10)->withQueryString();

        return view('admin.booking.index', compact('bookings'));
    }

    public function show($id)
    {
        $booking = Booking::with([
            'user',
            'show.movie',
            'show.hall',
            'bookingDetails.seat',
            'payment'
        ])->findOrFail($id);

        $show = $booking->show;
        $hall = $show->hall;

        $seats = \App\Models\Seat::where('hall_id', $hall->id)
            ->orderBy('seat_row')
            ->orderBy('seat_number')
            ->get()
            ->groupBy('seat_row');

        $bookedSeatIds = \App\Models\BookingDetail::whereHas('booking', function ($q) use ($show) {
            $q->where('show_id', $show->id)
                ->where('status', 'confirmed');
        })
            ->pluck('seat_id')
            ->unique()
            ->toArray();

        $bookedSeats = \App\Models\Seat::whereIn('id', $bookedSeatIds)->get();
        $soldIds = [];
        foreach ($bookedSeats as $s) {
            $soldIds[] = strtoupper($s->seat_row) . str_pad($s->seat_number, 2, '0', STR_PAD_LEFT);
        }
        $soldIds = array_values(array_unique($soldIds));

        $currentSeatLabels = $booking->bookingDetails->map(function ($d) {
            $s = $d->seat;
            return strtoupper($s->seat_row) . str_pad($s->seat_number, 2, '0', STR_PAD_LEFT);
        })->toArray();

        return view('admin.booking.detail', compact('booking', 'seats', 'soldIds', 'currentSeatLabels'));
    }

    public function seat(Show $show)
    {
        $hall = $show->hall;

        $seats = \App\Models\Seat::where('hall_id', $hall->id)
            ->orderBy('seat_row')
            ->orderBy('seat_number')
            ->get()
            ->groupBy('seat_row');

        $bookedSeatIds = \App\Models\BookingDetail::whereHas('booking', function ($q) use ($show) {
            $q->where('show_id', $show->id)->where('status', 'confirmed');
        })->pluck('seat_id')->unique()->toArray();

        $bookedSeats = \App\Models\Seat::whereIn('id', $bookedSeatIds)->get();
        $soldIds = [];
        foreach ($bookedSeats as $s) {
            $soldIds[] = strtoupper($s->seat_row) . str_pad($s->seat_number, 2, '0', STR_PAD_LEFT);
        }

        $map = [];
        foreach ($seats as $row => $rowSeats) {
            $line = '';
            foreach ($rowSeats as $seat) {
                $line .= 'a';
            }
            $map[] = $line;
        }

        return response()->json([
            'map'       => $map,
            'soldSeats' => $soldIds,
            'showPrice' => $show->price,
        ]);
    }

    public function create()
    {
        $users = User::all();
        $shows = Show::with(['movie', 'hall'])->get();
        return view('admin.booking.create', compact('users', 'shows'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id'        => 'required|exists:users,id',
            'show_id'        => 'required|exists:shows,id',
            'selected_seats' => 'required|string',
            'total_price'    => 'required|numeric|min:0',
            'payment_method' => 'required|string',
        ]);

        $seatLabels = array_filter(array_map('trim', explode(',', $validated['selected_seats'])));
        $show = Show::findOrFail($validated['show_id']);
        $hallId = $show->hall_id;

        DB::beginTransaction();
        try {
            $seatIds = [];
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
                    throw new \Exception("Seat not found: {$label}");
                }

                $seatIds[] = $seatModel->id;
            }

            $seatIds = array_unique($seatIds);

            $booking = Booking::create([
                'user_id'     => $validated['user_id'],
                'show_id'     => $show->id,
                'total_price' => $validated['total_price'],
                'status'      => 'confirmed',
            ]);

            $perSeatPrice = count($seatIds) ? $validated['total_price'] / count($seatIds) : 0;
            foreach ($seatIds as $sid) {
                BookingDetail::create([
                    'booking_id' => $booking->id,
                    'seat_id'    => $sid,
                    'price'      => $perSeatPrice,
                ]);
            }

            Payment::create([
                'booking_id'    => $booking->id,
                'payment_method' => $validated['payment_method'],
                'amount'        => $validated['total_price'],
                'payment_date'  => Carbon::now(),
                'status'        => 'completed',
            ]);

            DB::commit();
            return redirect()->route('admin.bookings')->with('success', 'Booking created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed: ' . $e->getMessage());
        }
    }
}
