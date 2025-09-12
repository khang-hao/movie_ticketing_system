@extends('layouts.admin')

@section('title', 'Edit Movie')

@section('content')
<div class="container py-4">
    <h4 class="fw-semibold mb-3"><i class="bi bi-pencil me-2"></i> Edit Movie</h4>

    <form action="{{ route('admin.movies.update', $movie->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Title</label>
                        <input type="text" name="title" class="form-control" value="{{ $movie->title }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Genre</label>
                        <input type="text" name="genre" class="form-control" value="{{ $movie->genre }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Rating</label>
                        <input type="text" name="rating" class="form-control" value="{{ $movie->rating }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Duration (mins)</label>
                        <input type="number" name="duration" class="form-control" value="{{ $movie->duration }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Language</label>
                        <input type="text" name="language" class="form-control" value="{{ $movie->language }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3">{{ $movie->description }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Poster</label>
                        @if($movie->poster_url)
                            <div class="mb-2">
                                <img src="{{ asset('images/posters/' . $movie->poster_url) }}" alt="Poster" width="120" class="rounded">
                            </div>
                        @endif
                        <input type="file" name="poster_url" class="form-control"  accept="image/*">
                        <small class="text-muted">Leave empty to keep current poster</small>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white text-end">
                <a href="{{ route('admin.movies') }}" class="btn btn-secondary">Cancel</a>
                <button class="btn btn-primary" type="submit">
                    <i class="bi bi-check2-circle me-1"></i> Update
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
