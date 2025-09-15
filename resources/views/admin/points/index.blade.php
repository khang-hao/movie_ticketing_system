{{-- Author: Ng Khang Hao --}}
@extends('layouts.admin')

@section('title', 'Reward Points')

@section('content')
    <div class="container py-4">
        {{-- Breadcrumbs --}}
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                <li class="breadcrumb-item active" aria-current="page">Reward Points</li>
            </ol>
        </nav>

        {{-- Page Header --}}
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-semibold mb-0"><i class="bi bi-stars me-2"></i> Reward Points Management</h4>
        </div>

        {{-- Table --}}
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h6 class="mb-0"><i class="bi bi-people me-2"></i> Members & Balances</h6>

                <form method="GET" action="{{ route('admin.points') }}" class="mb-3 d-flex gap-2">
                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Search Name or Email"
                        value="{{ request('search') }}">

                    <button class="btn btn-outline-secondary" type="submit">Filter</button>

                    {{-- Clear button resets filter --}}
                    <a href="{{ route('admin.points', ['point_id' => request('point_id')]) }}"
                        class="btn btn-outline-danger">
                        Clear
                    </a>
                </form>
            </div>

        @include('admin.points._point_table')
        </div>
    </div>

    {{-- Adjust Modal --}}
    @include('layouts.adjust-modal');

    @push('scripts')
        <script>
            // AJAX Submission
            document.addEventListener('DOMContentLoaded', function() {
                const adjustForm = document.getElementById('adjust-form');

                if (!adjustForm) return;

                adjustForm.addEventListener('submit', async function(e) {
                    e.preventDefault();

                    const formData = new FormData(adjustForm);
                    const data = {
                        user_id: formData.get('user_id'),
                        point_id: formData.get('point_id'),
                        adjustment: formData.get('adjustment'),
                        reason: formData.get('reason') || null
                    };

                    try {
                        const response = await fetch("{{ url('/api/points/adjust') }}", {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            credentials: 'same-origin',
                            body: JSON.stringify(data)
                        });

                        const result = await response.json();

                        if (response.ok) {
                            showNotification(result.message || "Points adjusted successfully.", 'success');
                            setTimeout(() => location.reload(), 500); // reload after short delay
                        } else {
                            if (result.errors) {
                                const messages = Object.values(result.errors).flat().join('\n');
                                showNotification("Validation error:\n" + messages, 'error');
                            } else {
                                showNotification(result.error || "An unexpected error occurred.", 'error');
                            }
                        }
                    } catch (err) {
                        console.error(err);
                        showNotification("Request failed. Please try again.", 'error');
                    }
                });
            });
        </script>
        <script src="{{ asset('js/adjust-modal.js') }}"></script>
        <script src=" {{ asset('js/pagination.js') }}"></script>
    @endpush
@endsection
