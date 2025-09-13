@extends('layouts.admin')

@section('title', 'Booking Detail')

@section('content')
    <div class="container py-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.bookings') }}">Bookings</a></li>
                <li class="breadcrumb-item active" aria-current="page">Booking #{{ $booking->id }}</li>
            </ol>
        </nav>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Booking Details</h5>
            </div>
            <div class="card-body">
                <p><strong>User:</strong> {{ $booking->user->name }} ({{ $booking->user->email }})</p>
                <p><strong>Movie:</strong> {{ $booking->show->movie->title }}</p>
                <p><strong>Show Time:</strong> {{ $booking->show->show_time }}</p>
                <p><strong>Hall:</strong> {{ $booking->show->hall->id ?? 'N/A' }}</p>
                <p><strong>Seats:</strong>
                    {{ $booking->bookingDetails->map(fn($d) => $d->seat->seat_row . str_pad($d->seat->seat_number, 2, '0', STR_PAD_LEFT))->sort()->join(', ') }}
                </p>
                <p><strong>Total Price:</strong> RM {{ number_format($booking->total_price, 2) }}</p>
                <p><strong>Status:</strong> {{ ucfirst($booking->status) }}</p>
            </div>
        </div>
    </div>
@endsection
