<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Show;

class ShowTimeController extends Controller
{
    /**
     * GET /api/shows/{id}
     */
    public function get($id)
    {
        $show = Show::with([
            'movie:id,title,poster_url',
            'hall:id',
        ])->find($id);

        if (!$show) {
            return response()->json([
                'success' => false,
                'message' => 'Show not found',
            ], 404);
        }

        // handle time safely without Carbon::parse
        $t = $show->show_time instanceof \Illuminate\Support\Carbon
            ? $show->show_time
            : null;

        $poster = $show->movie && $show->movie->poster_url
            ? asset('images/posters/' . ltrim($show->movie->poster_url, '/'))
            : null;

        $movieData = $show->movie ? [
            'id' => $show->movie->id,
            'title' => $show->movie->title,
            'poster_url' => $poster,
        ] : null;

        return response()->json([
            'success' => true,
            'data' => [
                'show' => [
                    'id' => $show->id,
                    'hall_id' => $show->hall?->id,
                    'hall_label' => 'Hall ' . ($show->hall?->id ?? 'N/A'),
                    'show_time_iso' => $t?->toIso8601String() ?? $show->show_time,
                    'show_time_formatted' => $t?->format('d M Y, H:i') ?? $show->show_time,
                    'updated_at_iso' => optional($show->updated_at)->toIso8601String(),
                ],
                'movie' => $movieData,
            ],
        ], 200);
    }
}
