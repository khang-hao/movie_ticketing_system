<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingDetail;
use App\Models\Seat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SeatController extends Controller
{
    public function change(Request $request)
    {
        $validated = $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'seats'      => 'required|array|min:1',
            'seats.*'    => 'required|string|max:5', // e.g. "A01"
        ]);

        $user = Auth::user();

        $booking = Booking::with(['show', 'bookingDetails.seat', 'show.hall'])
            ->findOrFail($validated['booking_id']);

        // 🔒 Only booking owner or admin can change
        if ($user->role !== 'admin' && $booking->user_id !== $user->id) {
            return response()->json(['error' => 'Unauthorized action.'], 403);
        }

        // 🔎 Parse requested seat codes into row & number
        $requestedSeats = collect($validated['seats'])->map(function ($code) {
            return [
                'row'    => strtoupper(substr($code, 0, 1)),
                'number' => (int) substr($code, 1),
            ];
        });

        // 🔎 Verify requested seats exist in hall
        $seatModels = Seat::where('hall_id', $booking->show->hall_id)
            ->where(function ($q) use ($requestedSeats) {
                foreach ($requestedSeats as $s) {
                    $q->orWhere(function ($sub) use ($s) {
                        $sub->where('seat_row', $s['row'])
                            ->where('seat_number', $s['number']);
                    });
                }
            })
            ->get();

        if ($seatModels->count() !== $requestedSeats->count()) {
            return response()->json(['error' => 'Some requested seats are invalid.'], 422);
        }

        // 🔎 Check if seats are already taken in this show
        $taken = BookingDetail::whereHas('booking', function ($q) use ($booking) {
            $q->where('show_id', $booking->show_id)
                ->where('id', '<>', $booking->id);
        })
            ->whereIn('seat_id', $seatModels->pluck('id'))
            ->exists();

        if ($taken) {
            return response()->json(['error' => 'One or more seats are already taken.'], 422);
        }

        // 💾 Transaction: replace old seats with new ones
        DB::beginTransaction();
        try {
            $booking->bookingDetails()->delete();

            $newDetails = $seatModels->map(function ($seat) use ($booking) {
                return [
                    'booking_id' => $booking->id,
                    'seat_id'    => $seat->id,
                    'price'      => $booking->show->price,
                ];
            });

            BookingDetail::insert($newDetails->toArray());

            $booking->update([
                'total_price' => $seatModels->count() * $booking->show->price,
            ]);

            DB::commit();

            $sortedSeats = $seatModels
                ->sortBy(fn($s) => $s->seat_row . str_pad($s->seat_number, 2, '0', STR_PAD_LEFT))
                ->map(fn($s) => $s->seat_row . str_pad($s->seat_number, 2, '0', STR_PAD_LEFT))
                ->values();

            return response()->json([
                'message' => 'Seats updated successfully.',
                'booking' => [
                    'id'        => $booking->id,
                    'seats'     => $sortedSeats,
                    'total'     => $booking->total_price,
                    'show_time' => $booking->show->show_time,
                    'hall'      => 'Hall ' . $booking->show->hall->id,
                ]
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'error'   => 'Failed to update seats.',
                'details' => $e->getMessage(),
            ], 500);
        }
    }
}
