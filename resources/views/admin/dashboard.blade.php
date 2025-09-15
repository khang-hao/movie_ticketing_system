@extends('layouts.admin')

@section('title', 'My Showz Dashboard')

@section('content')
    <div class="container py-4">
        {{-- Breadcrumbs --}}
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">Admin</a></li>
                <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
            </ol>
        </nav>

        {{-- KPI Cards --}}
        <div class="row g-3 mb-4">
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card border-0 shadow-sm card-hover">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <div class="text-muted text-uppercase small">Tickets Sold (Today)</div>
                                <h4 class="mb-0">{{ $ticketsSoldToday }}</h4>
                                <small class="text-success"><i class="bi bi-arrow-up-right"></i></small>
                            </div>
                            <i class="bi bi-ticket-perforated fs-1 text-secondary"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card border-0 shadow-sm card-hover">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <div class="text-muted text-uppercase small">Box Office Revenue</div>
                                <h4 class="mb-0">RM {{ number_format($boxOfficeRevenue, 2) }}</h4>
                                <small class="text-success"><i class="bi bi-arrow-up-right"></i></small>
                            </div>
                            <i class="bi bi-cash-coin fs-1 text-secondary"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card border-0 shadow-sm card-hover">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <div class="text-muted text-uppercase small">Avg. Occupancy</div>
                                <h4 class="mb-0">{{ $avgOccupancy }}%</h4>
                                <small class="text-primary"><i class="bi bi-graph-up"></i></small>
                            </div>
                            <i class="bi bi-grid-3x3-gap fs-1 text-secondary"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card border-0 shadow-sm card-hover">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <div class="text-muted text-uppercase small">Reward Points Issued</div>
                                <h4 class="mb-0">{{ $rewardPoints }}</h4>
                                <small class="text-muted"><i class="bi bi-people"></i></small>
                            </div>
                            <i class="bi bi-stars fs-1 text-secondary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Charts & Tables --}}
        <div class="row g-3">
            {{-- Occupancy / Sales Chart --}}
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white">
                        <h6 class="mb-0"><i class="bi bi-graph-up-arrow me-2"></i>Sales & Occupancy (Last 7 Days)</h6>
                    </div>
                    <div class="card-body">
                        <div class="border rounded d-flex align-items-center justify-content-center" style="height: 300px;">
                            <span class="text-muted">Chart placeholder (ApexCharts/Chart.js)</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Upcoming Shows (Today) --}}
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h6 class="mb-0"><i class="bi bi-calendar2-week me-2"></i>Upcoming Shows (Today)</h6>
                        <a href="{{ url('/admin/shows') }}" class="btn btn-sm btn-outline-secondary">Manage</a>
                    </div>
                    <div class="card-body p-0" style="max-height: 500px; overflow-x: hidden; overflow-y: scroll;">
                        <ul class="list-group list-group-flush">
                            @foreach ($upcomingShows as $show)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="fw-semibold">{{ $show->movie->title }}</div>
                                        <small
                                            class="text-muted">{{ \Carbon\Carbon::parse($show->show_time)->format('H:i') }}
                                            • Hall {{ $show->hall->id }}</small>
                                    </div>
                                    @php
                                        $occupancy = $show->hall->total_seats
                                            ? round(($show->bookingDetails->count() / $show->hall->total_seats) * 100)
                                            : 0;
                                    @endphp
                                    <span class="badge text-bg-primary">{{ $occupancy }}%</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>

            {{-- Recent Bookings --}}
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h6 class="mb-0"><i class="bi bi-ticket-detailed me-2"></i>Recent Bookings</h6>
                        <a href="{{ url('/admin/bookings') }}" class="btn btn-sm btn-outline-secondary">View all</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Booking #</th>
                                        <th>Movie</th>
                                        <th>Show Time</th>
                                        <th>Seats</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($recentBookings as $b)
                                        <tr>
                                            <td>{{ $b->id }}</td>
                                            <td>{{ $b->show->movie->title }}</td>
                                            <td>{{ \Carbon\Carbon::parse($b->show->show_time)->format('Y-m-d H:i') }}</td>
                                            <td>
                                                {{ $b->bookingDetails->pluck('seat.seat_row')->zip($b->bookingDetails->pluck('seat.seat_number'))->map(fn($s) => $s[0] . $s[1])->join(', ') }}
                                            </td>
                                            <td>RM {{ number_format($b->total_price, 2) }}</td>
                                            <td>
                                                @php
                                                    $badge =
                                                        [
                                                            'confirmed' => 'success', // green
                                                            'pending' => 'warning', // yellow
                                                            'cancelled' => 'danger', // red
                                                        ][$b->status] ?? 'secondary';
                                                @endphp
                                                <span class="badge text-bg-{{ $badge }}">
                                                    {{ ucfirst($b->status) }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>

                            </table>
                        </div>
                    </div>
                    <div class="card-footer bg-white text-end">
                        <a href="{{ url('/admin/bookings') }}" class="btn btn-sm btn-primary">
                            <i class="bi bi-arrow-right-circle me-1"></i> Manage Bookings
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
