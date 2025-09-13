<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class DiscountCode extends Model
{
    protected $table = "discounts";

    protected $fillable = [
    'code','description','type','value','valid_from','valid_till',
    'minimum_purchase','usage_limit','used_count','redeem_cost', 
];


    protected $casts = [
        'valid_from' => 'datetime',
        'valid_till' => 'datetime',
        'value' => 'decimal:2',
        'minimum_purchase' => 'decimal:2',
    ];



    public function isActive(): bool {
        $now = Carbon::now();
        if ($this->valid_from && $now->lt($this->valid_from)) return false;
        if ($this->valid_till && $now->gt($this->valid_till)) return false;
        if (!is_null($this->usage_limit) && $this->used_count >= $this->usage_limit) return false;
        return true;
    }

    public function canApplyToAmount(float $subtotal): bool {
        return $this->isActive() && $subtotal >= (float)$this->minimum_purchase;
    }

    /**
     * Returns [discountAmount, newSubtotal, rewardMultiplier]
     */
    public function applyTo(float $subtotal): array {
        if (!$this->canApplyToAmount($subtotal)) return [0.0, $subtotal, null];

        $discount = 0.0;
        $multiplier = null;

        switch ($this->type) {
            case 'fixed':       $discount = min((float)$this->value, $subtotal); break;
            case 'percentage':  $discount = round($subtotal * ((float)$this->value/100), 2); break;
            case 'reward_multiplier': $multiplier = max(1.0, (float)$this->value); break;
        }
        return [$discount, max(0, $subtotal - $discount), $multiplier];
    }
}
