@extends('layout')

@section('title', 'Booking')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/movieTemplate/e-ticket.css') }}">
@endsection

@section('content')

    @if (session('success'))
        <script>
            window.onload = function() {
                alert("{{ session('success') }}");
                window.location.href = "{{ route('booking.history_detail', session('booking_id')) }}";
            };
        </script>
    @endif

    <div class="w3l-breadcrumbs">
        <nav id="breadcrumbs" class="breadcrumbs">
            <div class="container page-wrapper">
                <a href="{{ route('booking.history') }}">Booking</a> » <span class="breadcrumb_last"
                    aria-current="page">List</span>
            </div>
        </nav>
    </div>

    <section class="w3l-grids">

        <div class="grids-main py-3">

            <div class="container py-lg-4">

                <div class="headerhny-title">
                    <h2 style="color: var(--theme-rose); font-size: 2rem; text-align: center"><b>Booking History</b></h2>
                </div>

                <div class="booking-history">

                    @if ($bookings->isEmpty())
                        <h3>You have no past bookings.</h3>
                    @else
                        <table class="table table-bordered">

                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Movie</th>
                                    <th>Hall</th>
                                    <th>Showtime</th>
                                    <th>Total Price</th>
                                    <th>Status</th>
                                    <th>Payment</th>
                                    <th>Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($bookings as $i => $booking)
                                    <tr @if($booking->show->hall->trashed()) class="table-danger" @endif>
                                        <td>{{ $i + 1 }}</td>
                                        <td>{{ $booking->show->movie->title }}</td>
                                        <td>{{ $booking->show->hall->id }}</td>
                                        <td>{{ \Carbon\Carbon::parse($booking->show->show_time)->format('d M Y, h:i A') }}
                                        </td>
                                        <td>RM {{ number_format($booking->total_price, 2) }}</td>
                                        <td>{{ ucfirst($booking->status) }}</td>
                                        <td>{{ $booking->payment->status ?? 'N/A' }}</td>
                                        <td>
                                            <a href="{{ route('booking.history_detail', $booking->id) }}"
                                                class="btn btn-primary btn-sm">View</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>

                        </table>

                    @endif

                </div>

            </div>

            <div class="button-center text-center mt-3">
                <a href="{{ route('movies.index') }}" class="btn view-button"><span class="fa fa-angle-double-left ml-2"
                        aria-hidden="true"></span> Back</a>
            </div>

        </div>

    </section>

@endsection
