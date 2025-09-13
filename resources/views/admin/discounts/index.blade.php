@extends('layouts.admin')

@section('title', 'Discount Codes')

@section('content')
    <div class="container py-4">
        {{-- Breadcrumbs --}}
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                <li class="breadcrumb-item active" aria-current="page">Discounts</li>
            </ol>
        </nav>

        {{-- Page Header --}}
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-semibold mb-0"><i class="bi bi-percent me-2"></i> Discount Codes</h4>
            <a href="{{ route('admin.discounts.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i> New Discount
            </a>
        </div>

        {{-- Table Card --}}
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h6 class="mb-0"><i class="bi bi-collection me-2"></i> All Discounts</h6>

                <form method="GET" action="{{ route('admin.discounts') }}" class="d-flex gap-2">
                    <input type="text" name="q" class="form-control form-control-sm" placeholder="Search code or description"
                           value="{{ request('q') }}">
                    <button class="btn btn-outline-secondary" type="submit">Filter</button>
                    <a href="{{ route('admin.discounts') }}" class="btn btn-outline-danger">Clear</a>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Code</th>
                            <th>Description</th>
                            <th>Type</th>
                            <th>Value</th>
                            <th>Validity</th>
                            <th>Min Purchase</th>
                            <th>Usage</th>
                            <th>Cost (pts)</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $it)
                            <tr>
                                <td>{{ $it->code }}</td>
                                <td>{{ $it->description }}</td>
                                <td>{{ ucfirst(str_replace('_',' ',$it->type)) }}</td>
                                <td>
                                    @if($it->type==='fixed') RM {{ number_format($it->value,2) }}
                                    @elseif($it->type==='percentage') {{ rtrim(rtrim($it->value,'0'),'.') }}%
                                    @else x{{ rtrim(rtrim($it->value,'0'),'.') }}
                                    @endif
                                </td>
                                <td>{{ optional($it->valid_from)->format('Y-m-d') }} → {{ optional($it->valid_till)->format('Y-m-d') }}</td>
                                <td>RM {{ number_format($it->minimum_purchase ?? 0,2) }}</td>
                                <td>{{ $it->used_count }} / {{ $it->usage_limit ?? '∞' }}</td>
                                <td>{{ $it->redeem_cost }}</td>
                                <td class="text-end">
                                    <a href="{{ route('admin.discounts.show',$it) }}" class="btn btn-sm btn-outline-info">View</a>
                                    <a href="{{ route('admin.discounts.edit',$it) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                    <form action="{{ route('admin.discounts.destroy',$it) }}" method="post" class="d-inline"
                                          onsubmit="return confirm('Delete this discount?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">
                                    No discounts found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="card-footer bg-white">
              <x-pagination :paginator="$items" />

                {{ $items->links() }}
            </div>
        </div>
    </div>
@endsection
