@extends('layout')

@section('title', 'Booking')

@section('css')
    <link rel="stylesheet" href="https://npmcdn.com/flickity@2/dist/flickity.css">
    <link rel="stylesheet" href="{{ asset('css/movieTemplate/progress.css') }}">
    <link rel="stylesheet" href="{{ asset('css/movieTemplate/ticket-booking.css') }}">
    <link rel="stylesheet" href="{{ asset('css/movieTemplate/e-ticket.css') }}">
    <link rel="stylesheet" href="{{ asset('css/movieTemplate/payment.css') }}">
    <link href="https://fonts.googleapis.com/css?family=Yanone+Kaffeesatz:400,700" rel="stylesheet">
    <style>
        #stripe-card-element {
            all: unset !important;
        }

        #stripe-card-element.StripeElement--focus {
            all: unset !important;
        }

        #stripe-card-element.StripeElement--invalid {
            all: unset !important;
        }
    </style>
@endsection

@section('content')
    <div class="container" id="progress-container-id">
        <div class="row">
            <div class="col">
                <div class="px-0 pt-4 pb-0 mt-3 mb-3">
                    <form id="form" action="{{ route('booking.confirm') }}" method="POST">
                        @csrf

                        <input type="hidden" name="show_id" id="show_id_input" value="{{ $shows->first()->id ?? '' }}">
                        <input type="hidden" name="selected_seats" id="selected_seats_input">
                        <input type="hidden" name="total_price" id="total_price_input">
                        <input type="hidden" name="applied_code" id="applied_code_input">
                        <input type="hidden" name="applied_discount" id="applied_discount_input" value="0">


                        <ul id="progressbar" class="progressbar-class">
                            <li class="active" id="step1">Show timing selection</li>
                            <li id="step2" class="not_active">Seat Selection</li>
                            <li id="step3" class="not_active">Summary</li>
                            <li id="step4" class="not_active">Payment</li>
                        </ul>

                        <br>

                        <fieldset>
                            <div id="screen-select-div">
                                <h2>Show time Selection</h2>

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

                                @foreach ($groupedShows as $date => $dayShows)
                                    <ul class="time-ul time-container" id="times-day-{{ $loop->index + 1 }}"
                                        style="display:none;">
                                        <li class="time-li">
                                            <div class="screens">
                                                GSC 1 Utama
                                            </div>
                                            <div class="time-btn">
                                                @php
                                                    $sortedShows = $dayShows->sortBy(function ($show) {
                                                        return \Carbon\Carbon::parse($show->show_time);
                                                    });
                                                @endphp

                                                @foreach ($sortedShows as $show)
                                                    @php
                                                        $isPast = \Carbon\Carbon::parse($show->show_time)->isPast();
                                                    @endphp

                                                    @if ($show->hall && !$show->hall->trashed())
                                                        <button type="button" class="screen-time"
                                                            onclick="{{ $isPast ? 'return false;' : "timeFunction($show->id, this)" }}"
                                                            style="{{ $isPast ? 'background: #ccc; color: #666; cursor: not-allowed !important;' : '' }}"
                                                            {{ $isPast ? 'disabled' : '' }}
                                                            data-hall="{{ $show->hall->id }}">
                                                            {{ \Carbon\Carbon::parse($show->show_time)->format('g:i A') }}
                                                        </button>
                                                    @endif
                                                @endforeach
                                            </div>
                                        </li>
                                    </ul>
                                @endforeach

                            </div>
                            <input id="screen-next-btn" type="button" name="next-step" class="next-step"
                                value="Select Seat" disabled />
                            <input type="button" name="previous-step" class="previous-step" value="Back"
                                onclick="location.href='{{ route('movies.index') }}'" />
                        </fieldset>

                        <fieldset>
                            <div>
                                @if ($shows->count() > 0)
                                    <iframe id="seat-sel-iframe"
                                        style="  box-shadow: 0 14px 12px 0 var(--theme-border), 0 10px 50px 0 var(--theme-border); width: 100%; height: 550px; display: block;"
                                        src="{{ route('booking.seat', ['show_id' => $shows->first()->id ?? 0]) }}">
                                    </iframe>
                                @else
                                    <p>No shows available</p>
                                @endif
                            </div>
                            <br>
                            <input type="button" name="next-step" class="next-step" value="Next" id="proceed-payment-btn"
                                disabled onclick="goToSummary()" />
                            <input type="button" name="previous-step" class="previous-step" value="Back" />
                        </fieldset>

                        <fieldset>
                            <h2 class="mb-4 text-center fw-bold text-primary">Booking Summary</h2>

                            <div class="card shadow-sm border-0 mx-auto" style="max-width: 600px;">
                                <div class="card-body p-4">
                                    <table class="table table-borderless mb-0">
                                        <tbody>
                                            <tr>
                                                <th class="text-muted">Movie</th>
                                                <td class="text-end fw-semibold" id="summary-movie">
                                                    {{ $movie->title ?? '' }}</td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted">Hall</th>
                                                <td class="text-end" id="summary-hall"></td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted">Showtime</th>
                                                <td class="text-end" id="summary-showtime"></td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted">Seats</th>
                                                <td class="text-end" id="summary-seats"></td>
                                            </tr>
                                            <tr class="border-top">
                                                <th class="text-muted">Subtotal</th>
                                                <td class="text-end" id="summary-subtotal"></td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted">Discount</th>
                                                <td class="text-end" id="summary-discount">– 0.00</td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted">Processing Fee</th>
                                                <td class="text-end" id="summary-fee"></td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted align-middle">Redeem Points</th>
                                                <td class="text-end">
                                                    <div class="d-flex justify-content-end align-items-center gap-2">
                                                        <div class="input-group input-group-sm" style="max-width: 140px;">
                                                            <input type="number" id="redeem-points"
                                                                name="point_used"min="0" class="form-control text-end"
                                                                placeholder="0" value="0">
                                                            <span class="input-group-text">pts</span>
                                                        </div>

                                                        <span id="user-points" class="badge bg-secondary">0 pts</span>
                                                    </div>

                                                    <small class="text-muted d-block mt-1">= RM <span
                                                            id="redeem-value">0.00</span></small>
                                                </td>
                                            </tr>

                                            <tr class="border-top">
                                                <th class="fw-bold fs-5">Total Amount</th>
                                                <td class="text-end fw-bold fs-5 text-primary" id="summary-total">RM 0.00
                                                </td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted">Expected Points Earned</th>
                                                <td class="text-end"><span id="summary-earned"
                                                        class="badge bg-success">0</span></td>
                                            </tr>

                                            <tr>
                                                <th class="fw-bold fs-5">Payment Method<span class="text-danger">*</span>
                                                </th>
                                                <td class="text-end">
                                                    <select class="form-select" id="payment_method" name="payment_method"
                                                        onchange="togglePaymentFields(this.value)" required>
                                                        <option selected disabled>Choose payment…</option>
                                                        <option value="card">Credit/Debit Card</option>
                                                        <option value="ewallet">E-Wallet</option>
                                                        <option value="online_banking">Online Banking</option>
                                                        <option value="stripe">Stripe</option>
                                                    </select>
                                                </td>
                                            </tr>

                                            {{-- Discount / Voucher box --}}
                                          <div class="voucher-wrap mt-3" style="max-width:600px; margin:0 auto;">
                                              <label class="fw-semibold mb-2" for="apply-code-input">Have a voucher/discount code?</label>
                                              <input type="text" id="apply-code-input" name="" class="form-control mb-2"
                                                    placeholder="Enter code e.g. VIP20" autocomplete="off">

                                              <div class="d-flex gap-2">
                                                  <button type="button" id="apply-code-btn" class="btn btn-primary" disabled>Apply</button>
                                                  <button type="button" id="clear-code-btn" class="btn btn-secondary">Clear</button>
                                              </div>

                                              <small id="apply-code-help" class="text-muted d-block mt-2"></small>
                                          </div>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <input type="button" name="next-step" class="next-step" value="Proceed to Payment"
                                id="go-to-payment-btn" />
                            <input type="button" name="previous-step" class="previous-step" value="Back"
                                onclick="backToSummary()" />
                        </fieldset>

                        <fieldset>
                            <div id="payment-card-fields" class="mt-3" style="display: none;">
                                <img src="{{ asset('images/payment/card.png') }}" alt="Credit Card" class="mb-3"
                                    style="max-width: 500px;">
                                <div class="payment-container">
                                    <div class="payment-row">
                                        <div class="col-50">
                                            <label for="cname">Cardholder's Name</label>
                                            <input type="text" id="cname" name="cardname"
                                                placeholder="Firstname Lastname" />
                                        </div>
                                        <div class="col-50">
                                            <label for="ccnum">Credit card number</label>
                                            <input type="text" id="ccnum" name="cardnumber"
                                                placeholder="xxxx-xxxx-xxxx-xxxx" />
                                        </div>
                                    </div>

                                    <div class="payment-row">
                                        <div class="col-50">
                                            <label for="expmonth">Exp Month</label>
                                            <input type="text" id="expmonth" name="expmonth" placeholder="mm" />
                                        </div>
                                        <div class="col-50">
                                            <label for="expyear">Exp Year</label>
                                            <input type="text" id="expyear" name="expyear" placeholder="yyyy" />
                                        </div>
                                    </div>

                                    <div class="payment-row">
                                        <div class="col-50">
                                            <label for="cvv">CVV</label>
                                            <input type="text" id="cvv" name="cvv" placeholder="123" />
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div id="payment-ewallet-fields" class="mt-3" style="display: none;">
                                <img src="{{ asset('images/payment/ewallet.png') }}" alt="E-Wallet" class="mb-3"
                                    style="max-width: 500px;">

                                <div class="form-group">
                                    <label for="provider">E-Wallet Provider</label>
                                    <select name="provider" id="provider" class="form-control">
                                        <option value="GrabPay">GrabPay</option>
                                        <option value="TouchNGo">Touch ‘n Go</option>
                                        <option value="Boost">Boost</option>
                                    </select>
                                </div>

                                <div class="form-group mt-2">
                                    <label for="phone">Phone Number (linked to E-Wallet)</label>
                                    <input type="text" name="phone" id="phone" class="form-control"
                                        placeholder="e.g. 0123456789">
                                </div>
                            </div>

                            <div id="payment-online-fields" class="mt-3" style="display: none;">
                                <img src="{{ asset('images/payment/online_banking.png') }}" alt="Online Banking"
                                    class="mb-3" style="max-width: 500px;">

                                <div class="form-group">
                                    <label for="bankName">Bank Name</label>
                                    <select name="bankName" id="bankName" class="form-control">
                                        <option value="Maybank">Maybank</option>
                                        <option value="CIMB">CIMB</option>
                                        <option value="PublicBank">Public Bank</option>
                                    </select>
                                </div>

                                <div class="form-group mt-2">
                                    <label for="accountNumber">Account Number</label>
                                    <input type="text" name="accountNumber" id="accountNumber" class="form-control"
                                        placeholder="e.g. 1234567890">
                                </div>
                            </div>

                            <div id="payment-stripe-fields" class="mt-3" style="display:none;">
                                <div class="mb-3 text-center">
                                    <img src="{{ asset('images/payment/stripe.png') }}" alt="Stripe"
                                        style="max-width: 200px;">
                                </div>

                                <div class="form-group">
                                    <label for="stripe-card-element" class="form-label">Card Details</label>
                                    <div id="stripe-card-element" class="form-control p-2">
                                    </div>
                                    <small id="stripe-card-errors" class="text-danger"></small>
                                </div>
                            </div>

                            <input type="submit" class="next-step pay-btn" id="confirm-pay-btn" value="Confirm Payment"
                                disabled />
                            <input type="button" name="previous-step" class="previous-step cancel-pay-btn"
                                value="Cancel Payment" onclick="backToSummary()" />
                        </fieldset>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        @php
            $user = Auth::user()->id;
        @endphp
        availablePoints = 0;
        async function fetchUserPoints() {
            try {
                const response = await fetch("api/points/{{ $user }}", {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                });

                const data = await response.json();
                availablePoints = data?.data?.points || 0;

                document.getElementById("user-points").textContent = availablePoints + " pts";

                const redeemInput = document.getElementById("redeem-points");
                redeemInput.max = availablePoints;

                redeemInput.addEventListener("input", function() {
                    if (parseInt(this.value) > availablePoints) {
                        this.value = availablePoints;
                    }
                });
            } catch (error) {
                console.error("Error fetching points:", error);
            }
        }

        document.addEventListener("DOMContentLoaded", fetchUserPoints);
        let pointMultipler = 1;
        let selectedTimeBtn = null;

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

            const firstDay = document.getElementById(prevDayId);
            if (firstDay) {
                firstDay.style.background = "#df0e62";
            }

            const firstTimes = document.getElementById(prevTimesId);
            if (firstTimes) {
                firstTimes.style.display = "block";
            }
        }

        function timeFunction(showId, btn) {
            if (selectedTimeBtn) {
                selectedTimeBtn.style.background = "rgb(243, 235, 235)";
                selectedTimeBtn.style.color = "black";
            }

            btn.style.background = "#df0e62";
            btn.style.color = "white";
            selectedTimeBtn = btn;

            document.getElementById("screen-next-btn").disabled = false;

            document.getElementById('show_id_input').value = showId;

            document.getElementById('summary-hall').setAttribute('data-hall', btn.dataset.hall);

            const iframe = document.getElementById('seat-sel-iframe');
            if (iframe) iframe.src = "{{ route('booking.seat') }}" + "?show_id=" + encodeURIComponent(showId);

            console.log("Selected show:", showId);
        }

        function myFunction(id) {
            const prevDay = document.getElementById(prevDayId);
            if (prevDay) {
                prevDay.style.background = "rgb(243, 235, 235)";
            }

            const newDayId = "day-" + id;
            const newDay = document.getElementById(newDayId);
            if (newDay) {
                newDay.style.background = "#df0e62";
                prevDayId = newDayId;
            }

            const prevTimes = document.getElementById(prevTimesId);
            if (prevTimes) {
                prevTimes.style.display = "none";
            }

            const newTimesId = "times-day-" + id;
            const newTimes = document.getElementById(newTimesId);
            if (newTimes) {
                newTimes.style.display = "block";
                prevTimesId = newTimesId;
            }
        }

        document.addEventListener("DOMContentLoaded", function() {
            var flkty = new Flickity('.carousel', {
                contain: true,
                pageDots: false,
                draggable: true,
                prevNextButtons: false
            });

            flkty.on('change', function(index) {
                console.log('Flickity moved to cell ' + index);

                const newDayId = "day-" + (index + 1);
                myFunction(index + 1);
            });
        });

        document.addEventListener("DOMContentLoaded", function() {
            const paymentSelect = document.getElementById('payment_method');
            const cardFields = document.getElementById('payment-card-fields');
            const ewalletFields = document.getElementById('payment-ewallet-fields');
            const onlineFields = document.getElementById('payment-online-fields');
            const proceedBtn = document.getElementById('go-to-payment-btn');
            const confirmBtn = document.getElementById('confirm-pay-btn');

            proceedBtn.disabled = true;

            function updatePaymentFields() {
                const method = paymentSelect.value;

                cardFields.style.display = method === 'card' ? 'block' : 'none';
                ewalletFields.style.display = method === 'ewallet' ? 'block' : 'none';
                onlineFields.style.display = method === 'online_banking' ? 'block' : 'none';

                if (method !== 'card') {
                    ['cname', 'ccnum', 'expmonth', 'expyear', 'cvv'].forEach(id => {
                        const el = document.getElementById(id);
                        if (el) el.value = '';
                    });
                }

                proceedBtn.disabled = !method;

                validatePaymentFields();
            }

            function validatePaymentFields() {
                const method = paymentSelect.value;

                if (method === 'card') {
                    const cname = document.getElementById('cname').value.trim();
                    const ccnum = document.getElementById('ccnum').value.trim();
                    const expmonth = document.getElementById('expmonth').value.trim();
                    const expyear = document.getElementById('expyear').value.trim();
                    const cvv = document.getElementById('cvv').value.trim();

                    confirmBtn.disabled = !(cname && ccnum && expmonth && expyear && cvv);

                } else if (method === 'ewallet' || method === 'online_banking') {
                    confirmBtn.disabled = false;

                } else if (method === 'stripe') {
                    confirmBtn.disabled = false;
                } else {
                    confirmBtn.disabled = true;
                }
            }


            paymentSelect.addEventListener('change', updatePaymentFields);

            ['cname', 'ccnum', 'expmonth', 'expyear', 'cvv'].forEach(id => {
                const el = document.getElementById(id);
                if (el) el.addEventListener('input', validatePaymentFields);
            });
        });

        let selectedSeats = [];
        let bookingTotal = 0;

        const proceedBtn = document.getElementById('proceed-payment-btn');
        proceedBtn.disabled = true;

        window.addEventListener('message', function(event) {
            if (event.data.type === 'seatSelection') {
                selectedSeats = event.data.seats;
                bookingTotal = event.data.total;

                console.log("Seats selected:", selectedSeats);
                console.log("Total price:", bookingTotal);

                // Enable Proceed button if at least 1 seat selected
                proceedBtn.disabled = selectedSeats.length === 0;
            }
        });

        let redeemedPoints = 0;
          const redeemInput = document.getElementById('redeem-points');
          const redeemValue = document.getElementById('redeem-value');
          const earnedDisplay = document.getElementById('summary-earned');

          redeemInput.addEventListener('input', updateTotals);

          function updateTotals() {
            const subtotal = bookingTotal;
            const fee = selectedSeats.length * 2.50;

            let redeemedPoints = parseInt(redeemInput.value) || 0;
            if (redeemedPoints > availablePoints) {
                redeemedPoints = availablePoints;
                redeemInput.value = availablePoints;
            }

            const redeemRM = redeemedPoints / 100;
            redeemValue.innerText = redeemRM.toFixed(2);

            const total = Math.max(0, subtotal - discountAmount + fee - redeemRM);
            const earnedPoints = Math.floor(total) * pointMultipler;

            document.getElementById('summary-subtotal').innerText = subtotal.toFixed(2);
            document.getElementById('summary-discount').innerText = "- " + discountAmount.toFixed(2);
            document.getElementById('summary-fee').innerText = fee.toFixed(2);
            document.getElementById('summary-total').innerText = "RM " + total.toFixed(2);
            earnedDisplay.innerText = earnedPoints;

            document.getElementById('total_price_input').value = total.toFixed(2);
            document.getElementById('selected_seats_input').value = selectedSeats.join(',');
        }


        // --- Discount Code Logic ---
            let discountAmount = 0;
            let appliedCode = '';

            const codeInput = document.getElementById('apply-code-input');
            const applyBtn  = document.getElementById('apply-code-btn');
            const clearBtn  = document.getElementById('clear-code-btn');
            const helpEl    = document.getElementById('apply-code-help');

            // Enable/disable Apply button
            function toggleApply() {
                applyBtn.disabled = (codeInput.value.trim().length === 0);
            }
            codeInput.addEventListener('input', toggleApply);
            codeInput.addEventListener('keydown', e => {
                if (e.key === 'Enter' && !applyBtn.disabled) applyBtn.click();
            });
            toggleApply();

            // Apply discount
            applyBtn.addEventListener('click', function() {
                const code = codeInput.value.trim();
                if (!code) return;

                fetch("{{ route('checkout.apply_code') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ code, subtotal: bookingTotal })
                })
                .then(r => r.json())
                .then(res => {
                    if (!res.ok) {
                        discountAmount = 0;
                        appliedCode = '';
                        document.getElementById('applied_code_input').value = '';
                        document.getElementById('applied_discount_input').value = '0';

                        helpEl.textContent = res.message || 'Code not valid.';
                        helpEl.classList.remove('text-success');
                        helpEl.classList.add('text-danger');
                        updateTotals();
                        return;
                    }

                    helpEl.textContent = (res.label || 'Discount applied!') +
                            (res.note ? (' • ' + res.note) : '');
                    helpEl.classList.remove('text-danger');
                    helpEl.classList.add('text-success');
                    appliedCode    = res.code || code;
                    document.getElementById('applied_code_input').value = appliedCode;
                    // Success
                    if(res.type !== 'reward_multiplier') {
                        discountAmount = Number(res.discount_amount || 0);
                        document.getElementById('applied_discount_input').value = String(discountAmount);
                    } else {
                        pointMultipler = res?.discount_amount ?? 0;
                    }
                    
                    updateTotals();
                })
                .catch(() => {
                    helpEl.textContent = 'Failed to apply code. Please try again.';
                    helpEl.classList.remove('text-success');
                    helpEl.classList.add('text-danger');
                });
            });

            // Clear discount
            clearBtn.addEventListener('click', function() {
                codeInput.value = '';
                discountAmount = 0;
                appliedCode = '';
                document.getElementById('applied_code_input').value = '';
                document.getElementById('applied_discount_input').value = '0';
                helpEl.textContent = '';
                helpEl.classList.remove('text-success','text-danger');
                toggleApply();
                updateTotals();
                codeInput.focus();
            });


        function goToSummary() {
            if (!selectedSeats || selectedSeats.length === 0) {
                alert("Please select at least one seat before proceeding.");
                return;
            }

            const subtotal = bookingTotal;
            const fee = selectedSeats.length * 2.50;
            const discount = 0;
            const total = subtotal - discount + fee;

            // Fill summary fields
            document.getElementById('summary-showtime').innerText =
                selectedTimeBtn ? selectedTimeBtn.innerText.trim() : 'N/A';

            document.getElementById('summary-hall').innerText =
                document.getElementById('summary-hall').getAttribute('data-hall') || 'N/A';

            document.getElementById('summary-seats').innerText = selectedSeats.join(', ');
            document.getElementById('summary-subtotal').innerText = subtotal.toFixed(2);
            document.getElementById('summary-discount').innerText = "- " + discount.toFixed(2);
            document.getElementById('summary-fee').innerText = fee.toFixed(2);
            document.getElementById('summary-total').innerText = "RM " + total.toFixed(2);

            document.getElementById('selected_seats_input').value = selectedSeats.join(',');
            document.getElementById('total_price_input').value = total.toFixed(2);

            updateTotals();

            // Move to summary page
            document.querySelector('fieldset:nth-of-type(3)').style.display = 'block';
            document.querySelector('fieldset:nth-of-type(3)').style.opacity = '1';
            document.querySelector('fieldset:nth-of-type(2)').style.display = 'none';
            document.querySelector('fieldset:nth-of-type(2)').style.opacity = '0';
        }


        function backToSummary() {
            document.querySelector('fieldset:nth-of-type(3)').style.display = 'block';
            document.querySelector('fieldset:nth-of-type(3)').style.opacity = '1';
            document.querySelector('fieldset:nth-of-type(4)').style.display = 'none';
            document.querySelector('fieldset:nth-of-type(4)').style.opacity = '0';
        }

        function goToPayment() {
            if (!selectedSeats || selectedSeats.length === 0) {
                alert("Please select at least one seat before proceeding.");
                return;
            }

            document.getElementById('selected_seats_input').value = selectedSeats.join(',');
            document.getElementById('total_price_input').value = bookingTotal.toFixed(2);

            document.querySelector('fieldset:nth-of-type(4)').style.display = 'block';
            document.querySelector('fieldset:nth-of-type(4)').style.opacity = '1';
            document.querySelector('fieldset:nth-of-type(3)').style.display = 'none';
            document.querySelector('fieldset:nth-of-type(3)').style.opacity = '0';
        }

        function backToSeatSelection() {
            document.querySelector('fieldset:nth-of-type(3)').style.display = 'none';
            document.querySelector('fieldset:nth-of-type(3)').style.opacity = '0';
            document.querySelector('fieldset:nth-of-type(2)').style.display = 'block';
            document.querySelector('fieldset:nth-of-type(2)').style.opacity = '1';

            document.getElementById('cname').value = '';
            document.getElementById('ccnum').value = '';
            document.getElementById('expmonth').value = '';
            document.getElementById('expyear').value = '';
            document.getElementById('cvv').value = '';
        }

        function togglePaymentFields(method) {
            document.getElementById('payment-ewallet-fields').style.display = (method === 'ewallet') ? 'block' : 'none';
            document.getElementById('payment-online-fields').style.display = (method === 'online_banking') ? 'block' :
                'none';
            document.getElementById('payment-stripe-fields').style.display = (method === 'stripe') ? 'block' : 'none';

            // Disable irrelevant inputs so they won't get posted
            document.querySelectorAll('#payment-ewallet-fields input, #payment-ewallet-fields select')
                .forEach(el => el.disabled = (method !== 'ewallet'));

            document.querySelectorAll('#payment-online-fields input, #payment-online-fields select')
                .forEach(el => el.disabled = (method !== 'online_banking'));

            document.querySelectorAll('#payment-stripe-fields input, #payment-stripe-fields select')
                .forEach(el => el.disabled = (method !== 'stripe'));
        }
    </script>
    <script>
        document.getElementById("site-header").style.display = "none";
        document.getElementById("site-footer").style.display = "none";
    </script>

    <script src="https://npmcdn.com/flickity@2/dist/flickity.pkgd.js"></script>
    <script type="text/javascript" src='https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js'>
    </script>
    <script type="text/javascript" src='https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js'></script>
    <script src="{{ asset('js/movieTemplate/ticket-booking.js') }}"></script>
    <script src="https://js.stripe.com/v3/"></script>
    <script>
        const stripe = Stripe("{{ env('STRIPE_KEY') }}");
        const elements = stripe.elements();
        const card = elements.create("card");
        card.mount("#stripe-card-element");

        card.on('change', function(event) {
            const displayError = document.getElementById('stripe-card-errors');
            displayError.textContent = event.error ? event.error.message : '';
        });

        const form = document.getElementById('form');
        form.addEventListener('submit', async function(event) {
            if (document.getElementById('payment_method').value === 'stripe') {
                event.preventDefault();

                const {
                    paymentMethod,
                    error
                } = await stripe.createPaymentMethod({
                    type: 'card',
                    card: card,
                });

                if (error) {
                    document.getElementById('stripe-card-errors').textContent = error.message;
                } else {
                    let hidden = document.createElement('input');
                    hidden.type = 'hidden';
                    hidden.name = 'stripe_payment_method';
                    hidden.value = paymentMethod.id;
                    form.appendChild(hidden);

                    form.submit();
                }
            }
        });
    </script>
@endpush
