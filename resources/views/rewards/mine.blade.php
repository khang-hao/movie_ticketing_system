{{-- resources/views/rewards/mine.blade.php --}}
@extends('layout')

@section('title','My Vouchers')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0"><i class="fa fa-ticket mr-2"></i> My Vouchers</h3>
        <a href="{{ route('rewards.catalog') }}" class="btn btn-outline-primary btn-sm">
            <i class="fa fa-gift mr-1"></i> Redeem more
        </a>
    </div>

    @if ($errors->any())
      <div class="alert alert-danger">
        @foreach ($errors->all() as $e) <div>{{ $e }}</div> @endforeach
      </div>
    @endif
    @if (session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($vouchers->count())
        <div class="row">
            @foreach ($vouchers as $uv)
                @php
                    $d = $uv->discount;
                    if (!$d) continue;

                    // compute value label (no code shown)
                    $valueLabel = match($d->type) {
                        'fixed' => 'RM '.number_format($d->value,2),
                        'percentage' => rtrim(rtrim($d->value,'0'),'.').'%',
                        'reward_multiplier' => 'x'.rtrim(rtrim($d->value,'0'),'.'),
                        default => $d->value
                    };

                    // derive "expired" if past valid_till
                    $expired = $d->valid_till && now()->gt($d->valid_till);
                    $status = $uv->status;
                    if ($status === 'active' && $expired) {
                        $status = 'expired';
                    }

                    $badge = [
                        'active'  => 'success',
                        'used'    => 'secondary',
                        'expired' => 'warning',
                    ][$status] ?? 'secondary';

                @endphp
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body d-flex flex-column">
                            {{-- Title: show description (not the code) --}}
                            <div class="d-flex justify-content-between align-items-start mb-1">
                                <h5 class="card-title mb-1">{{ $d->description ?: 'Voucher' }}</h5>
                                <span class="badge badge-{{ $badge }} text-uppercase">{{ $status }}</span>
                            </div>

                            <p class="text-muted mb-2 small">{{ ucfirst(str_replace('_',' ',$d->type)) }}</p>

                            <ul class="small list-unstyled mb-3">
                                <li><strong>Value:</strong> {{ $valueLabel }}</li>
                                <li><strong>Validity:</strong>
                                    {{ optional($d->valid_from)->format('Y-m-d') ?? '—' }} →
                                    {{ optional($d->valid_till)->format('Y-m-d') ?? '—' }}
                                </li>
                                <li><strong>Min Purchase:</strong> RM {{ number_format($d->minimum_purchase ?? 0, 2) }}</li>
                                @if($uv->claimed_at)
                                    <li><strong>Claimed:</strong> {{ $uv->claimed_at->format('Y-m-d H:i') }}</li>
                                @endif
                                @if($uv->used_at)
                                    <li><strong>Used:</strong> {{ $uv->used_at->format('Y-m-d H:i') }}</li>
                                @endif
                            </ul>

                            {{-- action area (optional) --}}
                            <div class="mt-auto">
                                {{-- If you later add “Apply Now” on checkout, link can go here --}}
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-3">
            {{ $vouchers->links() }}
        </div>
    @else
        <div class="text-center text-muted py-5">
            You don’t have any vouchers yet.
            <div class="mt-2">
                <a href="{{ route('rewards.catalog') }}" class="btn btn-primary btn-sm">
                    <i class="fa fa-gift mr-1"></i> Redeem a voucher
                </a>
            </div>
        </div>
    @endif
</div>
@endsection
