<!DOCTYPE html>
<html>

<head>
    <title>Seat</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="{{ asset('css/movieTemplate/jquery.seat-charts.css') }}">
    <link rel="stylesheet" href="{{ asset('css/movieTemplate/seat-selection.css') }}">
</head>

<body>
    {{-- <pre>{{ json_encode($show, JSON_PRETTY_PRINT) }}</pre>
    <pre>{{ json_encode($seats, JSON_PRETTY_PRINT) }}</pre> --}}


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
        // server-side prepared arrays: map (rows) and sold seat IDs
        @php
            // build map: one 'a' per seat so plugin will create a seat node for every position
            $map = [];
            foreach ($seats as $row => $rowSeats) {
                $rowStr = '';
                foreach ($rowSeats as $seat) {
                    $rowStr .= 'a';
                }
                $map[] = $rowStr;
            }

            // $soldIds is passed from controller and should contain labels like "A01", "B05"
            // Ensure it is unique and uppercase
            $soldIds = isset($soldIds)
                ? array_values(
                    array_unique(
                        array_map(function ($s) {
                            return strtoupper(trim($s));
                        }, $soldIds),
                    ),
                )
                : [];
        @endphp

        var price = {{ $show->price }};
        var map = {!! json_encode($map) !!};
        var soldSeats = {!! json_encode($soldIds) !!};

        $(document).ready(function() {
            var $cart = $('#selected-seats'),
                $counter = $('#counter'),
                $total = $('#total');

            // track selected seats as strings like "A01"
            var selectedSeats = [];

            // initialize seatCharts
            var sc = $('#seat-map').seatCharts({
                map: map,
                naming: {
                    top: true,
                    left: true,
                    getLabel: function(character, rowValue, columnValue) {
                        // rowValue is 1..N by default -> convert to 0-based index
                        var rowIndex = (typeof rowValue === 'number') ? (rowValue - 1) : 0;
                        var rowLetter = String.fromCharCode(65 + rowIndex); // 0 -> 'A'
                        var colNum = (typeof columnValue === 'number') ? String(columnValue).padStart(2,
                            '0') : String(columnValue).padStart(2, '0');
                        return rowLetter + colNum;
                    },
                    getId: function(character, rowValue, columnValue) {
                        // same as label (keeps id and label consistent)
                        var rowIndex = (typeof rowValue === 'number') ? (rowValue - 1) : 0;
                        var rowLetter = String.fromCharCode(65 + rowIndex);
                        var colNum = (typeof columnValue === 'number') ? String(columnValue).padStart(2,
                            '0') : String(columnValue).padStart(2, '0');
                        return rowLetter + colNum;
                    }
                },
                legend: {
                    node: $('#legend'),
                    items: [
                        ['a', 'available', 'Available'],
                        ['a', 'unavailable', 'Sold'],
                        ['a', 'selected', 'Selected']
                    ]
                },
                click: function() {
                    // this.settings.id is like "A01"
                    var seatId = this.settings.id;

                    if (this.status() == 'available') {
                        // add to selected list
                        if (selectedSeats.indexOf(seatId) === -1) {
                            selectedSeats.push(seatId);
                        }
                        updateSelectionDisplay();
                        return 'selected';
                    } else if (this.status() == 'selected') {
                        // remove from selected list
                        var idx = selectedSeats.indexOf(seatId);
                        if (idx !== -1) selectedSeats.splice(idx, 1);
                        updateSelectionDisplay();
                        return 'available';
                    } else {
                        return this.style();
                    }
                }
            });

            // after creating chart, mark sold seats as unavailable by ID
            soldSeats.forEach(function(id) {
                try {
                    sc.get([id]).status('unavailable');
                } catch (e) {
                    // id might not exist if seats are irregular; ignore
                    console.warn('Could not mark sold seat', id, e);
                }
            });

            // helper: update selected seats UI, counter and total
            function updateSelectionDisplay() {
                // update counter
                $counter.text(selectedSeats.length);

                // update total: RM and 2 decimals
                var total = (selectedSeats.length * price);
                $total.text(total.toFixed(2));

                // update selected seats shown as "A01, A02"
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

            // initialize display in case something preselected
            updateSelectionDisplay();
        });

        // not used right now but kept for completeness
        function recalculateTotal(sc) {
            return sc.find('selected').length * price;
        }
    </script>
</body>

</html>
