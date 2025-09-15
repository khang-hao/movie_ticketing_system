@extends('layouts.admin')

@section('title', 'Movies')

@section('content')
    <div class="container py-4">
        {{-- Breadcrumbs --}}
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                <li class="breadcrumb-item active" aria-current="page">Movies</li>
            </ol>
        </nav>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-semibold mb-0"><i class="bi bi-film me-2"></i> Movies Management</h4>
            <a href="{{ route('admin.movies.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i> Add Movie
            </a>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h6 class="mb-0"><i class="bi bi-search me-2"></i> Find a Movie ?</h6>

                <form method="GET" action="{{ route('admin.movies') }}" class="mb-3 d-flex gap-2">
                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Search Title"
                        value="{{ request('search') }}">

                    <button class="btn btn-outline-secondary" type="submit">Filter</button>

                    <a href="{{ route('admin.movies') }}" class="btn btn-outline-danger">Clear</a>
                </form>
            </div>
            @include('admin.movies._movie_table')
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/pagination.js') }}"></script>
@endpush
