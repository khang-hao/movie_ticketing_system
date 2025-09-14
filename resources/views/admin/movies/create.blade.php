@extends('layouts.admin')

@section('title', 'Add Movie')

@section('content')
<div class="container py-4">
    <h4 class="fw-semibold mb-3"><i class="bi bi-plus-circle me-2"></i> Add Movie</h4>

    <form action="{{ route('admin.movies.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Title</label>
                        <input type="text" name="title" class="form-control" placeholder="Movie Title" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Genre</label>
                        <input type="text" name="genre" class="form-control" placeholder="Action / Romance" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Rating</label>
                        <input type="text" name="rating" class="form-control" placeholder="PG-13 / R">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Duration (mins)</label>
                        <input type="number" name="duration" class="form-control" placeholder="120">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Language</label>
                        <input type="text" name="language" class="form-control" placeholder="English / Malay / Chinese">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Movie description..."></textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Poster</label>
                        <input type="file" name="poster_url" class="form-control"  accept="image/*" required>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white text-end">
                <a href="{{ route('admin.movies') }}" class="btn btn-secondary">Cancel</a>
                <button class="btn btn-primary" type="submit">
                    <i class="bi bi-check2-circle me-1"></i> Save
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
