<?php
//Author: Ng Khang Hao
namespace App\Http\Controllers;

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
    public function index(Request $request)
    {
        $input = $request->query('search');
        $sort_type = $request->query('sort_type') ?? '';
        $sort = $request->query('sort') ?? ''; 

        $points = Point::with('user');

        if($input) {
            $points = Point::whereHas('user', function($query) use ($input) {
                $query->where('name', 'like', "%$input%")
                      ->orWhere('email', 'like', "%$input%");
            });
        }
        if($sort && $sort_type) {
            $points = $points->orderBy($sort_type, $sort);
        }
        $points = $points->paginate(10)->withQueryString();
        return view('admin.points.index', compact('points'));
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
