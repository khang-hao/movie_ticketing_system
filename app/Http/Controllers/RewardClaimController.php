<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Point;
use App\Models\DiscountCode;
use App\Repositories\Contracts\DiscountRepositoryInterface;
use App\Repositories\Contracts\UserVoucherRepositoryInterface;

class RewardClaimController extends Controller
{
    public function __construct(
        private DiscountRepositoryInterface $discounts,
        private UserVoucherRepositoryInterface $vouchers
    ) {}

    public function catalog(Request $request)
    {
        $user = Auth::user();
        $userPoints = $user ? Point::where('user_id', $user->id)->value('points') ?? 0 : 0;

        $discounts = $this->discounts->paginateForCatalog($request->q);

        return view('rewards.catalog', [
            'discounts' => $discounts,
            'userPoints' => $userPoints,
        ]);
    }

    public function claim(DiscountCode $discount)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()
                ->route('login')
                ->withErrors([
                    'error' => 'You must be logged in to redeem.',
                ]);
        }

        try {
            DB::transaction(function () use ($user, $discount) {
                $point = Point::firstOrCreate(
                    ['user_id' => $user->id],
                    ['points' => 0]
                );

                // Lock both rows
                $point    = Point::whereKey($point->id)->lockForUpdate()->first();
                $discount = DiscountCode::whereKey($discount->id)->lockForUpdate()->first();

                $now = now();
                if (($discount->valid_from && $now->lt($discount->valid_from)) ||
                    ($discount->valid_till && $now->gt($discount->valid_till)) ||
                    (!is_null($discount->usage_limit) && $discount->used_count >= $discount->usage_limit)) {
                    throw new \RuntimeException('This voucher is not currently redeemable.');
                }

                $cost = (int) ($discount->redeem_cost ?? 0);
                if ($point->points < $cost) {
                    throw new \RuntimeException('Not enough points.');
                }

                // Deduct points & increment usage
                $point->log_reason = 'Redeem Voucher';
                $point->log_from_id = $discount->id;
                $point->log_from_type = 'discount';

                $point->decrement('points', $cost);
                $this->discounts->incrementUsedCount($discount, 1);

                // Record ownership
                $this->vouchers->create([
                    'user_id'      => $user->id,
                    'discount_id'  => $discount->id,
                    'claimed_at'   => now(),
                    'status'       => 'active',
                    'used_at'      => null,
                ]);

            });
        } catch (\RuntimeException $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        } catch (\Throwable $e) {
            return back()->withErrors(['error' => 'Failed to redeem voucher. Please try again.']);
        }

        return back()->with('success', 'Voucher redeemed!');
    }

    public function mine()
    {
        $user = Auth::user();
        $vouchers = $this->vouchers->paginateForUser($user->id, 12);
        return view('rewards.mine', compact('vouchers'));
    }
}
