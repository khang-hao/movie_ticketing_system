@extends('layouts.admin')

@section('title', 'Edit Show')

@section('content')
    <div class="container py-4">
        <h4 class="fw-semibold mb-3"><i class="bi bi-pencil me-2"></i> Edit Show</h4>
        <form action="{{ route('admin.shows.update', $show->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="row g-3">

                        {{-- movie_id --}}
                        <div class="col-md-6">
                            <label class="form-label">Movie <span class="text-danger">*</span></label>
                            <select class="form-select" name="movie_id" required>
                                <option selected disabled>Choose movie…</option>
                                @foreach ($movies as $m)
                                    <option value="{{ $m->id }}" {{ $show->movie->id == $m->id ? 'selected' : '' }}>
                                        {{ $m->title }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- hall_id --}}
                        <div class="col-md-6">
                            <label class="form-label">Hall <span class="text-danger">*</span></label>
                            <select class="form-select" name="hall_id" required>
                                @foreach ($halls as $h)
                                    <option value="{{ $h->id }}" {{ $show->hall_id == $h->id ? 'selected' : '' }}
                                        @if ($h->trashed()) disabled @endif>
                                        Hall {{ $h->id }}
                                        @if ($h->trashed())
                                            (Unavailable)
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- show_time (datetime) --}}
                        <div class="col-md-6">
                            <label class="form-label">Show Time <span class="text-danger">*</span></label>
                            <input type="datetime-local" class="form-control" name="show_time" required
                                value="{{ old('show_time', \Carbon\Carbon::parse($show->show_time)->format('Y-m-d\TH:i')) }}">
                        </div>

                        {{-- price (double) --}}
                        <div class="col-md-6">
                            <label class="form-label">Price (RM) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">RM</span>
                                <input type="number" class="form-control" name="price" step="0.01" min="0"
                                    value="{{ old('price', number_format($show->price, 2, '.', '')) }}" required>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white text-end">
                    <a href="{{ route('admin.shows') }}" class="btn btn-secondary">Cancel</a>
                    <button class="btn btn-primary" type="submit">
                        <i class="bi bi-check2-circle me-1"></i> Update
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection
