<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Seat;
use App\Models\BookingDetail;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function get($id)
    {
        $booking = Booking::with(['user:id,name,email', 'show.movie:id,title', 'show.hall:id', 'bookingDetails.seat:id,hall_id,seat_number,seat_row,seat_type'])->find($id);

        if (!$booking) {
            return response()->json(
                [
                    'success' => false,
                    'message' => 'Booking not found',
                ],
                404,
            );
        }

        return response()->json(
            [
                'success' => true,
                'data' => [
                    'booking' => [
                        'id' => $booking->id,
                        'booking_time' => $booking->created_at->format('d M Y, h:i'),
                        'total_price' => $booking->total_price,
                        'status' => $booking->status,
                    ],
                    'show' => [
                        'id' => $booking->show->id,
                        'movie_title' => $booking->show->movie->title,
                        'hall' => 'Hall ' . $booking->show->hall->id,
                        'show_time' => Carbon::parse($booking->show->show_time)->format('d M Y, h:i'),
                    ],
                    'seats' => $booking->bookingDetails->map(function ($detail) {
                        return [
                            'seat_id' => $detail->seat->id,
                            'seat_label' => $detail->seat->seat_row . $detail->seat->seat_number, // e.g. A10
                            'seat_type' => $detail->seat->seat_type,
                            'price' => $detail->price,
                        ];
                    }),
                ],
            ],
            200,
        );
    }
}
