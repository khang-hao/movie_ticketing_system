<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['user', 'show.movie', 'show.hall'])
            ->orderByDesc('created_at')
            ->paginate(10);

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

        // all seats grouped by row (same structure used in user seat view)
        $seats = \App\Models\Seat::where('hall_id', $hall->id)
            ->orderBy('seat_row')
            ->orderBy('seat_number')
            ->get()
            ->groupBy('seat_row');

        // booked seat ids for the show (confirmed bookings)
        $bookedSeatIds = \App\Models\BookingDetail::whereHas('booking', function ($q) use ($show) {
            $q->where('show_id', $show->id)
                ->where('status', 'confirmed');
        })
            ->pluck('seat_id')
            ->unique()
            ->toArray();

        // convert booked seat model ids -> labels like "A01"
        $bookedSeats = \App\Models\Seat::whereIn('id', $bookedSeatIds)->get();
        $soldIds = [];
        foreach ($bookedSeats as $s) {
            $soldIds[] = strtoupper($s->seat_row) . str_pad($s->seat_number, 2, '0', STR_PAD_LEFT);
        }
        $soldIds = array_values(array_unique($soldIds));

        // current booking seats (only this booking)
        $currentSeatLabels = $booking->bookingDetails->map(function ($d) {
            $s = $d->seat;
            return strtoupper($s->seat_row) . str_pad($s->seat_number, 2, '0', STR_PAD_LEFT);
        })->toArray();

        return view('admin.booking.detail', compact('booking', 'seats', 'soldIds', 'currentSeatLabels'));
    }
}
