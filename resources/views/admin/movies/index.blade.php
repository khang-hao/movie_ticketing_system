@extends('layouts.admin')

@section('title', 'Movies')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-semibold"><i class="bi bi-film me-2"></i> Movies</h4>
        <a href="{{ route('admin.movies.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i> Add Movie
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        @include('admin.movies._movie_table')
    </div>
</div>
@endsection

@push('scripts')
    <script src="{{ asset('js/pagination.js') }}"><script>
@endpush