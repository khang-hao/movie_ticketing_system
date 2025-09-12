@extends('layouts.admin')

@section('title', 'Movie Details')

@section('content')
<div class="container py-4">
    <a href="{{ route('admin.movies') }}" class="btn btn-sm btn-outline-secondary mb-3">
        <i class="bi bi-arrow-left"></i> Back to List
    </a>

    <div class="card border-0 shadow-sm">
        <div class="row g-0">
            <div class="col-md-4">
                <img src="{{ asset('images/posters/' . $movie->poster_url) }}" 
                     alt="Poster" class="img-fluid rounded-start">
            </div>
            <div class="col-md-8">
                <div class="card-body">
                    <h3 class="card-title">{{$movie->title}}</h3>
                    <p><strong>Genre:</strong> {{$movie->genre}}</p>
                    <p><strong>Rating:</strong> {{$movie->rating}}</p>
                    <p><strong>Duration:</strong> {{$movie->duration}} min</p>
                    <p><strong>Language:</strong> {{$movie->language}}</p>
                    <p><strong>Description:</strong><br>
                        {{$movie->description}}
                    </p>
                    <p class="text-muted small">Created: {{$movie->created_at->format('d M Y, H:i')}} | Updated: {{$movie->updated_at->format('d M Y, H:i')}}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
