@extends('layouts.admin')

@section('title', 'Bookings')

@section('content')
    <div class="container py-4">
        {{-- Breadcrumbs --}}
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                <li class="breadcrumb-item active" aria-current="page">Bookings</li>
            </ol>
        </nav>

        {{-- Page Header --}}
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-semibold mb-0"><i class="bi bi-ticket-perforated me-2"></i> Booking Management</h4>
            <a href="{{ route('admin.bookings.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i> Add Booking
            </a>
        </div>

        {{-- Table --}}
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h6 class="mb-0"><i class="bi bi-people me-2"></i> Bookings List</h6>

                {{-- Filter --}}
                <form method="GET" action="{{ route('admin.bookings') }}" class="mb-0 d-flex gap-2">
                    <input type="text" name="search" class="form-control form-control-sm"
                        placeholder="Search Name or Email" value="{{ request('search') }}">
                    <button class="btn btn-outline-secondary btn-sm" type="submit">Filter</button>
                    <a href="{{ route('admin.bookings') }}" class="btn btn-outline-danger btn-sm">Clear</a>
                </form>
            </div>

            {{-- Booking Table --}}
            @include('admin.booking._booking_table')
        </div>
    </div>

    @push('scripts')
        <script src="{{ asset('js/change-seat.js') }}"></script>
        <script src="{{ asset('js/pagination.js') }}"></script>
    @endpush
@endsection
