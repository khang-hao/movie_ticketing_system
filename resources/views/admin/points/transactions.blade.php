@extends('layouts.admin')

@section('title', 'Reward Transactions')

@section('content')
    <div class="container py-4">
        {{-- <pre>{{ json_encode($transactions, JSON_PRETTY_PRINT) }}</pre> --}}

        {{-- Breadcrumbs --}}
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.points') }}">Points</a></li>
                <li class="breadcrumb-item active" aria-current="page">Transactions</li>
            </ol>
        </nav>

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h4 class="fw-semibold mb-1"><i class="bi bi-clock-history me-2"></i> Reward Transactions</h4>
                <div class="text-muted">
                    {{-- Static placeholders — replace with real values when dynamic --}}
                    <span class="me-3">User: <strong>{{ $point->user->name }}</strong></span>
                    <span class="me-3">Email: {{ $point->user->email }} </span>
                </div>
            </div>
            <div>
                <a href="{{ route('admin.points') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Back to Points
                </a>
            </div>
        </div>

        {{-- Balance Summary --}}
        <div class="row g-3 mb-3">
            <div class="col-sm-6 col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small text-uppercase">Current Balance</div>
                            <h4 class="mb-0">{{ $point->points ?? 0 }}</h4>
                        </div>
                        <i class="bi bi-stars fs-1 text-secondary"></i>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small text-uppercase">Points Issued (30d)</div>
                            <h5 class="mb-0">+{{ $pointsAdded }} </h5>
                        </div>
                        <i class="bi bi-arrow-up-right-circle fs-1 text-secondary"></i>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small text-uppercase">Points Redeemed (30d)</div>
                            <h5 class="mb-0">{{ $pointsDeducted }} </h5>
                        </div>
                        <i class="bi bi-arrow-down-right-circle fs-1 text-secondary"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Transactions Table --}}
        <div class="card border-0 shadow-sm w-75" style="justify-self: center;">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h6 class="mb-0">History</h6>
                <form method="GET" action="{{ route('admin.points.transactions') }}" class="mb-3 d-flex gap-2">
                    <input type="hidden" name="point_id" value="{{ request('point_id') }}">

                    <input type="text" name="reason" class="form-control form-control-sm" placeholder="Search reason…"
                        value="{{ request('reason') }}">

                    <button class="btn btn-outline-secondary" type="submit">Filter</button>

                    {{-- Clear button resets filter --}}
                    <a href="{{ route('admin.points.transactions', ['point_id' => request('point_id')]) }}"
                        class="btn btn-outline-danger">
                        Clear
                    </a>
                </form>
            </div>

            @include('admin.points._transaction_table')
        </div>
    </div>
@endsection

@push('scripts')
    <script src=" {{ asset('js/pagination.js') }}"></script>
@endpush
