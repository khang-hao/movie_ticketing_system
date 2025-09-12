@extends('layout')

@section('title', 'Booking')

@section('css')
    <link rel="stylesheet" href="https://npmcdn.com/flickity@2/dist/flickity.css">
    <link rel="stylesheet" href="{{ asset('css/movieTemplate/progress.css') }}">
    <link rel="stylesheet" href="{{ asset('css/movieTemplate/ticket-booking.css') }}">
    <link rel="stylesheet" href="{{ asset('css/movieTemplate/e-ticket.css') }}">
    <link rel="stylesheet" href="{{ asset('css/movieTemplate/payment.css') }}">
    <link href="https://fonts.googleapis.com/css?family=Yanone+Kaffeesatz:400,700" rel="stylesheet">
@endsection

@section('content')
    <div class="container" id="progress-container-id">
        <div class="row">
            <div class="col">
                <div class="px-0 pt-4 pb-0 mt-3 mb-3">
                    <form id="form" action="{{ route('booking.confirm') }}" method="POST">
                        @csrf

                        {{-- hidden fields --}}
                        <input type="hidden" name="show_id" id="show_id_input" value="{{ $shows->first()->id ?? '' }}">
                        <input type="hidden" name="selected_seats" id="selected_seats_input">
                        <input type="hidden" name="total_price" id="total_price_input">

                        <ul id="progressbar" class="progressbar-class">
                            <li class="active" id="step1">Show timing selection</li>
                            <li id="step2" class="not_active">Seat Selection</li>
                            <li id="step3" class="not_active">Payment</li>
                            <li id="step4" class="not_active">E-Ticket</li>
                        </ul>
                        <br>
                        <fieldset>
                            <div id="screen-select-div">
                                <h2>Show time Selection</h2>

                                {{-- Carousel of Dates --}}
                                <div class="carousel carousel-nav"
                                    data-flickity='{"contain": true, "pageDots": false, "draggable": true }'>
                                    @php
                                        $groupedShows = $shows->groupBy(function ($show) {
                                            return \Carbon\Carbon::parse($show->show_time)->toDateString();
                                        });
                                    @endphp

                                    @foreach ($groupedShows as $date => $dayShows)
                                        @php
                                            $carbonDate = \Carbon\Carbon::parse($date);
                                        @endphp

                                        <div class="carousel-cell day-cell" id="day-{{ $loop->index + 1 }}"
                                            onclick="myFunction({{ $loop->index + 1 }})" style="cursor:pointer;">
                                            <div>{{ $carbonDate->format('D') }}</div>
                                            <div class="date-numeric">{{ $carbonDate->format('d') }}</div>
                                            <div class="date-day">{{ strtoupper($carbonDate->format('M')) }}</div>
                                        </div>
                                    @endforeach
                                </div>

                                {{-- Time slots by cinema --}}
                                @foreach ($groupedShows as $date => $dayShows)
                                    <ul class="time-ul time-container" id="times-day-{{ $loop->index + 1 }}"
                                        style="display:none;">
                                        <li class="time-li">
                                            <div class="screens">
                                                GSC 1 Utama
                                            </div>
                                            <div class="time-btn">
                                                @foreach ($dayShows as $show)
                                                    <button type="button" class="screen-time"
                                                        onclick="timeFunction({{ $show->id }})">
                                                        {{ \Carbon\Carbon::parse($show->show_time)->format('g:i A') }}
                                                    </button>
                                                @endforeach
                                            </div>
                                        </li>
                                    </ul>
                                @endforeach

                            </div>
                            <input id="screen-next-btn" type="button" name="next-step" class="next-step"
                                value="Continue Booking" disabled />
                        </fieldset>

                        <fieldset>

                            <div>
                                @if ($shows->count() > 0)
                                    <iframe id="seat-sel-iframe"
                                        style="  box-shadow: 0 14px 12px 0 var(--theme-border), 0 10px 50px 0 var(--theme-border); width: 800px; height: 550px; display: block; margin-left: auto; margin-right: auto;"
                                        src="{{ route('booking.seat', ['show_id' => $shows->first()->id ?? 0]) }}">
                                    </iframe>
                                @else
                                    <p>No shows available</p>
                                @endif
                            </div>
                            <br>
                            <<input type="button" name="next-step" class="next-step" value="Proceed to Payment"
                                onclick="goToPayment()" />
                            <input type="button" name="previous-step" class="previous-step" value="Back" />
                        </fieldset>
                        <fieldset>
                            <!-- Payment Page -->
                            <div id="payment_div">
                                <div class="payment-row">
                                    <div class="col-75">
                                        <div class="payment-container">
                                            <div class="payment-row">
                                                <div class="col-50">
                                                    <h3 id="payment-h3">Payment</h3>
                                                    <div class="payment-row payment">
                                                        <div class="col-100 payment">
                                                            <label for="card" class="method card">
                                                                <div class="icon-container">
                                                                    <i class="fa fa-cc-visa" style="color: navy"></i>
                                                                    <i class="fa fa-cc-amex" style="color: blue"></i>
                                                                    <i class="fa fa-cc-mastercard" style="color: red"></i>
                                                                    <i class="fa fa-cc-discover" style="color: orange"></i>
                                                                </div>
                                                                <div class="radio-input">
                                                                    <input type="radio" id="card"
                                                                        name="payment_method" value="credit_card" checked />
                                                                    Pay with Credit Card
                                                                </div>
                                                            </label>
                                                        </div>

                                                        {{-- <div class="col-50 payment">
                                                            <label for="paypal" class="method paypal">
                                                                <div class="icon-container">
                                                                    <i class="fa fa-paypal" style="color: navy"></i>
                                                                </div>
                                                                <div class="radio-input">
                                                                    <input id="paypal" type="radio" checked>
                                                                    Pay $30.00 with PayPal
                                                                </div>
                                                            </label>
                                                        </div> --}}

                                                    </div>

                                                    <div class="payment-row">
                                                        <div class="col-50">
                                                            <label for="cname">Cardholder's Name</label>
                                                            <input type="text" id="cname" name="cardname"
                                                                placeholder="Firstname Lastname" required />
                                                        </div>
                                                        <div class="col-50">
                                                            <label for="ccnum">Credit card number</label>
                                                            <input type="text" id="ccnum" name="cardnumber"
                                                                placeholder="xxxx-xxxx-xxxx-xxxx" required />
                                                        </div>
                                                    </div>

                                                    <div class="payment-row">
                                                        <div class="col-50">
                                                            <div class="payment-row">
                                                                <div class="col-50">
                                                                    <label for="expmonth">Exp Month</label>
                                                                    <input type="text" id="expmonth" name="expmonth"
                                                                        placeholder="mm" required />
                                                                </div>
                                                                <div class="col-50">
                                                                    <label for="expyear">Exp Year</label>
                                                                    <input type="text" id="expyear" name="expyear"
                                                                        placeholder="yyyy" required />
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-50">
                                                            <label for="cvv">CVV</label>
                                                            <input type="text" id="cvv" name="cvv"
                                                                placeholder="123" required />
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <input type="submit" class="next-step pay-btn" value="Confirm Payment" />
                            <input type="button" class="cancel-pay-btn" value="Cancel Payment"
                                onclick="location.href='/';" />
                        </fieldset>

                        @if (isset($booking))
                            {{-- Show e-ticket --}}
                            <fieldset>
                                <h2>E-Ticket</h2>
                                <div class="ticket-body">
                                    <div class="ticket">
                                        <div class="holes-top"></div>
                                        <div class="title">
                                            <p class="cinema">MyShowz Entertainment</p>
                                            <p class="movie-title">{{ $booking->show->movie->title }}</p>
                                        </div>
                                        <div class="poster">
                                            <img src="{{ $booking->show->movie->poster_url }}"
                                                alt="{{ $booking->show->movie->title }}" />
                                        </div>
                                        <div class="info">
                                            <table class="info-table ticket-table">
                                                <tr>
                                                    <th>SCREEN</th>
                                                    <th>ROW</th>
                                                    <th>SEAT</th>
                                                </tr>
                                                @foreach ($booking->bookingDetails as $detail)
                                                    <tr>
                                                        <td class="bigger">{{ $booking->show->hall->name }}</td>
                                                        <td class="bigger">{{ $detail->seat->seat_row }}</td>
                                                        <td class="bigger">{{ $detail->seat->seat_number }}</td>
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
                                                    <td>{{ number_format($booking->total_price, 2) }}</td>
                                                    <td>{{ \Carbon\Carbon::parse($booking->show->show_time)->format('d/m/Y') }}
                                                    </td>
                                                    <td>{{ \Carbon\Carbon::parse($booking->show->show_time)->format('H:i') }}
                                                    </td>
                                                </tr>
                                            </table>
                                        </div>
                                        <div class="holes-lower"></div>
                                        <div class="serial">
                                            <p>Booking ID: {{ $booking->id }}</p>
                                            <div>
                                                {{-- {!! QrCode::size(100)->generate(route('booking.ticket', $booking->id)) !!} --}}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <input type="button" name="previous-step" class="home-page-btn"
                                    value="Browse to Home Page" onclick="location.href='/'" />
                            </fieldset>
                        @else
                            {{-- Original booking form steps --}}
                            <h1>Failed</h1>
                        @endif

                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        document.getElementById('form').addEventListener('submit', function(e) {
            console.log('Submitting:',
                'show_id=', document.getElementById('show_id_input').value,
                'selected_seats=', document.getElementById('selected_seats_input').value,
                'total_price=', document.getElementById('total_price_input').value,
                'payment_method=', document.querySelector('input[name="payment_method"]:checked')?.value
            );
        });


        let prevDayId = "day-1";
        let prevTimesId = "times-day-1";

        window.onload = function() {
            document.getElementById("screen-next-btn").disabled = true;

            // highlight first day
            const firstDay = document.getElementById(prevDayId);
            if (firstDay) {
                firstDay.style.background = "#df0e62";
            }

            // show first day times
            const firstTimes = document.getElementById(prevTimesId);
            if (firstTimes) {
                firstTimes.style.display = "block";
            }
        }

        function timeFunction(showId) {
            // enable continue
            document.getElementById("screen-next-btn").disabled = false;

            // set hidden show_id field
            const showInput = document.getElementById('show_id_input');
            if (showInput) showInput.value = showId;

            // load seat map for selected show into iframe
            const iframe = document.getElementById('seat-sel-iframe');
            if (iframe) {
                // blade expands route('booking.seat') -> /booking/seat
                iframe.src = "{{ route('booking.seat') }}" + "?show_id=" + encodeURIComponent(showId);
            }

            console.log("Selected show:", showId);
        }


        function myFunction(id) {
            // reset previous highlight
            const prevDay = document.getElementById(prevDayId);
            if (prevDay) {
                prevDay.style.background = "rgb(243, 235, 235)";
            }

            // highlight new date
            const newDayId = "day-" + id;
            const newDay = document.getElementById(newDayId);
            if (newDay) {
                newDay.style.background = "#df0e62";
                prevDayId = newDayId;
            }

            // hide previous times
            const prevTimes = document.getElementById(prevTimesId);
            if (prevTimes) {
                prevTimes.style.display = "none";
            }

            // show new times
            const newTimesId = "times-day-" + id;
            const newTimes = document.getElementById(newTimesId);
            if (newTimes) {
                newTimes.style.display = "block";
                prevTimesId = newTimesId;
            }
        }

        let selectedSeats = [];
        let bookingTotal = 0;

        window.addEventListener('message', function(event) {
            if (event.data.type === 'seatSelection') {
                selectedSeats = event.data.seats;
                bookingTotal = event.data.total;

                console.log("Seats selected:", selectedSeats);
                console.log("Total price:", bookingTotal);
            }
        });

        function goToPayment() {
            if (!selectedSeats || selectedSeats.length === 0) {
                alert("Please select at least one seat before proceeding.");
                return;
            }

            document.getElementById('selected_seats_input').value = selectedSeats.join(',');
            document.getElementById('total_price_input').value = bookingTotal.toFixed(2);
            // ensure show_id_input is set (timeFunction should set it)
            console.log('goToPayment set:', document.getElementById('show_id_input').value,
                document.getElementById('selected_seats_input').value,
                document.getElementById('total_price_input').value
            );

            // show payment fieldset (your UI uses fieldsets; adjust if your wizard lib expects different behavior)
            document.querySelector('fieldset:nth-of-type(3)').style.display = 'block';
            document.querySelector('fieldset:nth-of-type(2)').style.display = 'none';
        }
    </script>


    <script src="https://npmcdn.com/flickity@2/dist/flickity.pkgd.js"></script>
    <script type="text/javascript" src='https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js'>
    </script>
    <script type="text/javascript" src='https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js'></script>
    <script src=" {{ asset('js/movieTemplate/ticket-booking.js') }}"></script>
@endsection
