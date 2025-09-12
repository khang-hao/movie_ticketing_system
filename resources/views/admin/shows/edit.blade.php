@extends('layouts.admin')

@section('title', 'Edit Show')

@section('content')
<div class="container py-4">
  <h4 class="fw-semibold mb-3"><i class="bi bi-pencil me-2"></i> Edit Show</h4>

  {{-- When wired, use: action="{{ route('admin.shows.update', $show->id) }}" method="POST" with @method('PUT') --}}
  <form>
    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <div class="row g-3">

          {{-- movie_id --}}
          <div class="col-md-6">
            <label class="form-label">Movie <span class="text-danger">*</span></label>
            <select class="form-select" name="movie_id" required>
              <option value="1" selected>The Great Adventure</option>
              <option value="2">Romance in KL</option>
            </select>
          </div>

          {{-- hall_id --}}
          <div class="col-md-6">
            <label class="form-label">Hall <span class="text-danger">*</span></label>
            <select class="form-select" name="hall_id" required>
              <option value="1">Hall 1</option>
              <option value="2" selected>Hall 2</option>
              <option value="3">Hall 3</option>
            </select>
          </div>

          {{-- show_time (datetime) --}}
          <div class="col-md-6">
            <label class="form-label">Show Time <span class="text-danger">*</span></label>
            {{-- When dynamic, format as Y-m-d\TH:i, e.g. value="{{ \Carbon\Carbon::parse($show->show_time)->format('Y-m-d\TH:i') }}" --}}
            <input type="datetime-local" class="form-control" name="show_time" required value="2025-09-18T20:15">
          </div>

          {{-- price (double) --}}
          <div class="col-md-6">
            <label class="form-label">Price (RM) <span class="text-danger">*</span></label>
            <div class="input-group">
              <span class="input-group-text">RM</span>
              <input type="number" class="form-control" name="price" step="0.01" min="0" value="18.00" required>
            </div>
          </div>

        </div>
      </div>
      <div class="card-footer bg-white text-end">
        <a href="{{ route('admin.shows') }}" class="btn btn-secondary">Cancel</a>
        <button class="btn btn-primary" type="button">
          <i class="bi bi-check2-circle me-1"></i> Update
        </button>
      </div>
    </div>
  </form>
</div>
@endsection
