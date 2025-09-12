<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Movie;
use App\Http\Requests\MovieRequest;

class MovieController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $movies = Movie::paginate(10);
        return view('admin.movies.index', compact('movies'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        return view('admin.movies.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(MovieRequest $request)
    {
        $validated = $request->validated();
        $posterPath = null;
        if ($request->hasFile('poster_url')) {
            $file = $request->file('poster_url');
            $filename = uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images\posters'), $filename);
            $posterPath = $filename;
            $validated['poster_url'] = $posterPath;
        }
        $movie = Movie::create($validated);

        return redirect()->route('admin.movies.detail', $movie->id)->with('success', 'Movie created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(movie $movie, $id)
    {
        $movie = Movie::find($id);
        if(!$movie) {
            return redirect()->route('admin.movies')->with('error', 'Movie not found.');
        }
        return view('admin.movies.detail', compact('movie'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(movie $movie, $id)
    {
        $movie = Movie::find($id);
        if(!$movie) {
            return redirect()->route('admin.movies')->with('error', 'Movie not found.');
        }
        return view('admin.movies.edit', compact('movie'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(MovieRequest $request, $id)
    {
        $validated = $request->validated();
        $movie = Movie::find($id);

        if(!$movie) {
            return redirect()->route('admin.movies')->with('error', 'Movie not found.');
        }

        if ($request->hasFile('poster_url')) {
            //delete old poster
            if ($movie->poster_url && file_exists(public_path('images\posters\\' . $movie->poster_url))) {
                unlink(public_path('images\posters\\' . $movie->poster_url));
            }

            $file = $request->file('poster_url');
            $filename = uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images\posters'), $filename);
            $validated['poster_url'] = $filename;
        }
        $movie->update($validated);

        return view('admin.movies.edit', compact('movie'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(movie $movie, $id)
    {
        $movie = Movie::find($id);
        if(!$movie) {
            return redirect()->route('admin.movies')->with('error', 'Movie not found.');
        }
        if($movie->poster_url && file_exists(public_path('images\posters\\' . $movie->poster_url))) {
            unlink(public_path('images\posters\\' . $movie->poster_url));
        }

        $movie->delete();
        return redirect()->route('admin.movies')->with('success', 'Movie deleted successfully.');
    }
}
