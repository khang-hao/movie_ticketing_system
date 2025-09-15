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
                            <h4 class="mb-0">1,024</h4>
                            <small class="text-success"><i class="bi bi-arrow-up-right"></i> +5.1%</small>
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
                            <h4 class="mb-0">RM 32,780</h4>
                            <small class="text-success"><i class="bi bi-arrow-up-right"></i> +7.8%</small>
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
                            <h4 class="mb-0">73%</h4>
                            <small class="text-primary"><i class="bi bi-graph-up"></i> 12 screens</small>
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
                            <h4 class="mb-0">58,400</h4>
                            <small class="text-muted"><i class="bi bi-people"></i> 420 members</small>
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

        {{-- Upcoming Shows (compact) --}}
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h6 class="mb-0"><i class="bi bi-calendar2-week me-2"></i>Upcoming Shows (Today)</h6>
                    <a href="{{ url('/admin/shows') }}" class="btn btn-sm btn-outline-secondary">Manage</a>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @foreach ([
                            ['movie'=>'Galaxy Wars','time'=>'14:30','hall'=>'Hall 3','occupancy'=> '65%'],
                            ['movie'=>'Romance in KL','time'=>'15:00','hall'=>'Hall 1','occupancy'=> '72%'],
                            ['movie'=>'Detective 9','time'=>'16:15','hall'=>'Hall 2','occupancy'=> '81%'],
                            ['movie'=>'The Sea Beast','time'=>'17:00','hall'=>'Hall 4','occupancy'=> '54%'],
                        ] as $s)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-semibold">{{ $s['movie'] }}</div>
                                <small class="text-muted">{{ $s['time'] }} • {{ $s['hall'] }}</small>
                            </div>
                            <span class="badge text-bg-primary">{{ $s['occupancy'] }}</span>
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
                                @foreach ([
                                    ['id'=>'B-30211','movie'=>'Galaxy Wars','time'=>'2025-09-07 14:30','seats'=>'E5,E6','total'=>'RM 28.00','status'=>'Paid'],
                                    ['id'=>'B-30212','movie'=>'Romance in KL','time'=>'2025-09-07 15:00','seats'=>'B2,B3,B4','total'=>'RM 42.00','status'=>'Pending'],
                                    ['id'=>'B-30213','movie'=>'Detective 9','time'=>'2025-09-07 16:15','seats'=>'H10','total'=>'RM 14.00','status'=>'Cancelled'],
                                    ['id'=>'B-30214','movie'=>'The Sea Beast','time'=>'2025-09-07 17:00','seats'=>'C1,C2','total'=>'RM 28.00','status'=>'Paid'],
                                ] as $b)
                                <tr>
                                    <td>{{ $b['id'] }}</td>
                                    <td>{{ $b['movie'] }}</td>
                                    <td>{{ $b['time'] }}</td>
                                    <td>{{ $b['seats'] }}</td>
                                    <td>{{ $b['total'] }}</td>
                                    <td>
                                        @php
                                            $badge = [
                                                'Paid' => 'success',
                                                'Pending' => 'warning',
                                                'Cancelled' => 'danger',
                                            ][$b['status']] ?? 'secondary';
                                        @endphp
                                        <span class="badge text-bg-{{ $badge }}">{{ $b['status'] }}</span>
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
