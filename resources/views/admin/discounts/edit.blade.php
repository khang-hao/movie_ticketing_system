@extends('layouts.admin')
@section('title','Edit Discount')
@section('content')
<div class="container py-4">
  <nav aria-label="breadcrumb">
    <ol class="breadcrumb small">
      <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
      <li class="breadcrumb-item"><a href="{{ route('admin.discounts') }}">Discounts</a></li>
      <li class="breadcrumb-item active">Edit</li>
    </ol>
  </nav>

  <div class="card border-0 shadow-sm">
    <div class="card-body">
      <form id="discount-form" method="post" action="{{ route('admin.discounts.update',$item) }}">
        @csrf @method('PUT')
        @include('admin.discounts._form', ['item'=>$item])
        <div class="mt-3"><button class="btn btn-primary">Update</button></div>
      </form>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const form        = document.getElementById('discount-form');
  const input       = document.getElementById('usage_limit');
  const usedCountEl = document.getElementById('used-count');
  const errorEl     = document.getElementById('usage-limit-error');

  if (!form || !input || !usedCountEl) return;

  const usedCount = parseInt(usedCountEl.textContent, 10) || 0;

  // Clear validity on input
  input.addEventListener('input', () => {
    input.setCustomValidity('');
    if (errorEl) errorEl.classList.add('d-none');
    input.classList.remove('is-invalid');
  });

  form.addEventListener('submit', function (e) {
    const raw = input.value.trim();
    if (raw === '') return; // unlimited is allowed

    const val = parseInt(raw, 10);
    if (!Number.isNaN(val) && val < usedCount) {
      e.preventDefault();
      // Show message & block submit
      input.setCustomValidity('Usage limit must be >= current usage (' + usedCount + ').');
      if (errorEl) {
        errorEl.textContent = 'Usage limit must be at least the current usage (' + usedCount + ').';
        errorEl.classList.remove('d-none');
      }
      input.classList.add('is-invalid');
      input.reportValidity();
      input.focus();
    }
  });
});
</script>
@endpush
