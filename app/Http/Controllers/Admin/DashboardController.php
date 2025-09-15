<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\BookingDetail;
use App\Models\Show;
use App\Models\Hall;
use App\Models\Point;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        // Tickets Sold Today
        $ticketsSoldToday = BookingDetail::whereHas('booking', function ($q) use ($today) {
            $q->whereDate('created_at', $today);
        })->count();

        // Box Office Revenue Today
        $boxOfficeRevenue = Booking::whereDate('created_at', $today)
            ->sum('total_price');

        // Avg Occupancy
        $shows = Show::with('hall', 'bookingDetails')->get();
        $avgOccupancy = $shows->map(function ($show) {
            $soldSeats = $show->bookingDetails->count();
            $totalSeats = $show->hall?->total_seats ?? 0;
            return $totalSeats > 0 ? ($soldSeats / $totalSeats) * 100 : 0;
        })->avg();
        $avgOccupancy = round($avgOccupancy);

        // Reward Points Issued
        $rewardPoints = Point::sum('points');

        // Upcoming Shows Today
        $upcomingShows = Show::with('movie', 'hall')
            ->whereDate('show_time', $today)
            ->orderBy('show_time')
            ->get();

        // Recent Bookings
        $recentBookings = Booking::with('show.movie', 'bookingDetails.seat')
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'ticketsSoldToday',
            'boxOfficeRevenue',
            'avgOccupancy',
            'rewardPoints',
            'upcomingShows',
            'recentBookings'
        ));
    }
}
