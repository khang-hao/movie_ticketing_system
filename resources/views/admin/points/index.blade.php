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
            {{-- <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#adjustModal">
                <i class="bi bi-plus-slash-minus me-1"></i> Adjust Points
            </button> --}}
        </div>

        {{-- Table --}}
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h6 class="mb-0"><i class="bi bi-people me-2"></i> Members & Balances</h6>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Member</th>
                            <th>Email</th>
                            <th class="text-center">Points Balance</th>
                            <th>Last Activity</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($points as $point)
                            <tr class="table-row-link"
                                data-href="{{ route('admin.points.transactions', ['point_id' => $point->id]) }}"
                                style="cursor:pointer;">
                                <td><span class="badge text-bg-secondary">{{ $point->user->id ?? '' }}</span></td>
                                <td> <a href="{{ route('admin.points.transactions', ['point_id' => $point->id]) }}"
                                        class="text-decoration-none fw-semibold">
                                        {{ $point->user->name ?? '' }}
                                    </a></td>
                                <td>{{ $point->user->email ?? '' }}</td>
                                <td class="text-center"><span class="badge text-bg-primary">{{ $point->points }}</span></td>
                                <td><small class="text-muted">{{ $point->updated_at->format('d M Y, H:i') }}</small></td>
                                <td class="text-end">
                                    <div class="btn-group">
                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                            data-bs-target="#adjustModal" data-user-id="{{ $point->user->id ?? '' }}"
                                            data-user-name="{{ $point->user->name ?? '' }}"
                                            data-user-balance="{{ $point->points }}">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                        <a href="{{ route('admin.points.transactions', ['point_id' => $point->id]) }}"
                                            class="btn btn-sm btn-outline-secondary">
                                            <i class="bi bi-clock-history"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">No records found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="card-footer bg-white d-flex justify-content-between align-items-center">
                {{-- Current Page --}}
                <div>
                    <span class="small text-muted">Page {{ $points->currentPage() }} of {{ $points->lastPage() }}</span>
                </div>

                {{-- Pagination Controls --}}
                <div class="btn-group">
                    {{-- Jump to First --}}
                    <a href="{{ route('admin.points', ['page' => 1]) }}"
                        class="btn btn-sm btn-outline-secondary {{ $points->onFirstPage() ? 'disabled' : '' }}">
                        <i class="bi bi-chevron-double-left"></i> First
                    </a>

                    {{-- Previous --}}
                    <a href="{{ $points->previousPageUrl() }}"
                        class="btn btn-sm btn-outline-secondary {{ $points->onFirstPage() ? 'disabled' : '' }}">
                        <i class="bi bi-chevron-left"></i> Previous
                    </a>

                    {{-- Next --}}
                    <a href="{{ $points->nextPageUrl() }}"
                        class="btn btn-sm btn-outline-secondary {{ $points->hasMorePages() ? '' : 'disabled' }}">
                        Next <i class="bi bi-chevron-right"></i>
                    </a>

                    {{-- Jump to Last --}}
                    <a href="{{ route('admin.points', ['page' => $points->lastPage()]) }}"
                        class="btn btn-sm btn-outline-secondary {{ $points->hasMorePages() ? '' : 'disabled' }}">
                        Last <i class="bi bi-chevron-double-right"></i>
                    </a>
                </div>
            </div>

        </div>
    </div>

    {{-- Adjust Modal --}}
    <div class="modal fade" id="adjustModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form class="modal-content" method="POST" action="{{ route('admin.points.adjust') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-stars me-2"></i> Adjust Reward Points</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    {{-- Hidden: authoritative user id --}}
                    <input type="hidden" name="user_id" id="adjust_user_id">

                    {{-- Hidden: numeric current balance for JS --}}
                    <input type="hidden" id="adjust_user_balance_raw" value="0">

                    <div class="mb-2">
                        <label class="form-label small">User</label>
                        <input type="text" class="form-control" id="adjust_user_name" readonly>
                        <div class="form-text">Prefilled from the row you clicked.</div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label small">Current Balance</label>
                            <input type="text" class="form-control" id="adjust_user_balance" readonly>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small">Adjustment</label>
                            <input type="number" class="form-control" id="adjust_adjustment" name="adjustment"
                                placeholder="+100 or -50" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small">Adjusted Balance</label>
                            <input type="text" class="form-control" id="adjust_result" value="0" readonly>
                        </div>
                    </div>

                    <div class="mt-3">
                        <label class="form-label small">Reason</label>
                        <input type="text" class="form-control" name="reason"
                            placeholder="Promotion / Manual correction">
                    </div>

                    <div class="form-text mt-2">
                        Adjusted balance = <code>current + adjustment</code>. The result will not go below 0.
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal" type="button">Cancel</button>

                    {{-- NEW: Clear button to zero the user’s points (sets adjustment = -current) --}}
                    <button class="btn btn-warning" type="button" id="adjust_clear_btn">
                        <i class="bi bi-eraser me-1"></i> Clear (Set to 0)
                    </button>

                    <button class="btn btn-primary" type="submit">
                        <i class="bi bi-check2-circle me-1"></i> Save
                    </button>
                </div>
            </form>
        </div>
    </div>


    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                document.querySelectorAll('.table-row-link').forEach(row => {
                    row.addEventListener('click', e => {
                        if (e.target.closest('.btn, .btn * , a , a *')) return;
                        const href = row.getAttribute('data-href');
                        if (href) window.location.href = href;
                    })
                })

                //modal part
                const modal = document.getElementById('adjustModal');
                const nf = new Intl.NumberFormat();

                const idInput = document.getElementById('adjust_user_id');
                const nameInput = document.getElementById('adjust_user_name');

                const balDisplay = document.getElementById('adjust_user_balance'); // formatted
                const balRawInput = document.getElementById('adjust_user_balance_raw'); // numeric

                const adjustmentInput = document.getElementById('adjust_adjustment'); // name="adjustment"
                const resultInput = document.getElementById('adjust_result');

                const clearBtn = document.getElementById('adjust_clear_btn');

                function computeResult() {
                    const current = Number(balRawInput.value || 0);
                    const adjustTemp = parseInt(adjustmentInput.value, 10);
                    const adjust = isNaN(adjustTemp) ? 0 : adjustTemp;
                    let total = current + adjust;
                    if (total < 0) total = 0;
                    resultInput.value = nf.format(total);
                }

                // Prefill when opening modal
                modal.addEventListener('show.bs.modal', function(event) {
                    const trigger = event.relatedTarget;
                    if (!trigger) return;

                    const id = trigger.getAttribute('data-user-id');
                    const name = trigger.getAttribute('data-user-name') || '';
                    const bal = Number(trigger.getAttribute('data-user-balance') || 0);

                    idInput.value = id;
                    nameInput.value = name;
                    balRawInput.value = bal;
                    balDisplay.value = nf.format(bal);

                    adjustmentInput.value = '';
                    computeResult();
                });

                adjustmentInput.addEventListener('input', function() {
                    const val = this.value;
                    if (val !== '' && !isNaN(val)) {
                        const current = Number(balRawInput.value || 0);
                        if (Number(val) < -current) {
                            this.value = -current;
                        }
                    }
                    computeResult();
                });

                // Clear button → set adjustment = -current (so result becomes 0)
                clearBtn.addEventListener('click', function() {
                    const current = Number(balRawInput.value || 0);
                    adjustmentInput.value = current ? (0 - current) : 0;
                    computeResult();
                });
            });
        </script>
    @endpush


@endsection
