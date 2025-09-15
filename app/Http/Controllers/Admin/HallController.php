<?php

namespace App\Http\Controllers\Admin;

use App\Models\Hall;
use App\Models\Seat;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Services\SeatDecorator\RegularSeat;
use App\Services\SeatDecorator\VipSeatDecorator;

class HallController extends Controller
{
    public function index()
    {
        $halls = Hall::withTrashed()->with('seats')->paginate(10);
        return view('admin.halls.index', compact('halls'));
    }

    public function create()
    {
        $nextId = DB::select("SHOW TABLE STATUS LIKE 'halls'")[0]->Auto_increment;

        return view('admin.halls.create', compact('nextId'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'rows' => 'required|integer|min:1',
            'seats_per_row' => 'required|integer|min:1',
        ]);

        $totalSeats = $request->rows * $request->seats_per_row;

        $hall = Hall::create([
            'total_seats' => $totalSeats,
        ]);

        $rows = range('A', chr(64 + $request->rows));

        foreach ($rows as $row) {
            for ($i = 1; $i <= $request->seats_per_row; $i++) {
                $seatObj = new RegularSeat($row, $i);

                Seat::create([
                    'hall_id'     => $hall->id,
                    'seat_number' => $i,
                    'seat_row'    => $row,
                    'seat_type'   => $seatObj->getType(),
                ]);
            }
        }


        return redirect()->route('admin.halls')->with('success', 'Hall and seats created!');
    }

    public function show($id)
    {
        $hall = Hall::withTrashed()->with('seats')->find($id);

        if (!$hall) {
            return redirect()->route('admin.halls')->with('error', 'Hall not found.');
        }

        return view('admin.halls.detail', compact('hall'));
    }

    public function edit($id)
    {
        $hall = Hall::with('seats')->findOrFail($id);
        return view('admin.halls.edit', compact('hall'));
    }

    public function update(Request $request, $id)
    {
        $hall = Hall::with('seats')->findOrFail($id);

        foreach ($request->input('seats', []) as $seatId => $type) {
            $seat = $hall->seats->find($seatId);

            if ($seat) {
                $seatObj = new RegularSeat($seat->seat_row, $seat->seat_number);

                if ($type === 'vip') {
                    $seatObj = new VipSeatDecorator($seatObj);
                }

                $seat->update([
                    'seat_type' => $seatObj->getType(),
                ]);
            }
        }

        return redirect()->route('admin.halls')->with('success', 'Hall seats updated successfully!');
    }

    public function destroy($id)
    {
        $hall = Hall::withTrashed()->find($id);
        if (!$hall) {
            return redirect()->route('admin.halls')->with('error', 'Hall not found.');
        }

        if ($hall->trashed()) {
            $hall->restore();
            return redirect()->route('admin.halls')->with('success', 'Hall restored successfully.');
        } else {
            $hall->delete();
            return redirect()->route('admin.halls')->with('success', 'Hall disabled successfully.');
        }
    }
}
