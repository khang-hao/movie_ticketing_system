@extends('layouts.admin')
@section('title','Discount Details')
@section('content')
<div class="container py-4">
  <nav aria-label="breadcrumb">
    <ol class="breadcrumb small">
      <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
      <li class="breadcrumb-item"><a href="{{ route('admin.discounts') }}">Discounts</a></li>
      <li class="breadcrumb-item active">{{ $item->code }}</li>
    </ol>
  </nav>

  <div class="card border-0 shadow-sm">
    <div class="card-body">
      <h5 class="mb-1">{{ $item->code }}</h5>
      <div class="text-muted mb-3">{{ $item->description }}</div>

      <dl class="row">
        <dt class="col-sm-3">Type</dt><dd class="col-sm-9">{{ $item->type }}</dd>
        <dt class="col-sm-3">Value</dt>
        <dd class="col-sm-9">
          @if($item->type==='fixed') RM {{ number_format($item->value,2) }}
          @elseif($item->type==='percentage') {{ rtrim(rtrim($item->value,'0'),'.') }}%
          @else x{{ rtrim(rtrim($item->value,'0'),'.') }}
          @endif
        </dd>
        <dt class="col-sm-3">Validity</dt>
        <dd class="col-sm-9">{{ optional($item->valid_from)->toDayDateTimeString() }} → {{ optional($item->valid_till)->toDayDateTimeString() }}</dd>
        <dt class="col-sm-3">Min Purchase</dt><dd class="col-sm-9">RM {{ number_format($item->minimum_purchase ?? 0,2) }}</dd>
        <dt class="col-sm-3">Usage</dt><dd class="col-sm-9">{{ $item->used_count }} / {{ $item->usage_limit ?? '∞' }}</dd>
        <dt class="col-sm-3">Claim Cost</dt><dd class="col-sm-9">{{ $item->redeem_cost }} pts</dd>
      </dl>

      <a class="btn btn-outline-secondary" href="{{ route('admin.discounts.edit',$item) }}">Edit</a>
    </div>
  </div>
</div>
@endsection
