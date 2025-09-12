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

        $shows = Show::where('movie_id', $movie_id)->get();

        return view('booking.index', compact('movie', 'shows'));
    }

    public function seat(Request $request)
    {
        $show_id = $request->show_id;
        $show = Show::findOrFail($show_id);

        $hall = Hall::findOrFail($show->hall_id);

        $seats = Seat::where('hall_id', $hall->id)
            ->orderBy('seat_row')
            ->orderBy('seat_number')
            ->get()
            ->groupBy('seat_row');

        return view('booking.seat', compact('show', 'hall', 'seats'));
    }

    public function confirm(Request $request)
    {

        $request->validate([
            'selected_seats' => 'required|string',
            'total_price' => 'required|numeric',
            'payment_method' => 'required|string',
            'show_id' => 'required|integer',
        ]);

        try {
            DB::beginTransaction();

            // HARD-CODED user for now (replace with Auth::id() later)
            $userId = 1;

            // create booking
            $booking = Booking::create([
                'user_id' => $userId,
                'show_id' => $request->show_id,
                'booking_time' => Carbon::now(),
                'total_price' => $request->total_price,
                'status' => 'confirmed',
            ]);

            // parse selected seat labels (A01, B02) into DB seat ids and create booking details
            $seatLabels = array_filter(array_map('trim', explode(',', $request->selected_seats)));
            $seatCount = count($seatLabels) ?: 1;
            foreach ($seatLabels as $label) {
                // parse like 'A01' => row='A', number='01' -> int 1
                if (!preg_match('/^([A-Z]+)(\d+)$/i', $label, $m)) {
                    throw new \Exception("Invalid seat label: {$label}");
                }
                $row = strtoupper($m[1]);
                $number = ltrim($m[2], '0');
                if ($number === '') $number = 0;

                // find seat record for this show hall
                $seatModel = Seat::where('hall_id', $booking->show->hall_id)
                    ->where('seat_row', $row)
                    ->where('seat_number', $number)
                    ->first();

                if (!$seatModel) {
                    throw new \Exception("Seat not found in DB for label {$label}");
                }

                // create booking detail
                BookingDetail::create([
                    'booking_id' => $booking->id,
                    'seat_id' => $seatModel->id,
                    'price' => $request->total_price / $seatCount,
                ]);

                // mark seat as not available immediately
                $seatModel->update(['is_available' => 0]);
            }

            // record payment
            Payment::create([
                'booking_id' => $booking->id,
                'payment_method' => $request->payment_method,
                'amount' => $request->total_price,
                'payment_date' => Carbon::now(),
                'status' => 'pending',
            ]);

            DB::commit();

            return redirect()->route('booking.ticket', $booking->id)->with('success', 'Booking confirmed and payment successful!');
            return view('booking.index', [
                'shows' => Show::where('movie_id', $booking->show->movie_id)->get(),
                'movie' => $booking->show->movie,
                'booking' => $booking
            ]);
        } catch (\Exception $e) {
            dd($e);
            DB::rollBack();
            // log($e->getMessage()); // optionally log
            return back()->with('error', 'Payment failed: ' . $e->getMessage());
        }
    }

    public function ticket($bookingId)
    {
        $booking = Booking::with(['show.movie', 'show.hall', 'bookingDetails.seat', 'payment'])
            ->findOrFail($bookingId);

        return view('booking.index', [
            'shows' => Show::where('movie_id', $booking->show->movie_id)->get(),
            'movie' => $booking->show->movie,
            'booking' => $booking
        ]);
        // return view('booking.index', compact(['booking']));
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
