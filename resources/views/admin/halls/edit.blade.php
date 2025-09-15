@extends('layouts.admin')

@section('title', 'Edit Hall')

@push('styles')
    <style>
        .seat {
            cursor: pointer;
            user-select: none;
            text-align: center;
            line-height: 40px;
            border-radius: 5px;
            font-size: 12px;
            color: #fff;
        }

        .seat.regular {
            background-color: #6c757d;
            /* gray */
        }

        .seat.vip {
            background-color: #ffc107;
            /* yellow */
            color: #000;
        }

        .front {
            margin: 10px 0 30px;
            background-color: #df0e62;
            color: #fff;
            text-align: center;
            padding: 9px 0;
            border-radius: 3px;
        }
    </style>
@endpush

@section('content')
    <div class="container py-4">
        <h4 class="fw-semibold mb-3"><i class="bi bi-pencil-square me-2"></i> Edit Hall #{{ $hall->id }}</h4>

        <form action="{{ route('admin.halls.update', $hall->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5>Hall Layout</h5>
                    <div class="front">SCREEN</div>

                    <div class="d-flex flex-column gap-2">
                        @foreach ($hall->seats->groupBy('seat_row') as $row => $seats)
                            <div class="d-flex justify-content-center gap-1">
                                @foreach ($seats as $seat)
                                    <div class="seat {{ $seat->seat_type }}" data-id="{{ $seat->id }}"
                                        data-type="{{ $seat->seat_type }}" style="width:40px; height:40px;">
                                        {{ $seat->seat_row }}{{ str_pad($seat->seat_number, 2, '0', STR_PAD_LEFT) }}
                                    </div>
                                    <input type="hidden" name="seats[{{ $seat->id }}]" value="{{ $seat->seat_type }}">
                                @endforeach
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-4">
                        <h6>Legend:</h6>
                        <div class="d-flex align-items-center gap-4">
                            <div class="d-flex align-items-center gap-2">
                                <div class="seat regular" style="width:30px; height:30px;"></div>
                                <span>Regular Seat</span>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <div class="seat vip" style="width:30px; height:30px;"></div>
                                <span>VIP Seat</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-3">
                        <button type="button" id="toggleVipBtn" class="btn btn-warning btn-sm">
                            Toggle VIP/Regular
                        </button>
                    </div>
                </div>

                <div class="card-footer bg-white text-end">
                    <a href="{{ route('admin.halls') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check2-circle me-1"></i> Save Changes
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let selectedSeats = new Set();

            document.querySelectorAll('.seat').forEach(seat => {
                seat.addEventListener('click', function() {
                    let seatId = this.dataset.id;

                    if (selectedSeats.has(seatId)) {
                        // unselect if clicked again
                        selectedSeats.delete(seatId);
                        this.style.outline = "none";
                    } else {
                        // add to selection
                        selectedSeats.add(seatId);
                        this.style.outline = "3px solid blue";
                    }
                });
            });

            document.getElementById('toggleVipBtn').addEventListener('click', function() {
                if (selectedSeats.size === 0) {
                    alert('Select at least one seat first!');
                    return;
                }

                selectedSeats.forEach(seatId => {
                    let seatElem = document.querySelector(`.seat[data-id="${seatId}"]`);
                    let input = document.querySelector(`input[name="seats[${seatId}]"]`);
                    let currentType = input.value;

                    if (currentType === 'regular') {
                        input.value = 'vip';
                        seatElem.dataset.type = 'vip';
                        seatElem.classList.remove('regular');
                        seatElem.classList.add('vip');
                    } else {
                        input.value = 'regular';
                        seatElem.dataset.type = 'regular';
                        seatElem.classList.remove('vip');
                        seatElem.classList.add('regular');
                    }

                    // clear highlight after toggling
                    seatElem.style.outline = "none";
                });

                // reset selection
                selectedSeats.clear();
            });
        });
    </script>
@endpush
