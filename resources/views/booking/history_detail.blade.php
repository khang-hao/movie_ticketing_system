@extends('layout')

@section('title', 'Booking')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/movieTemplate/e-ticket.css') }}">
@endsection

@section('content')

    <div class="w3l-breadcrumbs">
        <nav id="breadcrumbs" class="breadcrumbs">
            <div class="container page-wrapper">
                <a href="{{ route('booking.history') }}">Booking</a> » <span class="breadcrumb_last"
                    aria-current="page">Details</span>
            </div>
        </nav>
    </div>

    <section class="w3l-grids">

        <div class="grids-main py-3">

            <div class="py-lg-4">

                <div class="headerhny-title" style="text-align: center">
                    <h2 style="color: var(--theme-rose); font-size: 2rem"><b>E-Ticket</b></h2>
                    <p style="margin-top: 5px; color: gray; font-size: 0.9rem;">
                        Booking Time: {{ \Carbon\Carbon::parse($booking->created_at)->format('d/m/Y H:i:s') }}
                    </p>
                </div>

                <div class="ticket-body">
                    <div class="ticket">
                        <div class="holes-top"></div>
                        <div class="title" style="text-align: center">
                            <p class="cinema">MyShowz Entertainment</p>
                            <p class="movie-title">{{ $booking->show->movie->title }}</p>
                        </div>
                        <div class="poster">
                            <img style="width:100%" src="{{ asset('images/posters/' . $booking->show->movie->poster_url) }}"
                                alt="{{ $booking->show->movie->title }}" />
                        </div>
                        <div class="info">
                            <table class="info-table ticket-table">
                                <tr>
                                    <th>SCREEN</th>
                                    <th>ROW</th>
                                    <th>SEAT</th>
                                </tr>
                                @foreach ($booking->bookingDetails->sortBy(fn($d) => $d->seat->seat_row . str_pad($d->seat->seat_number, 2, '0', STR_PAD_LEFT)) as $detail)
                                    <tr>
                                        <td class="bigger">Hall {{ $booking->show->hall->id }}@if ($booking->show->hall->trashed())
                                                <div style="color: darkred; font-size: 15px">[Unavailable]</div>
                                            @endif
                                        </td>
                                        <td class="bigger">{{ $detail->seat->seat_row }}</td>
                                        <td class="bigger">{{ str_pad($detail->seat->seat_number, 2, '0', STR_PAD_LEFT) }}
                                            <div
                                                style="color: {{ $detail->seat->seat_type === 'vip' ? 'darkgoldenrod' : 'black' }}; font-size: 15px">
                                                [{{ ucfirst($detail->seat->seat_type ?? 'Regular') }}]
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </table>
                            <table class="info-table ticket-table">
                                <tr>
                                    <th>PRICE</th>
                                    <th>DATE</th>
                                    <th>TIME</th>
                                </tr>
                                <tr>
                                    <td>RM {{ number_format($booking->total_price, 2) }}</td>
                                    <td>{{ \Carbon\Carbon::parse($booking->show->show_time)->format('d/m/Y') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($booking->show->show_time)->format('H:i') }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="holes-lower"></div>
                        <div class="serial text-center">
                            <p>Booking ID: {{ $booking->id }}</p>

                            @if ($booking->show->hall && !$booking->show->hall->trashed())
                                <div class="qr-code mt-3">
                                    {!! QrCode::size(120)->generate(route('booking.history_detail', $booking->id)) !!}
                                </div>
                            @else
                                <div class="alert alert-warning mt-3" role="alert">
                                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                    <strong>Warning:</strong> The hall for this booking is temporarily unavailable. Please
                                    contact support if you have any questions.
                                </div>
                            @endif
                        </div>
                        <div class="holes-lower"></div>
                    </div>
                </div>

            </div>

            <div class="button-center text-center mt-3">
                <a href="{{ route('booking.history') }}" class="btn view-button"><span class="fa fa-angle-double-left ml-2"
                        aria-hidden="true"></span> Back</a>
            </div>

        </div>

    </section>

@endsection
