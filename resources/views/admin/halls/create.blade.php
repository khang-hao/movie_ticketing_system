@extends('layouts.admin')

@section('title', 'Add Hall')

@push('styles')
    <style>
        .seat {
            cursor: default;
            user-select: none;
            white-space: nowrap
        }

        .front {
            margin: 5px 4px 45px 38px;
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
        <h4 class="fw-semibold mb-3"><i class="bi bi-plus-circle me-2"></i> Add Hall</h4>

        <form action="{{ route('admin.halls.store') }}" method="POST">
            @csrf
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="row g-3">

                        <div class="col-md-3">
                            <label class="form-label">Hall ID</label>
                            <input type="text" class="form-control" value="{{ $nextId }}" readonly>
                        </div>


                        <div class="col-md-3">
                            <label class="form-label">Number of Rows <span class="text-danger">*</span></label>
                            <input type="number" id="rows" name="rows" class="form-control" min="1" max="10"
                                required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Seats per Row <span class="text-danger">*</span></label>
                            <input type="number" id="seats_per_row" name="seats_per_row" class="form-control"
                                min="1" max="16" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Total Seats</label>
                            <input type="number" id="total_seats" name="total_seats" class="form-control" readonly>
                        </div>


                    </div>

                    <!-- Preview Section -->
                    <div class="mt-5">
                        <h5>Hall Layout Preview</h5>
                        <div id="hall-preview" class="p-3 border rounded bg-light">
                            <div class="text-muted">Enter rows and seats per row to preview...</div>
                        </div>
                    </div>

                    <div class="card-footer bg-white text-end">
                        <a href="{{ route('admin.halls') }}" class="btn btn-secondary">Cancel</a>
                        <button class="btn btn-primary" type="submit" id="submitBtn" disabled>
                            <i class="bi bi-check2-circle me-1"></i> Create
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>


@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const rowsInput = document.getElementById('rows');
            const seatsInput = document.getElementById('seats_per_row');
            const totalInput = document.getElementById('total_seats');
            const preview = document.getElementById('hall-preview');
            const submitBtn = document.getElementById('submitBtn');

            function validateForm(rows, seats) {
                if (rows > 0 && seats > 0) {
                    submitBtn.disabled = false;
                } else {
                    submitBtn.disabled = true;
                }
            }

            function updatePreview() {
                let rows = parseInt(rowsInput.value) || 0;
                let seats = parseInt(seatsInput.value) || 0;

                totalInput.value = rows * seats;

                validateForm(rows, seats);

                if (rows === 0 || seats === 0) {
                    preview.innerHTML = '<div class="text-muted">Enter rows and seats per row to preview...</div>';
                    return;
                }

                let html = '<div class="front text-center mb-3 fw-bold">SCREEN</div>';
                html += '<div class="d-flex flex-column gap-2">';

                for (let r = 0; r < rows; r++) {
                    let rowLetter = String.fromCharCode(65 + r);
                    html += '<div class="d-flex justify-content-center gap-1">';

                    for (let s = 1; s <= seats; s++) {
                        let seatLabel = rowLetter + s.toString().padStart(2, '0');
                        html += `<div class="seat bg-secondary text-white rounded p-2 small" 
                        style="width:40px; height:40px; text-align:center;">${seatLabel}</div>`;
                    }

                    html += '</div>';
                }

                html += '</div>';
                preview.innerHTML = html;
            }

            rowsInput.addEventListener('input', updatePreview);
            seatsInput.addEventListener('input', updatePreview);
        });
    </script>
@endpush
