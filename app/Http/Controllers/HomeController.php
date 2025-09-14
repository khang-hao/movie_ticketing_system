<?php

namespace App\Http\Controllers;

use App\Models\Movie;

class HomeController extends Controller
{
  public function index()
{
    $sliders = \App\Models\Movie::latest('created_at')
        ->take(4)
        ->get();

    $popular = \App\Models\Movie::select('movies.*')
        ->selectSub(function ($q) {
            $q->from('booking_details as bd')
              ->join('bookings as b', 'b.id', '=', 'bd.booking_id')
              ->join('shows as s', 's.id', '=', 'b.show_id')
              ->whereColumn('s.movie_id', 'movies.id')
              ->selectRaw('COUNT(*)');
        }, 'seats_count')
        ->orderByDesc('seats_count')
        ->take(8)
        ->get();

    $newReleases = \App\Models\Movie::orderByDesc('created_at')
        ->take(4)
        ->get();

    return view('welcome', compact('sliders', 'popular', 'newReleases'));
}

}
