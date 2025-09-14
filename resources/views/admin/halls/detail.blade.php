@extends('layouts.admin')

@section('title', 'Hall Details')

@push('styles')
    <style>
        .seat {
            cursor: default;
            user-select: none;
            white-space: nowrap;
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
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.halls') }}">Halls</a></li>
                <li class="breadcrumb-item active" aria-current="page">Hall #{{ $hall->id }}</li>
            </ol>
        </nav>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h4 class="fw-semibold mb-1"><i class="bi bi-clock-history me-2"></i> Hall Details</h4>
                <div class="text-muted">
                    <span class="me-3">Rows: {{ $hall->rows_count }}</span>
                    <span class="me-3">Seats Per Row: {{ $hall->seats_per_row }} </span>
                    <span class="me-3">Total Seats: {{ $hall->total_seats }} </span>
                    <span class="me-3">Created: {{ $hall->created_at->format('d M Y, H:i:s') }} </span>
                    <span class="me-3">Disabled: @if (!$hall->trashed())
                            - @else{{ $hall->deleted_at->format('d M Y, H:i:s') }}
                        @endif
                    </span>
                </div>
            </div>
            <div>
                <a href="{{ route('admin.halls') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Back to Halls
                </a>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-sm-12 col-lg-10">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="mb-3">Seats Layout</h5>
                        <div id="hall-layout" class="p-3 border rounded bg-light">
                            {{-- Render layout --}}
                            <div class="front text-center mb-3 fw-bold">SCREEN</div>
                            <div class="d-flex flex-column gap-2">
                                @for ($r = 0; $r < $hall->rows_count; $r++)
                                    @php
                                        $rowLetter = chr(65 + $r); // A, B, C...
                                    @endphp
                                    <div class="d-flex justify-content-center gap-1">
                                        @for ($s = 1; $s <= $hall->seats_per_row; $s++)
                                            @php
                                                $seatLabel = $rowLetter . str_pad($s, 2, '0', STR_PAD_LEFT);
                                            @endphp
                                            <div class="seat bg-secondary text-white rounded p-2 small"
                                                style="width:40px; height:40px; text-align:center;">
                                                {{ $seatLabel }}
                                            </div>
                                        @endfor
                                    </div>
                                @endfor
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
