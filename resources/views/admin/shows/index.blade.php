@extends('layouts.admin')

@section('title', 'Show Management')

@section('content')
    <div class="container py-4">

        {{-- Header + Actions --}}
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-semibold"><i class="bi bi-easel2 me-2"></i> Show Management</h4>
            <a href="{{ route('admin.shows.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i> Add Show
            </a>
        </div>

        {{-- Filters (static) --}}
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body">
                <form class="row g-2 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label small">Movie</label>
                        <select class="form-select">
                            <option value="">All movies</option>
                            <option>The Great Adventure</option>
                            <option>Romance in KL</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Date From</label>
                        <input type="date" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Date To</label>
                        <input type="date" class="form-control">
                    </div>
                    <div class="col-md-2 d-grid">
                        <button class="btn btn-outline-secondary">Filter</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Shows Table (static rows) --}}
        <div class="card border-0 shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Movie</th>
                            <th>Hall</th>
                            <th>Date</th>
                            <th>Start–End</th>
                            <th>Language</th>
                            <th>Price</th>
                            <th>Seats (sold/total)</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($shows as $show)
                            <td>{{ $show->id }}</td>
                            <td><a class="text-decoration-none" href="#">{{ $show->movie->title }}</a></td>
                            <td>Hall {{ $show->hall_id }}</td>
                            <td>{{ $show->show_time->format('d M Y') }}</td>
                            <td>{{ $show->show_time->format('H:i') }}–{{ $show->show_end->format('H:i') }}</td>
                            <td>{{ $show->movie->language }}</td>
                            <td>RM {{ $show->price }}</td>
                            <td>120 / 180</td>
                            <td><span class="badge text-bg-success">Scheduled</span></td>
                            <td class="text-end">
                                <a href="{{ route('admin.shows.edit', 101) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="text-muted text-center">No shows found.</td>
                            </tr>
                        @endforelse

                        <tr>
                            <td>101</td>
                            <td><a class="text-decoration-none" href="#">The Great Adventure</a></td>
                            <td>Hall 1</td>
                            <td>2025-09-18</td>
                            <td>19:30–21:30</td>
                            <td>EN / MY subs</td>
                            <td>RM 24.00</td>
                            <td>120 / 180</td>
                            <td><span class="badge text-bg-success">Scheduled</span></td>
                            <td class="text-end">
                                <a href="{{ route('admin.shows.edit', 101) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            {{-- Pagination (static) --}}
            <div class="card-footer bg-white d-flex justify-content-between align-items-center">
                <span class="small text-muted">Page 1 of 3</span>
                <div class="btn-group">
                    <a href="#" class="btn btn-sm btn-outline-secondary"><i class="bi bi-chevron-double-left"></i></a>
                    <a href="#" class="btn btn-sm btn-outline-secondary"><i class="bi bi-chevron-left"></i></a>
                    <a href="#" class="btn btn-sm btn-outline-secondary"><i class="bi bi-chevron-right"></i></a>
                    <a href="#" class="btn btn-sm btn-outline-secondary"><i
                            class="bi bi-chevron-double-right"></i></a>
                </div>
            </div>
        </div>
    </div>
@endsection
