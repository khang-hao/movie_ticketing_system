@extends('layouts.admin')
@section('title','Edit Discount')
@section('content')
<div class="container py-4">
  <nav aria-label="breadcrumb">
    <ol class="breadcrumb small">
      <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
      <li class="breadcrumb-item"><a href="{{ route('admin.discounts') }}">Discounts</a></li>
      <li class="breadcrumb-item active">Edit</li>
    </ol>
  </nav>

  <div class="card border-0 shadow-sm">
    <div class="card-body">
      <form method="post" action="{{ route('admin.discounts.update',$item) }}">
        @csrf @method('PUT')
        @include('admin.discounts._form', ['item'=>$item])
        <div class="mt-3"><button class="btn btn-primary">Update</button></div>
      </form>
    </div>
  </div>
</div>
@endsection
