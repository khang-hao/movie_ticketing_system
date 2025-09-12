@extends('layouts.admin')

@section('title', 'Add Show')

@section('content')
<div class="container py-4">
  <h4 class="fw-semibold mb-3"><i class="bi bi-plus-circle me-2"></i> Add Show</h4>

  <form action="{{ route('admin.shows.store') }}" method="POST">
    @csrf
    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <div class="row g-3">

          {{-- movie_id --}}
          <div class="col-md-6">
            <label class="form-label">Movie <span class="text-danger">*</span></label>
            <select class="form-select" name="movie_id" required>
              <option selected disabled>Choose movie…</option>
              @foreach ($movies as $m)
                <option value="{{ $m->id }}">{{ $m->title }}</option>
              @endforeach
            </select>
          </div>

          {{-- hall_id --}}
          <div class="col-md-6">
            <label class="form-label">Hall <span class="text-danger">*</span></label>
            <select class="form-select" name="hall_id" required>
              @foreach ($halls as $h)
                <option value="{{ $h->id }}">Hall {{ $h->id }}</option>
              @endforeach
            </select>
          </div>

          {{-- show_time (datetime) --}}
          <div class="col-md-6">
            <label class="form-label">Show Time <span class="text-danger">*</span></label>
            <input type="datetime-local" class="form-control" name="show_time" required
                   placeholder="YYYY-MM-DD HH:MM">
          </div>

          {{-- price (double) --}}
          <div class="col-md-6">
            <label class="form-label">Price (RM) <span class="text-danger">*</span></label>
            <div class="input-group">
              <span class="input-group-text">RM</span>
              <input type="number" class="form-control" name="price" step="0.01" min="0" placeholder="18.00" required>
            </div>
          </div>

        </div>
      </div>
      <div class="card-footer bg-white text-end">
        <a href="{{ route('admin.shows') }}" class="btn btn-secondary">Cancel</a>
        <button class="btn btn-primary" type="submit">
          <i class="bi bi-check2-circle me-1"></i> Save
        </button>
      </div>
    </div>
  </form>
</div>
@endsection

@push('scripts')
  @if ($errors->has('overlap'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            let box = document.getElementById('notification-box');
            box.textContent = @json($errors->first('overlap'));
            box.style.backgroundColor = '#e53e3e'; // red
            box.style.display = 'block';

            // Auto-hide after 3s
            setTimeout(() => {
                box.style.display = 'none';
            }, 3000);
        });
    </script>
@endif
@endpush