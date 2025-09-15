@extends('layouts.admin')

@section('title', 'Halls')

@section('content')
    <div class="container py-4">
        {{-- Breadcrumbs --}}
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                <li class="breadcrumb-item active" aria-current="page">Halls</li>
            </ol>
        </nav>

        {{-- Page Header --}}
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-semibold mb-0"><i class="bi bi-door-open me-2"></i> Halls Management</h4>
            <a href="{{ route('admin.halls.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i> Add Hall
            </a>
        </div>

        {{-- Table --}}
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h6 class="mb-0"><i class="bi bi-door-closed me-2"></i> Halls List</h6>

            </div>

            {{-- Halls Table --}}
            @include('admin.halls._hall_table')
        </div>
    </div>
@endsection
