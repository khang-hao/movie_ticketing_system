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

        return view('admin.booking.detail', compact('booking'));
    }
}
