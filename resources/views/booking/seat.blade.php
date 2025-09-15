<!DOCTYPE html>
<html>

<head>
    <title>Seat</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="{{ asset('css/movieTemplate/jquery.seat-charts.css') }}">
    <link rel="stylesheet" href="{{ asset('css/movieTemplate/seat-selection.css') }}">
</head>

<body>

    <div class="content">
        <h2>Seat Booking - {{ \Carbon\Carbon::parse($show->show_time)->format('Y-m-d g:i A') }}</h2>
        <div class="main" style="width: 100% !important">
            <div class="demo">
                <div id="seat-map">
                    <div class="front">SCREEN</div>
                </div>
                <div class="booking-details">
                    <ul class="book-left">
                        <li>Cinema</li>
                        <li>Movie</li>
                        <li>Date</li>
                        <li>Time</li>
                        <li>Tickets</li>
                        <li>Total</li>
                        <li>Selected Seats</li>
                    </ul>

                    <ul class="book-right">
                        <li>: {{ 'Hall ' . $show->hall->id ?? 'Hall Name' }}</li>
                        <li>: {{ $show->movie->title ?? 'Movie' }}</li>
                        <li>: {{ \Carbon\Carbon::parse($show->show_time)->format('Y-m-d') }}</li>
                        <li>: {{ \Carbon\Carbon::parse($show->show_time)->format('g:i A') }}</li>
                        <li>: <span id="counter">0</span></li>
                        <li>: <b>RM <span id="total">0.00</span></b></li>
                        <li>: <span id="selected-seats"></span></li>
                    </ul>
                    <div class="clear"></div>
                    <div id="legend"></div>
                    <div class=seatCharts-legend>
                        <ul class="seatCharts-legendList" style="border-left: 1px solid #000; padding-left: 10px;">
                            <li class="seatCharts-legendItem">
                                <div class="seatCharts-seat seatCharts-cell available regular-seat">A01</div>
                                <span class="seatCharts-legendDescription">Regular Seat</span>
                            </li>
                            <li class="seatCharts-legendItem">
                                <div class="seatCharts-seat seatCharts-cell available vip-seat">A01</div>
                                <span class="seatCharts-legendDescription">VIP Seat</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/movieTemplate/jquery-3.3.1.min.js') }}"></script>
    <script src="{{ asset('js/movieTemplate/jquery.seat-charts.js') }}"></script>
    <script src="{{ asset('js/movieTemplate/theme-change-seat-sel.js') }}"></script>
    <script src="{{ asset('js/movieTemplate/jquery.nicescroll.js') }}"></script>
    <script src="{{ asset('js/movieTemplate/scripts.js') }}"></script>

    <script>
        @php
            $map = [];
            foreach ($seats as $row => $rowSeats) {
                $rowStr = '';

                $maxSeatNum = $rowSeats->max('seat_number');

                for ($i = 1; $i <= $maxSeatNum; $i++) {
                    $seat = $rowSeats->firstWhere('seat_number', $i);

                    if ($seat) {
                        $rowStr .= $seat->seat_type === 'vip' ? 'v' : 'a';
                    } else {
                        $rowStr .= '_';
                    }
                }

                $map[] = $rowStr;
            }
        @endphp

        var regularPrice = {{ $show->price }};
        var vipPrice = {{ $show->vip_price ?? $show->price + 50 }}; // fallback VIP price
        var map = {!! json_encode($map) !!};
        var soldSeats = {!! json_encode($soldIds) !!};

        $(document).ready(function() {
            var $cart = $('#selected-seats'),
                $counter = $('#counter'),
                $total = $('#total');

            var selectedSeats = [];

            var sc = $('#seat-map').seatCharts({
                map: map,
                seats: {
                    a: {
                        classes: 'regular-seat',
                        category: 'Regular'
                    },
                    v: {
                        classes: 'vip-seat',
                        category: 'VIP'
                    }
                },
                naming: {
                    top: true,
                    left: true,
                    getLabel: function(character, rowValue, columnValue) {
                        var rowIndex = (typeof rowValue === 'number') ? (rowValue - 1) : 0;
                        var rowLetter = String.fromCharCode(65 + rowIndex);
                        var colNum = (typeof columnValue === 'number') ?
                            String(columnValue).padStart(2, '0') :
                            String(columnValue).padStart(2, '0');
                        return rowLetter + colNum;
                    },
                    getId: function(character, rowValue, columnValue) {
                        var rowIndex = (typeof rowValue === 'number') ? (rowValue - 1) : 0;
                        var rowLetter = String.fromCharCode(65 + rowIndex);
                        var colNum = (typeof columnValue === 'number') ?
                            String(columnValue).padStart(2, '0') :
                            String(columnValue).padStart(2, '0');
                        return rowLetter + colNum;
                    }
                },
                legend: {
                    node: $('#legend'),
                    items: [
                        ['a', 'available', 'Available'],
                        ['a', 'unavailable', 'Sold'],
                        ['a', 'selected', 'Selected'],
                    ]
                },
                click: function() {
                    var seatId = this.settings.id;

                    if (this.status() == 'available') {
                        if (!selectedSeats.includes(seatId)) {
                            selectedSeats.push(seatId);
                        }
                        updateSelectionDisplay();
                        return 'selected';
                    } else if (this.status() == 'selected') {
                        selectedSeats = selectedSeats.filter(s => s !== seatId);
                        updateSelectionDisplay();
                        return 'available';
                    } else {
                        return this.style();
                    }
                }
            });

            // mark sold seats
            soldSeats.forEach(function(id) {
                try {
                    sc.get([id]).status('unavailable');
                } catch (e) {
                    console.warn('Could not mark sold seat', id, e);
                }
            });

            function updateSelectionDisplay() {
                $counter.text(selectedSeats.length);

                var total = 0;
                selectedSeats.forEach(function(seatId) {
                    var seatObj = sc.get(seatId);
                    if (seatObj.settings.character === 'v') {
                        total += vipPrice;
                    } else {
                        total += regularPrice;
                    }
                });

                $total.text(total.toFixed(2));

                $cart.empty();
                if (selectedSeats.length > 0) {
                    $('#selected-seats').text(selectedSeats.join(', '));
                } else {
                    $('#selected-seats').text('');
                }

                window.parent.postMessage({
                    type: 'seatSelection',
                    seats: selectedSeats,
                    total: total
                }, '*');
            }

            updateSelectionDisplay();
        });

        function recalculateTotal(sc) {
            var total = 0;
            sc.find('selected').each(function() {
                if (this.settings.character === 'v') {
                    total += vipPrice;
                } else {
                    total += regularPrice;
                }
            });
            return total;
        }
    </script>

</body>

</html>
