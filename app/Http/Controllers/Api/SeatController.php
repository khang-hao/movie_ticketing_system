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
    public function getSeats(Booking $booking)
    {
        $allSeats = Seat::where('show_id', $booking->show_id)->get();

        $seats = $allSeats->map(function ($seat) use ($booking) {
            return [
                'seat_number' => $seat->seat_number,
                'is_booked' => $seat->booking_id !== null && $seat->booking_id != $booking->id,
            ];
        });

        return response()->json(['seats' => $seats]);
    }

    public function change(Request $request)
    {
        $request->validate([
            'booking_id' => 'required|integer',
            'seats' => 'required|array|min:1',
        ]);

        $booking = Booking::findOrFail($request->booking_id);

        $newSeatLabels = $request->seats; // ["A01","A02", ...]

        $hallId = $booking->show->hall_id;

        DB::beginTransaction();
        try {
            // Convert labels to seat IDs
            $seatIds = [];
            foreach ($newSeatLabels as $label) {
                if (!preg_match('/^([A-Z]+)(\d+)$/', $label, $m)) continue;
                $row = strtoupper($m[1]);
                $number = ltrim($m[2], '0');
                if ($number === '') $number = 0;

                $seat = Seat::where('hall_id', $hallId)
                    ->where('seat_row', $row)
                    ->where('seat_number', $number)
                    ->first();

                if (!$seat) {
                    return response()->json(['error' => "Seat not found: $label"], 400);
                }

                $seatIds[] = $seat->id;
            }

            if (empty($seatIds)) {
                return response()->json(['error' => 'No valid seats selected'], 400);
            }

            // Delete old booking details
            BookingDetail::where('booking_id', $booking->id)->delete();

            // Insert new booking details
            $perSeatPrice = $booking->total_price / count($seatIds);
            foreach ($seatIds as $sid) {
                BookingDetail::create([
                    'booking_id' => $booking->id,
                    'seat_id' => $sid,
                    'price' => $perSeatPrice,
                ]);
            }

            DB::commit();

            return response()->json(['success' => true, 'message' => 'Seats changed successfully']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Failed to change seats.', 'message' => $e->getMessage()], 500);
        }
    }
}
