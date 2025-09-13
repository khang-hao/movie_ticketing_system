@extends('layouts.admin')

@section('title', 'Booking Detail')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/movieTemplate/jquery.seat-charts.css') }}">
    {{-- <link rel="stylesheet" href="{{ asset('css/movieTemplate/seat-selection.css') }}"> --}}
@endpush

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
                <p><strong>User:</strong> {{ $booking->user->name }} ({{ $booking->user->email }})</p><br>
                <p><strong>Movie:</strong> {{ $booking->show->movie->title }}</p><br>
                <p><strong>Show Time:</strong> {{ $booking->show->show_time }}</p><br>
                <p><strong>Hall:</strong> {{ $booking->show->hall->id ?? 'N/A' }}</p><br>
                <p><strong>Seats:</strong>
                    {{ $booking->bookingDetails->map(fn($d) => $d->seat->seat_row . str_pad($d->seat->seat_number, 2, '0', STR_PAD_LEFT))->sort()->join(', ') }}
                </p><br>
                <p><strong>Total Price:</strong> RM {{ number_format($booking->total_price, 2) }}</p><br>
                <p><strong>Status:</strong> {{ ucfirst($booking->status) }}</p><br>
                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#changeSeatModal"
                    data-booking-id="{{ $booking->id }}" data-user-name="{{ $booking->user->name ?? 'N/A' }}"
                    data-current-seats="{{ $booking->bookingDetails->map(fn($d) => $d->seat->seat_row . str_pad($d->seat->seat_number, 2, '0', STR_PAD_LEFT))->join(', ') }}">
                    <i class="bi bi-pencil-square"></i>
                </button>
            </div>
        </div>
    </div>

    {{-- Change Seat Modal --}}
    @include('layouts.change-seat-modal')

    @push('scripts')
        <script src="{{ asset('js/change-seat.js') }}"></script>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                let seatMap = document.getElementById("seat-map");
                let oldSeats = document.getElementById("old_seats").value.split(",");
                let bookingId = document.getElementById("booking_id").value;
                let requiredSeats = oldSeats.length;
                let selectedSeats = [...oldSeats];

                // Load seat layout from API
                fetch(`/api/seats/${bookingId}`)
                    .then(res => res.json())
                    .then(data => {
                        seatMap.innerHTML = "";
                        data.seats.forEach(seat => {
                            let seatBtn = document.createElement("button");
                            seatBtn.innerText = seat.seat_number;
                            seatBtn.className = "m-1 btn btn-sm " +
                                (seat.is_booked && !oldSeats.includes(seat.seat_number) ? "btn-danger" :
                                    (oldSeats.includes(seat.seat_number) ? "btn-warning" :
                                        "btn-outline-primary"));

                            seatBtn.disabled = seat.is_booked && !oldSeats.includes(seat.seat_number);

                            seatBtn.addEventListener("click", () => {
                                if (oldSeats.includes(seat.seat_number)) {
                                    // Allow deselect old seat
                                    seatBtn.classList.toggle("btn-warning");
                                    seatBtn.classList.toggle("btn-outline-primary");

                                    if (selectedSeats.includes(seat.seat_number)) {
                                        selectedSeats = selectedSeats.filter(s => s !== seat
                                            .seat_number);
                                    } else {
                                        selectedSeats.push(seat.seat_number);
                                    }
                                } else {
                                    // New seat selection
                                    if (selectedSeats.includes(seat.seat_number)) {
                                        selectedSeats = selectedSeats.filter(s => s !== seat
                                            .seat_number);
                                        seatBtn.classList.replace("btn-primary",
                                            "btn-outline-primary");
                                    } else {
                                        selectedSeats.push(seat.seat_number);
                                        seatBtn.classList.replace("btn-outline-primary",
                                            "btn-primary");
                                    }
                                }
                            });

                            seatMap.appendChild(seatBtn);
                        });
                    });

                // Save seat change
                document.getElementById("saveSeatChange").addEventListener("click", () => {
                    if (selectedSeats.length !== requiredSeats) {
                        alert(`You must select exactly ${requiredSeats} seats.`);
                        return;
                    }

                    fetch(`/api/seats/change-seat`, {
                            method: "POST",
                            headers: {
                                "Content-Type": "application/json",
                                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
                            },
                            body: JSON.stringify({
                                booking_id: bookingId,
                                seats: selectedSeats
                            })
                        })
                        .then(res => res.json())
                        .then(data => {
                            if (data.error) {
                                alert(data.error);
                            } else {
                                alert("Seats updated successfully!");
                                location.reload();
                            }
                        });
                });
            });
        </script>
    @endpush
@endsection
