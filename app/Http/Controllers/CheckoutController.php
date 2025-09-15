<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DiscountCode;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
  

public function applyCode(Request $request)
{
    $userId   = Auth::id();
    $subtotal = (float) ($request->input('subtotal') ?? 0);
    $code     = strtoupper(trim((string) $request->input('code', '')));

    if (!$userId) {
        return response()->json(['ok' => false, 'message' => 'Please log in to apply a code.']);
    }
    if ($code === '') {
        return response()->json(['ok' => false, 'message' => 'Please enter a code.']);
    }

    $discount = DiscountCode::where('code', $code)->first();
    if (!$discount) {
        return response()->json(['ok' => false, 'message' => 'Invalid code.']);
    }

    // Must own an unused voucher for this discount
    $hasUnused = DB::table('user_vouchers')
        ->where('user_id', $userId)
        ->where('discount_id', $discount->id)
        ->whereNull('used_at')
        ->exists();

    if (!$hasUnused) {
        return response()->json([
            'ok' => false,
            'message' => 'You do not have an unused voucher for this code.'
        ]);
    }

    // Validity window / usage limits (as defense-in-depth)
    $now = now();
    if (($discount->valid_from && $now->lt($discount->valid_from)) ||
        ($discount->valid_till && $now->gt($discount->valid_till)) ||
        (!is_null($discount->usage_limit) && $discount->used_count >= $discount->usage_limit)) {
        return response()->json(['ok' => false, 'message' => 'This code is not currently valid.']);
    }

    // Compute discount amount by type
    $amount = 0.0;
    $label  = null;
    switch ($discount->type) {
        case 'fixed':
            $amount = max(0, min($subtotal, (float)$discount->value));
            $label  = 'Fixed discount';
            break;
        case 'percentage':
            $pct = max(0, min(100, (float)$discount->value));
            $amount = round($subtotal * ($pct / 100), 2);
            $label  = "{$pct}% off";
            break;
        case 'reward_multiplier':
            // multiplier for points earn, not a price discount
            $amount = $discount->value;
            $label  = "x{$discount->value} of Points";
            break;
        default:
            $amount = 0.0;
            $label  = 'Discount';
    }

    return response()->json([
        'ok'              => true,
        'code'            => $discount->code,
        'label'           => $label,
        'type'            => $discount->type,
        'discount_amount' => $amount,
        'note'            => null,
    ]);
}

}
