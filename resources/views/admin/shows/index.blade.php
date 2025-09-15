@extends('layouts.admin')

@section('title', 'Show Management')

@section('content')
    <div class="container py-4">
        {{-- Breadcrumbs --}}
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                <li class="breadcrumb-item active" aria-current="page">Shows</li>
            </ol>
        </nav>

        {{-- Header + Actions --}}
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-semibold"><i class="bi bi-easel2 me-2"></i> Show Management</h4>
            <a href="{{ route('admin.shows.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i> Add Show
            </a>
        </div>

        {{-- Filters --}}
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body">
                <form method="GET" action="{{ route('admin.shows') }}" class="row g-2 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label small">Movie</label>
                        <select name="movie_id" class="form-select">
                            <option value="">All movies</option>
                            @foreach ($movies as $movie)
                                <option value="{{ $movie->id }}" @selected(request('movie_id') == $movie->id)>
                                    {{ $movie->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label small">Date From</label>
                        <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Date To</label>
                        <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                    </div>

                    <div class="col-auto ms-auto d-flex align-items-end gap-2">
                        <button class="btn btn-outline-secondary" type="submit">Filter</button>
                        <a href="{{ route('admin.shows') }}" class="btn btn-outline-danger">Clear</a>
                    </div>

                </form>
            </div>
        </div>


        {{-- Shows Table (static rows) --}}
        <div class="card border-0 shadow-sm">
            @include('admin.shows._show_table')

            <!-- Delete Confirmation Modal -->
            <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header bg-danger text-white">
                            <h5 class="modal-title" id="confirmDeleteLabel"><i class="bi bi-exclamation-triangle me-2"></i>
                                Confirm Delete</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            Are you sure you want to delete this show? This action cannot be undone.
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="button" id="confirmDeleteBtn" class="btn btn-danger">Delete</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        let deleteId = null;

        // When delete button is clicked, store the show ID
        const confirmModal = document.getElementById('confirmDeleteModal');
        confirmModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            deleteId = button.getAttribute('data-id');
        });

        // When confirm is clicked, submit the form
        document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
            if (deleteId) {
                document.getElementById('delete-form-' + deleteId).submit();
            }
        });
    </script>
@endpush
