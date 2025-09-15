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

<!-- resources/views/layouts/change-seat-modal.blade.php -->
<div class="modal fade" id="changeSeatModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Change Seats for Booking #{{ $booking->id }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-8">
                        <div id="admin-seat-map" style="min-height:360px;">
                            <div class="front text-center mb-2">SCREEN</div>
                            <!-- seat chart will be built here by seatCharts plugin -->
                        </div>
                        <div id="admin-legend" class="mt-2"></div>
                    </div>

                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <p><strong>Booking:</strong> #{{ $booking->id }}</p>
                                <p><strong>User:</strong> {{ $booking->user->name }} ({{ $booking->user->email }})</p>
                                <p><strong>Show:</strong> {{ $booking->show->movie->title }} —
                                <p><strong>Time:</strong> {{ $booking->show->show_time }}</p>

                                <hr>
                                <p><small>Old seats:</small></p>
                                <div id="admin-old-seats" class="mb-2">
                                    @foreach ($currentSeatLabels as $s)<span class="badge bg-primary me-1">{{ $s }}</span>@endforeach
                                </div>

                                <p><small>Selected seats (<span id="admin-counter">0</span>):</small></p>
                                <div id="admin-selected-seats" class="mb-2"></div>

                                <div id="admin-change-seat-warning" class="text-danger mb-2" style="display:none;">
                                </div>

                                <div class="d-flex gap-2">
                                    <button id="admin-change-seat-submit" class="btn btn-primary" disabled>Save
                                        changes</button>
                                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                </div>

                                <!-- hidden inputs -->
                                <input type="hidden" id="admin-booking-id" value="{{ $booking->id }}">
                                <input type="hidden" id="admin-old-count" value="{{ count($currentSeatLabels) }}">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- include/ensure plugin scripts loaded (if not already in layout) -->
    {{-- if you already load these globally in admin layout, you can remove below lines --}}
    <script src="{{ asset('js/movieTemplate/jquery-3.3.1.min.js') }}"></script>
    <script src="{{ asset('js/movieTemplate/jquery.seat-charts.js') }}"></script>

    <script>
        // --- server-side prepared arrays (map & sold seats) ---
        @php
            $map = [];
            foreach ($seats as $row => $rowSeats) {
                $rowStr = '';
                foreach ($rowSeats as $seat) {
                    $rowStr .= 'a';
                }
                $map[] = $rowStr;
            }

            $soldIds = isset($soldIds)
                ? array_values(
                    array_unique(
                        array_map(function ($s) {
                            return strtoupper(trim($s));
                        }, $soldIds),
                    ),
                )
                : [];
            $currentSeatLabels = isset($currentSeatLabels) ? array_values($currentSeatLabels) : [];
        @endphp

        var adminMap = {!! json_encode($map) !!};
        var adminSoldSeats = {!! json_encode($soldIds) !!};
        var adminCurrentSeats = {!! json_encode($currentSeatLabels) !!};
        var adminOriginalCount = parseInt(document.getElementById('admin-old-count').value);

        (function($) {
            let selectedSeats = [...adminCurrentSeats]; // preselect current booking seats
            let sc;

            $(document).ready(function() {
                // create seat chart
                sc = $('#admin-seat-map').seatCharts({
                    map: adminMap,
                    naming: {
                        top: true,
                        left: true,
                        getLabel: function(character, rowValue, columnValue) {
                            var rowIndex = (typeof rowValue === 'number') ? (rowValue - 1) : 0;
                            var rowLetter = String.fromCharCode(65 + rowIndex);
                            var colNum = (typeof columnValue === 'number') ? String(columnValue)
                                .padStart(2, '0') : String(columnValue).padStart(2, '0');
                            return rowLetter + colNum;
                        },
                        getId: function(character, rowValue, columnValue) {
                            var rowIndex = (typeof rowValue === 'number') ? (rowValue - 1) : 0;
                            var rowLetter = String.fromCharCode(65 + rowIndex);
                            var colNum = (typeof columnValue === 'number') ? String(columnValue)
                                .padStart(2, '0') : String(columnValue).padStart(2, '0');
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
                        var seatId = this.settings.id;
                        // allow toggle on available/selected only
                        if (this.status() === 'available') {
                            if (!selectedSeats.includes(seatId)) selectedSeats.push(seatId);
                            updateAdminUI();
                            return 'selected';
                        } else if (this.status() === 'selected') {
                            let idx = selectedSeats.indexOf(seatId);
                            if (idx !== -1) selectedSeats.splice(idx, 1);
                            updateAdminUI();
                            return 'available';
                        } else {
                            return this.style();
                        }
                    }
                });

                // mark sold seats as unavailable except those that belong to this booking
                adminSoldSeats.forEach(function(lbl) {
                    if (adminCurrentSeats.indexOf(lbl) === -1) {
                        try {
                            sc.get([lbl]).status('unavailable');
                        } catch (e) {
                            console.warn('mark sold fail', lbl);
                        }
                    }
                });

                // mark current booking seats as selected (pre-selected)
                adminCurrentSeats.forEach(function(lbl) {
                    try {
                        sc.get([lbl]).status('selected');
                    } catch (e) {
                        console.warn('mark selected fail', lbl);
                    }
                });

                updateAdminUI();

                // Submit handler
                $('#admin-change-seat-submit').on('click', async function(e) {
                    // final validation
                    if (selectedSeats.length !== adminOriginalCount) {
                        showAdminWarning('You must select the same number of seats (' +
                            adminOriginalCount + ').');
                        return;
                    }

                    const bookingId = $('#admin-booking-id').val();

                    try {
                        $(this).prop('disabled', true).text('Saving...');
                        const res = await fetch("{{ url('/api/seats/change-seat') }}", {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                booking_id: bookingId,
                                seats: selectedSeats
                            })
                        });

                        const json = await res.json();
                        if (res.ok) {
                            // success: refresh page or update UI
                            alert(json.message || 'Seats changed');
                            location.reload();
                        } else {
                            showAdminWarning(json.error || 'Failed to change seats.');
                            console.error(json);
                            $('#admin-change-seat-submit').prop('disabled', false).text(
                                'Save changes');
                        }
                    } catch (err) {
                        console.error(err);
                        showAdminWarning('Request failed. See console.');
                        $('#admin-change-seat-submit').prop('disabled', false).text('Save changes');
                    }
                });

            }); // ready

            function updateAdminUI() {
                $('#admin-counter').text(selectedSeats.length);

                // render selected seats badges
                const selWrap = $('#admin-selected-seats');
                selWrap.empty();
                selectedSeats.forEach(function(s) {
                    selWrap.append('<span class="badge bg-success me-1">' + s + '</span>');
                });

                // validate count
                if (selectedSeats.length !== adminOriginalCount) {
                    showAdminWarning('You must select the same number of seats (' + adminOriginalCount + ').');
                    $('#admin-change-seat-submit').prop('disabled', true);
                } else {
                    hideAdminWarning();
                    $('#admin-change-seat-submit').prop('disabled', false);
                }
            }

            function showAdminWarning(msg) {
                $('#admin-change-seat-warning').text(msg).show();
            }

            function hideAdminWarning() {
                $('#admin-change-seat-warning').hide().text('');
            }

        })(jQuery);
    </script>
</div>
