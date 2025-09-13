@php $f = fn($k,$d=null)=> old($k, $item->$k ?? $d); @endphp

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
    <input class="form-control" type="number" name="redeem_cost" 
       value="{{ $f('redeem_cost','') }}">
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
    <label class="form-label">Minimum Purchase (RM)</label>
    <input class="form-control" type="number" step="0.01" name="minimum_purchase" value="{{ $f('minimum_purchase',0) }}">
  </div>
  <div class="col-md-4">
    <label class="form-label">Usage Limit (blank = unlimited)</label>
    <input class="form-control" type="number" name="usage_limit" value="{{ $f('usage_limit') }}">
  </div>
</div>

@if($errors->any())
  <div class="alert alert-danger mt-3">
    @foreach($errors->all() as $e) <div>{{ $e }}</div> @endforeach
  </div>
@endif
