@extends('layout') 

@section('title','Redeem Vouchers')

@section('content')
<div class="container py-4">

    {{-- Flash messages --}}
    @if ($errors->any())
      <div class="alert alert-danger">
        @foreach ($errors->all() as $e) <div>{{ $e }}</div> @endforeach
      </div>
    @endif
    @if (session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Header with Close Button --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">
            <i class="fa fa-gift mr-2"></i> Redeem Vouchers
        </h3>
        <div class="d-flex align-items-center">
            <span class="badge badge-pill badge-warning mr-3" style="font-size:.95rem;">
                <i class="fa fa-star mr-1"></i> {{ $userPoints ?? 0 }} pts
            </span>
            {{-- Close button: goes back to homepage --}}
            <a href="{{ url('/') }}" class="btn btn-outline-secondary btn-sm" title="Close">
                <i class="fa fa-times"></i>
            </a>
        </div>
    </div>

    {{-- Filter --}}
    <form method="GET" class="mb-3">
        <div class="row">
            <div class="col-md-4 mb-2">
                <input class="form-control" name="q" value="{{ request('q') }}" placeholder="Search vouchers">
            </div>
            <div class="col-md-2 mb-2">
                <button class="btn btn-primary btn-block">Filter</button>
            </div>
        </div>
    </form>

    @if($discounts->count())
        <div class="row">
            @foreach($discounts as $d)
                @php
                    $valueLabel = match($d->type) {
                        'fixed' => 'RM '.number_format($d->value,2),
                        'percentage' => rtrim(rtrim($d->value,'0'),'.').'%',
                        'reward_multiplier' => 'x'.rtrim(rtrim($d->value,'0'),'.'),
                        default => $d->value
                    };
                    $affordable = is_null($d->redeem_cost) || (int)$d->redeem_cost <= (int)($userPoints ?? 0);
                @endphp

                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body d-flex flex-column">
                            {{-- Removed voucher code display --}}
                            <h5 class="card-title mb-1">{{ $d->description }}</h5>
                            <span class="badge badge-info text-uppercase mb-2">{{ str_replace('_',' ', $d->type) }}</span>

                            <ul class="small list-unstyled mb-3">
                                <li><strong>Value:</strong> {{ $valueLabel }}</li>
                                <li><strong>Cost:</strong> {{ (int)($d->redeem_cost ?? 0) }} pts</li>
                                <li><strong>Validity:</strong>
                                    {{ optional($d->valid_from)->format('Y-m-d') ?? '—' }} →
                                    {{ optional($d->valid_till)->format('Y-m-d') ?? '—' }}
                                </li>
                                <li><strong>Usage:</strong> {{ $d->used_count }} / {{ $d->usage_limit ?? '∞' }}</li>
                            </ul>

                            <div class="mt-auto">
                                <form method="POST" action="{{ route('rewards.claim', $d->id) }}"
                                      onsubmit="return confirm('Redeem this voucher for {{ (int)($d->redeem_cost ?? 0) }} points?');">
                                    @csrf
                                    <button class="btn btn-primary btn-block" {{ $affordable ? '' : 'disabled' }}>
                                        <i class="fa fa-ticket mr-1"></i> Redeem
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="mt-3">
            {{ $discounts->links() }}
        </div>
    @else
        <div class="text-center text-muted py-5">No vouchers available.</div>
    @endif
</div>
@endsection
