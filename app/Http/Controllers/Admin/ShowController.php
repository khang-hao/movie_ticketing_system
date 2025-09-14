<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Hall;
use App\Models\Movie;
use App\Models\show;
use Carbon\Carbon;
use Illuminate\Http\Request;

use App\Strategies\QueryFilterPipeline;
use App\Strategies\FilterShowsByDateRange;
use App\Strategies\FilterShowsByMovieTitle;
use App\Strategies\OrderByColumn;


class ShowController extends Controller
{
    public function index(Request $request)
    {
        $showQuery = Show::with(['movie', 'hall'])->withCount(['bookingDetails as booked_seats_count']);

        // ?search= (movie title, via whereHas movie.title LIKE)
        // ?date_from=, ?date_to=  on show_time
        (new QueryFilterPipeline(
            new FilterShowsByMovieTitle(),
            new FilterShowsByDateRange()
        ))->applyAll($showQuery, $request->query());

        // NEW: dropdown filter by exact movie
        if ($request->filled('movie_id')) {
            $showQuery->where('movie_id', $request->movie_id);
        }

        // Optional sort, else by time asc
        $sortCol = $request->query('sort_type') ?? '';
        $sortDir = $request->query('sort') ?? '';
        if ($sortCol && $sortDir) {
            (new OrderByColumn())->applyOrder($showQuery, $sortCol, $sortDir);
        } else {
            $showQuery->orderBy('show_time', 'asc');
        }

        $shows  = $showQuery->paginate(10)->withQueryString();
        $movies = Movie::orderBy('title')->get(['id', 'title']);

        return view('admin.shows.index', compact('shows', 'movies'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $movies = Movie::all();
        $halls = Hall::all();
        return view('admin.shows.create', compact('movies', 'halls'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validate input
        $validated = $request->validate([
            'movie_id' => ['required', 'exists:movies,id'],
            'hall_id' => ['required', 'exists:halls,id'],
            'show_time' => ['required', 'date'],
            'price' => ['required', 'numeric', 'min:0'],
        ]);

        // Get movie & duration
        $movie = Movie::findOrFail($validated['movie_id']);
        $showStart = Carbon::parse($validated['show_time']);
        $showEnd = $showStart->copy()->addMinutes($movie->duration);

        // Check for overlaps
        $overlap = Show::where('hall_id', $validated['hall_id'])
            ->where(function ($q) use ($showStart, $showEnd) {
                $q->where('show_time', '<', $showEnd)->where('show_end', '>', $showStart);
            })
            ->exists();

        if ($overlap) {
            return back()
                ->withInput()
                ->withErrors([
                    'overlap' => 'Another show is already scheduled in this hall during the selected time.',
                ]);
        }

        // Create show
        Show::create([
            'movie_id' => $movie->id,
            'hall_id' => $validated['hall_id'],
            'show_time' => $showStart,
            'show_end' => $showEnd,
            'price' => $validated['price'],
        ]);

        return redirect()->route('admin.shows')->with('success', 'Show created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(show $show)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(show $show, $id)
    {
        $movies = Movie::all();
        $halls = Hall::all();

        $show = show::with('movie')->find($id);
        if (!$show) {
            return redirect()->route('admin.shows')->with('error', 'Show not found.');
        }
        return view('admin.shows.edit', compact('show', 'movies', 'halls'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // Find show or return error
        $show = Show::find($id);
        if (!$show) {
            return redirect()
                ->route('admin.shows')
                ->withErrors(['error' => 'Show not found.']);
        }

        // Validate input
        $validated = $request->validate([
            'movie_id' => ['required', 'exists:movies,id'],
            'hall_id' => ['required', 'exists:halls,id'],
            'show_time' => ['required', 'date'],
            'price' => ['required', 'numeric', 'min:0'],
        ]);

        // Get movie & duration
        $movie = Movie::findOrFail($validated['movie_id']);
        $showStart = Carbon::parse($validated['show_time'], 'Asia/Kuala_Lumpur');
        $showEnd = $showStart->copy()->addMinutes($movie->duration);

        // Check for overlaps (exclude current show itself)
        $overlap = Show::where('hall_id', $validated['hall_id'])
            ->where('id', '!=', $show->id)
            ->where(function ($q) use ($showStart, $showEnd) {
                $q->where('show_time', '<', $showEnd)->where('show_end', '>', $showStart);
            })
            ->exists();

        if ($overlap) {
            return back()
                ->withInput()
                ->withErrors([
                    'overlap' => 'Another show is already scheduled in this hall during the selected time.',
                ]);
        }

        // Update show
        $show->update([
            'movie_id' => $movie->id,
            'hall_id' => $validated['hall_id'],
            'show_time' => $showStart,
            'show_end' => $showEnd,
            'price' => $validated['price'],
        ]);

        return redirect()->route('admin.shows')->with('success', 'Show updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(show $show, $id)
    {
        $show = Show::find($id);
        if (!$show) {
            return redirect()->route('admin.shows')->with('error', 'Shows not found.');
        }

        $show->delete();
        return redirect()->route('admin.shows')->with('success', 'Shows deleted successfully.');
    }
}
