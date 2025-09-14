@extends('layouts.admin')

@section('title', 'Add Booking')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/movieTemplate/jquery.seat-charts.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        .front {
            margin: 5px 4px 45px 38px;
            background-color: #df0e62;
            color: #fff;
            text-align: center;
            padding: 9px 0;
            border-radius: 3px;
        }

        div.seatCharts-container {
            border-right: 1px solid #adadad;
            width: auto !important;
            margin-right: 20px;
            padding: 0 20px 0 0;
            float: left;
        }

        div.seatCharts-row {
            height: 35px;
        }

        div.seatCharts-cell {
            color: var(--theme-title);
            height: 29px;
            width: 29px;
            line-height: 27px;
            margin: 3px;
            float: left;
            text-align: center;
            outline: none;
            font-size: 13px;
        }

        div.seatCharts-seat {
            color: #fff;
            cursor: pointer;
            -webkit-border-radius: 3px;
            -moz-border-radius: 3px;
            border-radius: 3px;
        }

        div.seatCharts-seat.available {
            background-color: #949494;
        }

        div.seatCharts-seat.focused {
            background-color: #00B70C;
            border: none;
        }

        div.seatCharts-seat.selected {
            background-color: #00B70C;
        }

        div.seatCharts-seat.unavailable {
            background-color: #D00000;
            cursor: not-allowed;
        }

        div.seatCharts-legend {
            padding-left: 0px;
        }

        ul.seatCharts-legendList {
            padding-left: 0px;
        }

        .seatCharts-legendItem {
            margin-top: 10px;
            line-height: 2;
            color: var(--theme-title);
        }

        span.seatCharts-legendDescription {
            margin-left: 5px;
            line-height: 30px;
        }
    </style>
@endpush

@section('content')
    <div class="container py-4">
        <h4 class="fw-semibold mb-3"><i class="bi bi-plus-circle me-2"></i> Add Booking</h4>

        <form action="{{ route('admin.bookings.store') }}" method="POST" id="bookingForm">
            @csrf
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">User <span class="text-danger">*</span></label>
                            <select class="form-select" id="user_id" name="user_id" required>
                                <option selected disabled>Search user…</option>
                                @foreach ($users as $u)
                                    <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->email }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Payment Method <span class="text-danger">*</span></label>
                            <select class="form-select" id="payment_method" name="payment_method" required>
                                <option selected disabled>Choose payment…</option>
                                <option value="card">Credit/Debit Card</option>
                                <option value="ewallet">E-Wallet</option>
                                <option value="online_banking">Online Banking</option>
                            </select>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Show <span class="text-danger">*</span></label>
                            <select class="form-select" id="show_id" name="show_id" required>
                                <option selected disabled>Choose show…</option>
                                @foreach ($shows as $s)
                                    <option value="{{ $s->id }}">
                                        {{ $s->movie->title }} — {{ $s->show_time }} (Hall {{ $s->hall_id }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                    </div>

                    <hr>

                    <div id="seat-section" style="display:none;">
                        <h5 class="fw-semibold mb-2">Select Seats</h5>
                        <div class="row g-3">
                            <div class="col-md-8">
                                <div id="admin-seat-map" style="min-height:360px;">
                                    <div class="front text-center mb-2">SCREEN</div>
                                </div>
                                <div id="admin-legend" class="mt-2"></div>
                            </div>

                            <div class="col-md-4">
                                <div class="card border-0 shadow-sm">
                                    <div class="card-body">
                                        <p><small>Selected seats (<span id="counter">0</span>):</small></p>
                                        <div id="selected-seats" class="mb-2"></div>
                                        <hr>
                                        <p>Ticket Price: RM <span id="ticket-price">0.00</span></p>
                                        <p>Service Fee (RM 2.50 × <span id="fee-count">0</span>): RM <span
                                                id="fee-price">0.00</span></p>
                                        <hr>
                                        <p><strong>Total Price: RM <span id="total-price">0.00</span></strong></p>

                                        <input type="hidden" name="selected_seats" id="selected_seats">
                                        <input type="hidden" name="total_price" id="total_price">
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
                <div class="card-footer bg-white text-end">
                    <a href="{{ route('admin.bookings') }}" class="btn btn-secondary">Cancel</a>
                    <button class="btn btn-primary" type="submit" id="submitBtn" disabled>
                        <i class="bi bi-check2-circle me-1"></i> Create
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/movieTemplate/jquery-3.3.1.min.js') }}"></script>
    <script src="{{ asset('js/movieTemplate/jquery.seat-charts.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#user_id').select2({
                placeholder: "Search user…",
                allowClear: true
            });
        });
    </script>
    <script>
        (function($) {
            let selectedSeats = [];
            let seatPrice = 0;
            let sc;

            $(document).ready(function() {
                $('#user_id, #payment_method').on('change', function() {
                    validateForm();
                });

                $('#show_id').on('change', async function() {
                    const showId = $(this).val();
                    $('#seat-section').show();
                    $('#admin-seat-map').html('<div class="text-center">Loading seat map...</div>');
                    $('#admin-legend').empty();

                    try {
                        const res = await fetch(`/admin/bookings/seat/${showId}`);
                        const data = await res.json();

                        seatPrice = data.showPrice;
                        selectedSeats = [];
                        updateUI();

                        $('#admin-seat-map').replaceWith(
                            '<div id="admin-seat-map"><div class="front text-center mb-2">SCREEN</div></div>'
                        );

                        sc = $('#admin-seat-map').seatCharts({
                            map: data.map,
                            naming: {
                                top: true,
                                left: true,
                                getLabel: function(character, row, col) {
                                    const rowLetter = String.fromCharCode(65 + (row -
                                        1));
                                    const colNum = String(col).padStart(2, '0');
                                    return rowLetter + colNum;
                                },
                                getId: function(character, row, col) {
                                    const rowLetter = String.fromCharCode(65 + (row -
                                        1));
                                    const colNum = String(col).padStart(2, '0');
                                    return rowLetter + colNum;
                                }
                            },
                            legend: {
                                node: $('#admin-legend'),
                                items: [
                                    ['a', 'available', 'Available'],
                                    ['a', 'unavailable', 'Sold'],
                                    ['a', 'selected', 'Selected']
                                ]
                            },
                            click: function() {
                                const seatId = this.settings.id;
                                if (this.status() === 'available') {
                                    if (!selectedSeats.includes(seatId)) selectedSeats
                                        .push(seatId);
                                    updateUI();
                                    return 'selected';
                                } else if (this.status() === 'selected') {
                                    selectedSeats = selectedSeats.filter(s => s !==
                                        seatId);
                                    updateUI();
                                    return 'available';
                                } else {
                                    return this.style();
                                }
                            }
                        });

                        data.soldSeats.forEach(function(lbl) {
                            try {
                                sc.get([lbl]).status('unavailable');
                            } catch (e) {
                                console.warn('mark sold fail', lbl);
                            }
                        });

                    } catch (e) {
                        console.error(e);
                        $('#admin-seat-map').html(
                            '<div class="text-danger">Failed to load seat map.</div>');
                    }
                });
            });

            function updateUI() {
                $('#counter').text(selectedSeats.length);
                $('#selected-seats').empty();

                selectedSeats.forEach(s => {
                    $('#selected-seats').append('<span class="badge bg-success me-1">' + s + '</span>');
                });

                const qty = selectedSeats.length;
                const fee = 2.50;

                let ticketTotal = qty * seatPrice;
                let feeTotal = qty * fee;
                let grandTotal = ticketTotal + feeTotal;

                $('#ticket-price').text(ticketTotal.toFixed(2));
                $('#fee-count').text(qty);
                $('#fee-price').text(feeTotal.toFixed(2));
                $('#total-price').text(grandTotal.toFixed(2));

                $('#selected_seats').val(selectedSeats.join(','));
                $('#total_price').val(grandTotal);

                validateForm();
            }

            function validateForm() {
                const userSelected = $('#user_id').val();
                const paymentSelected = $('#payment_method').val();
                const seatsSelected = selectedSeats.length > 0;

                if (userSelected && paymentSelected && seatsSelected) {
                    $('#submitBtn').prop('disabled', false);
                } else {
                    $('#submitBtn').prop('disabled', true);
                }
            }


        })(jQuery);
    </script>
@endpush
