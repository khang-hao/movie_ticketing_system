@extends('layouts.admin')

@section('title', 'Movie Details')

@section('content')

    <div class="container py-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.movies') }}">Movies</a></li>
                <li class="breadcrumb-item active" aria-current="page">Movie #{{ $movie->id }}</li>
            </ol>
        </nav>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h4 class="fw-semibold mb-1"><i class="bi bi-film me-2"></i> Movie Details</h4>
            </div>
            <div>
                <a href="{{ route('admin.movies') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Back to List
                </a>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="row g-0">
                <div class="col-md-4">
                    <img src="{{ asset('images/posters/' . $movie->poster_url) }}" alt="Poster"
                        class="img-fluid rounded-start">
                </div>
                <div class="col-md-8">
                    <div class="card-body">
                        <h3 class="card-title">{{ $movie->title }}</h3>
                        <p><strong>Genre:</strong> {{ $movie->genre }}</p>
                        <p><strong>Rating:</strong> {{ $movie->rating }}</p>
                        <p><strong>Duration:</strong> {{ $movie->duration }} min</p>
                        <p><strong>Language:</strong> {{ $movie->language }}</p>
                        <p><strong>Description:</strong><br>
                            {{ $movie->description }}
                        </p>
                        <p class="text-muted small">Created: {{ $movie->created_at->format('d M Y, H:i') }} | Updated:
                            {{ $movie->updated_at->format('d M Y, H:i') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
