<?php

namespace App\Repositories\Eloquent;

use App\Models\UserVoucher;
use App\Repositories\Contracts\UserVoucherRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class EloquentUserVoucherRepository implements UserVoucherRepositoryInterface
{
    public function create(array $data): UserVoucher
    {
        return UserVoucher::create($data);
    }

    public function paginateForUser(int $userId, int $perPage = 12): LengthAwarePaginator
    {
        return UserVoucher::with('discount')
            ->where('user_id', $userId)
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    public function markAsUsed(UserVoucher $voucher): bool
    {
        return $voucher->update(['used_at' => now()]);
    }
}
