<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\DiscountCode;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DiscountController extends Controller
{
    public function get($id)
    {
        $discount = DiscountCode::find($id);

        if (!$discount) {
            return response()->json(
                [
                    'success' => false,
                    'message' => 'Discount not found',
                ],
                404,
            );
        }

        return response()->json(
            [
                'success' => true,
                'data' => [
                    'id' => $discount->id,
                    'code' => $discount->code,
                    'description' => $discount->description,
                    'type' => $discount->type,
                    'value' => $discount->value,
                    'valid_from' => Carbon::parse($discount->valid_from)->format('d M Y'),
                    'valid_till' => Carbon::parse($discount->valid_till)->format('d M Y'),
                    'minimum_purchase' => $discount->minimum_purchase,
                    'usage_limit' => $discount->usage_limit,
                    'used_count' => $discount->used_count,
                    'redeem_cost' => $discount->redeem_cost,
                ],
            ],
            200,
        );
    }
}
