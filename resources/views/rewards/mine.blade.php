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

  @if ($vouchers->count())
    <div class="row">
      @foreach ($vouchers as $voucher)
        @php
          /** @var \App\Models\UserVoucher $voucher */
          $d = $voucher->discount;   // related DiscountCode
        @endphp

        @continue(!$d) {{-- skip if related discount missing --}}

        @php
          $valueLabel = match($d->type) {
            'fixed'             => 'RM '.number_format($d->value,2),
            'percentage'        => rtrim(rtrim($d->value,'0'),'.').'%',
            'reward_multiplier' => 'x'.rtrim(rtrim($d->value,'0'),'.'),
            default             => $d->value
          };

          $now     = now();
          $expired = $d->valid_till && $now->gt($d->valid_till);
          $status  = $voucher->used_at
              ? ['label' => 'Used',    'class' => 'secondary']
              : ($expired
                    ? ['label' => 'Expired','class' => 'danger']
                    : ['label' => 'Active', 'class' => 'success']);
        @endphp

        <div class="col-md-6 col-lg-4 mb-4">
          <div class="card h-100 shadow-sm">
            <div class="card-body d-flex flex-column">
              <div class="d-flex justify-content-between align-items-start">
                <h5 class="card-title mb-1">{{ $d->description ?? 'Voucher' }}</h5>
                <span class="badge badge-{{ $status['class'] }}">{{ $status['label'] }}</span>
              </div>

              <p class="text-muted mb-2 text-uppercase small">
                {{ str_replace('_',' ', $d->type) }} • {{ $valueLabel }}
              </p>

              {{-- Show the CODE for the owner --}}
              <label class="small text-muted mb-1">Discount Code</label>
              <div class="input-group mb-2">
                <input type="text" class="form-control" value="{{ $d->code }}" readonly>
                <div class="input-group-append">
                  <button class="btn btn-outline-secondary" type="button"
                          onclick="navigator.clipboard.writeText('{{ $d->code }}')">
                    Copy
                  </button>
                </div>
              </div>

              <ul class="small list-unstyled mb-3">
                <li><strong>Validity:</strong>
                  {{ optional($d->valid_from)->format('Y-m-d') ?? '—' }}
                  →
                  {{ optional($d->valid_till)->format('Y-m-d') ?? '—' }}
                </li>
                <li><strong>Min Purchase:</strong> RM {{ number_format($d->minimum_purchase ?? 0, 2) }}</li>
                @if(!is_null($d->redeem_cost))
                  <li><strong>Redeem Cost:</strong> {{ (int) $d->redeem_cost }} pts</li>
                @endif
                <li><strong>Redeemed At:</strong> {{ $voucher->created_at?->format('Y-m-d H:i') }}</li>

                {{-- 🔑 Show Used At if already used --}}
                @if($voucher->used_at)
                  <li class="text-danger"><strong>Used At:</strong> {{ $voucher->used_at?->format('Y-m-d H:i') }}</li>
                @endif
              </ul>

              <div class="mt-auto">
                <a href="{{ route('rewards.catalog') }}" class="btn btn-link btn-sm p-0">Redeem more</a>
              </div>
            </div>
          </div>
        </div>
      @endforeach
    </div>

    <div class="card-footer bg-white">
      <x-pagination :paginator="$vouchers" />
    </div>
  @else
    <div class="text-center text-muted py-5">
      You don’t have any vouchers yet.
      <div class="mt-2">
        <a href="{{ route('rewards.catalog') }}" class="btn btn-primary btn-sm">Redeem now</a>
      </div>
    </div>
  @endif

</div>
@endsection
