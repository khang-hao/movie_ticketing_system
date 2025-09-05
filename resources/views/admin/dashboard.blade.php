@extends('layouts.admin')

@section('title', 'Dashboard')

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
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted text-uppercase small">Revenue</div>
                            <h4 class="mb-0">RM 128,540</h4>
                            <small class="text-success"><i class="bi bi-arrow-up-right"></i> +8.2%</small>
                        </div>
                        <i class="bi bi-cash-coin fs-1 text-secondary"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm card-hover">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted text-uppercase small">Orders</div>
                            <h4 class="mb-0">1,284</h4>
                            <small class="text-success"><i class="bi bi-arrow-up-right"></i> +3.5%</small>
                        </div>
                        <i class="bi bi-bag-check fs-1 text-secondary"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm card-hover">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted text-uppercase small">Users</div>
                            <h4 class="mb-0">6,412</h4>
                            <small class="text-primary"><i class="bi bi-people"></i> +120 new</small>
                        </div>
                        <i class="bi bi-people fs-1 text-secondary"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm card-hover">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted text-uppercase small">Tickets</div>
                            <h4 class="mb-0">34</h4>
                            <small class="text-danger"><i class="bi bi-arrow-down-right"></i> -12%</small>
                        </div>
                        <i class="bi bi-life-preserver fs-1 text-secondary"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Two-column: chart placeholder + recent orders --}}
    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white">
                    <h6 class="mb-0"><i class="bi bi-graph-up-arrow me-2"></i>Sales (Last 7 days)</h6>
                </div>
                <div class="card-body">
                    {{-- Replace with your chart (Chart.js / ApexCharts / etc.) --}}
                    <div class="border rounded d-flex align-items-center justify-content-center" style="height: 300px;">
                        <span class="text-muted">Chart placeholder</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h6 class="mb-0"><i class="bi bi-bag me-2"></i>Recent Orders</h6>
                    <a href="{{ url('/admin/orders') }}" class="btn btn-sm btn-outline-secondary">View all</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Customer</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ([
                                    ['id'=>1001,'name'=>'Azlan','total'=>'RM 129.00','status'=>'Paid','date'=>'2025-09-01'],
                                    ['id'=>1002,'name'=>'Mei Ling','total'=>'RM 259.90','status'=>'Pending','date'=>'2025-09-02'],
                                    ['id'=>1003,'name'=>'Kumar','total'=>'RM 89.50','status'=>'Shipped','date'=>'2025-09-02'],
                                    ['id'=>1004,'name'=>'John','total'=>'RM 45.00','status'=>'Cancelled','date'=>'2025-09-03'],
                                ] as $o)
                                <tr>
                                    <td>{{ $o['id'] }}</td>
                                    <td>{{ $o['name'] }}</td>
                                    <td>{{ $o['total'] }}</td>
                                    <td>
                                        @php
                                            $badge = [
                                                'Paid' => 'success',
                                                'Pending' => 'warning',
                                                'Shipped' => 'primary',
                                                'Cancelled' => 'danger',
                                            ][$o['status']] ?? 'secondary';
                                        @endphp
                                        <span class="badge text-bg-{{ $badge }}">{{ $o['status'] }}</span>
                                    </td>
                                    <td>{{ $o['date'] }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-white text-end">
                    <a href="{{ url('/admin/orders') }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-arrow-right-circle me-1"></i> Manage Orders
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
