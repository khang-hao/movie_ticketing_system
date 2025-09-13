<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Point;
use App\Models\DiscountCode;
use App\Models\UserVoucher;

class RewardClaimController extends Controller
{
    public function catalog(Request $request)
    {
        $user = Auth::user();
        $userPoints = $user
            ? (Point::where('user_id', $user->id)->value('points') ?? 0)
            : 0;

        $discounts = DiscountCode::query()
            // valid_from <= now OR null
            ->where(function ($q) {
                $q->whereNull('valid_from')
                  ->orWhere('valid_from', '<=', now());
            })
            // valid_till >= now OR null
            ->where(function ($q) {
                $q->whereNull('valid_till')
                  ->orWhere('valid_till', '>=', now());
            })
            // usage_limit not reached OR unlimited
            ->where(function ($q) {
                $q->whereNull('usage_limit')
                  ->orWhereColumn('used_count', '<', 'usage_limit');
            })
            // simple search by code/description
            ->when($request->q, function ($q, $term) {
                $q->where(function ($qq) use ($term) {
                    $qq->where('code', 'like', "%{$term}%")
                       ->orWhere('description', 'like', "%{$term}%");
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('rewards.catalog', [
            'discounts'  => $discounts,
            'userPoints' => $userPoints,
        ]);
    }

    /**Redeem a voucher using reward points.*/
    public function claim(DiscountCode $discount)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login')->withErrors([
                'error' => 'You must be logged in to redeem.',
            ]);
        }

        try {
            DB::transaction(function () use ($user, $discount) {
                // Ensure the user has a points row, then lock both rows to be safe
                $point = Point::firstOrCreate(
                    ['user_id' => $user->id],
                    ['points' => 0]
                );

                // Reload locked rows
                $point    = Point::whereKey($point->id)->lockForUpdate()->first();
                $discount = DiscountCode::whereKey($discount->id)->lockForUpdate()->first();

                // Re-check validity inside the transaction
                $now = now();
                $notYet = $discount->valid_from && $now->lt($discount->valid_from);
                $expired = $discount->valid_till && $now->gt($discount->valid_till);
                $limitReached = !is_null($discount->usage_limit)
                                && $discount->used_count >= $discount->usage_limit;

                if ($notYet || $expired || $limitReached) {
                    throw new \RuntimeException('This voucher is not currently redeemable.');
                }

                $cost = (int)($discount->redeem_cost ?? 0);
                if ($point->points < $cost) {
                    throw new \RuntimeException('Not enough points.');
                }

                // Deduct points & increment usage
                $point->decrement('points', $cost);
                $discount->increment('used_count', 1);

                // Record ownership for this user
                UserVoucher::create([
                    'user_id'     => $user->id,
                    'discount_id' => $discount->id,
                    'claimed_at'  => now(),
                    'status'      => 'active', // active | used | expired (derived in view if past valid_till)
                ]);
            });
        } catch (\RuntimeException $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        } catch (\Throwable $e) {
            // \Log::error($e); // optional
            return back()->withErrors(['error' => 'Failed to redeem voucher. Please try again.']);
        }

        return back()->with('success', 'Voucher redeemed!');
    }

    /**
     * List the vouchers owned by the authenticated user.
     */
    public function mine(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        $vouchers = UserVoucher::with(['discount'])
            ->where('user_id', $user->id)
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('rewards.mine', [
            'vouchers' => $vouchers,
        ]);
    }
}
