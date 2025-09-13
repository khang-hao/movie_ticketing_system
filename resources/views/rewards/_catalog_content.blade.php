{{-- resources/views/rewards/_catalog_content.blade.php --}}

@if ($errors->any())
  <div class="alert alert-danger">
    @foreach ($errors->all() as $e) <div>{{ $e }}</div> @endforeach
  </div>
@endif
@if (session('success'))
  <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="d-flex justify-content-between align-items-center mb-3">
    <div class="d-flex align-items-center">
        <button type="button" class="btn btn-outline-secondary btn-sm mr-2" onclick="RedeemOverlay.close()" title="Close">
            <i class="fa fa-times"></i>
        </button>
        <h5 class="mb-0"><i class="fa fa-gift mr-2"></i> Redeem Vouchers</h5>
    </div>
    <span class="badge badge-pill badge-warning" style="font-size:.9rem;">
        <i class="fa fa-star mr-1"></i> {{ $userPoints ?? 0 }} pts
    </span>
</div>

<form method="GET" class="mb-3" onsubmit="return RedeemOverlay.refetch(this);">
    <div class="form-row">
        <div class="col mb-2">
            <input class="form-control" name="q" value="{{ request('q') }}" placeholder="Search vouchers">
        </div>
        <div class="col-auto mb-2">
            <button class="btn btn-primary">Filter</button>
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

      <div class="col-md-6 col-lg-4 mb-3">
        <div class="card h-100 shadow-sm">
          <div class="card-body d-flex flex-column">
            {{-- HIDE code; show description/title only --}}
            <h6 class="card-title mb-1">{{ $d->description ?: 'Voucher' }}</h6>
            <span class="badge badge-info text-uppercase mb-2">{{ str_replace('_',' ', $d->type) }}</span>

            <ul class="small list-unstyled mb-3">
              <li><strong>Value:</strong> {{ $valueLabel }}</li>
              <li><strong>Cost:</strong> {{ (int)($d->redeem_cost ?? 0) }} pts</li>
              <li><strong>Validity:</strong>
                  {{ optional($d->valid_from)->format('Y-m-d') ?? '—' }} →
                  {{ optional($d->valid_till)->format('Y-m-d') ?? '—' }}
              </li>
              <li><strong>Min Purchase:</strong> RM {{ number_format($d->minimum_purchase ?? 0,2) }}</li>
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

  <div class="mt-2">
    {{ $discounts->appends(['embed'=>1])->links() }}
  </div>
@else
  <div class="text-center text-muted py-5">No vouchers available.</div>
@endif
