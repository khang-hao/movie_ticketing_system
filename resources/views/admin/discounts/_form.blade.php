@php
  /** @var \App\Models\DiscountCode|null $item */
  $usedCount = isset($item) && $item->id ? ($item->used_count ?? 0) : 0;
@endphp

@php
  $f    = fn($k,$d=null)=> old($k, $item->$k ?? $d);
  $used = (int)($item->used_count ?? 0);
@endphp

<div class="row g-3">
  <div class="col-md-4">
    <label class="form-label">Code</label>
    <input class="form-control" name="code" value="{{ $f('code') }}" required>
  </div>
  <div class="col-md-8">
    <label class="form-label">Description</label>
    <input class="form-control" name="description" value="{{ $f('description') }}">
  </div>

  <div class="col-md-4">
    <label class="form-label">Type</label>
    <select class="form-select" name="type" required>
      @foreach(['fixed'=>'Fixed (RM)','percentage'=>'Percentage (%)','reward_multiplier'=>'Reward Multiplier (x)'] as $k=>$v)
        <option value="{{ $k }}" {{ $f('type')===$k?'selected':'' }}>{{ $v }}</option>
      @endforeach
    </select>
  </div>

  <div class="col-md-4">
    <label class="form-label">Value</label>
    <input class="form-control" type="number" step="0.01" name="value" value="{{ $f('value',0) }}" required>
    <div class="form-text">RM / % / multiplier (e.g., 2 = x2)</div>
  </div>

  <div class="col-md-4">
    <label class="form-label">Claim Cost (Points)</label>
    <input class="form-control" type="number" name="redeem_cost" value="{{ $f('redeem_cost') }}">
  </div>

  <div class="col-md-6">
    <label class="form-label">Valid From</label>
    <input class="form-control" type="datetime-local" name="valid_from"
      value="{{ $f('valid_from')? \Carbon\Carbon::parse($f('valid_from'))->format('Y-m-d\TH:i'):'' }}">
  </div>
  <div class="col-md-6">
    <label class="form-label">Valid Till</label>
    <input class="form-control" type="datetime-local" name="valid_till"
      value="{{ $f('valid_till')? \Carbon\Carbon::parse($f('valid_till'))->format('Y-m-d\TH:i'):'' }}">
  </div>

  <div class="col-md-4">
    <label for="minimum_purchase">Minimum Purchase <span class="text-danger">*</span></label>
    <input type="number" name="minimum_purchase" id="minimum_purchase" 
           value="{{ old('minimum_purchase', $item->minimum_purchase) }}"
           class="form-control" required>
  </div>

  {{-- Usage Limit with current usage and client-side guard --}}
  <div class="col-md-4">
    <label class="form-label">Usage Limit (blank = unlimited)</label>
    <input
      class="form-control"
      type="number"
      name="usage_limit"
      id="usage_limit"
      value="{{ old('usage_limit', $item->usage_limit) }}"
      min="1"
    >
    <div class="form-text">
      Already used: <strong id="used-count">{{ $used }}</strong>
    </div>
    <div class="invalid-feedback d-none" id="usage-limit-error">
      Usage limit must be at least the current usage.
    </div>
  </div>
</div>

@if($errors->any())
  <div class="alert alert-danger mt-3">
    @foreach($errors->all() as $e) <div>{{ $e }}</div> @endforeach
  </div>
@endif
