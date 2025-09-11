<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\PointTransactionController;
use App\Models\Point;
use App\Models\User;
use Illuminate\Http\Request;

class PointController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $points = Point::with('user')->paginate(10);

        return view('admin.points.index', compact('points'));
    }

    public function adjust(Request $request) {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'adjustment' => 'required|integer',
            'reason' => 'nullable|string|max:255',
        ]);

        $user = User::find($request->input('user_id'));
        if (!$user) {
            return redirect()->back()->withErrors(['user_id' => 'User not found.']);
        }

        $point = Point::firstOrCreate(
            ['user_id' => $user->id],
            ['points' => 0]
        );

        if($point) {
            $point->points += $request->input('adjustment');
            $point->log_reason = 'Admin Changes';
            $point->save();
            

            return redirect()->back()->with('success', 'Points adjusted successfully.');
        } else {
            return redirect()->back()->withErrors(['error' => 'Failed to adjust points.']);
        }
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
    public function show(Point $point)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Point $point)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Point $point)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Point $point)
    {
        //
    }
}
