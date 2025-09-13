<?php

namespace App\Repositories\Contracts;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Models\UserVoucher;

interface UserVoucherRepositoryInterface
{
    public function create(array $data): UserVoucher;

    public function paginateForUser(int $userId, int $perPage = 12): LengthAwarePaginator;

    public function markAsUsed(UserVoucher $voucher): bool;
}
