<form action="{{ route('checkout.apply_code') }}" method="post" class="d-flex gap-2">
  @csrf
  <input type="hidden" name="subtotal" value="{{ $subtotal ?? 0 }}">
  <input class="form-control" name="code" placeholder="Enter discount code">
  <button class="btn btn-outline-primary">Apply</button>
</form>

@if(session('discount_amount') !== null)
  <div class="alert alert-success mt-2">
    Discount: RM {{ number_format(session('discount_amount'),2) }} |
    New Subtotal: RM {{ number_format(session('new_subtotal'),2) }}
    @if(session('reward_multiplier')) | Reward Multiplier: x{{ session('reward_multiplier') }} @endif
  </div>
@endif
