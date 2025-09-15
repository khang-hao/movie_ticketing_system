{{-- Author: Ng Khang Hao --}}
@extends('layout')

@section('title', 'My Points History')

@section('content')
<div class="container py-4">
    <h3 class="fw-bold mb-3"><i class="fa fa-star text-warning"></i> My Points</h3>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <h5 class="mb-3">
                Current Balance: 
                <span class="badge bg-primary" style="color:white">{{ $point->points }} pts</span>
            </h5>

            @include('points._transaction_table')
        </div>
    </div>
</div>
@endsection
