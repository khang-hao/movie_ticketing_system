<?php

namespace App\Repositories\Contracts;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Models\DiscountCode;

interface DiscountRepositoryInterface
{
    public function paginateForAdmin(?string $q, int $perPage = 12): LengthAwarePaginator;

    public function findById(int $id): ?DiscountCode;

    public function create(array $data): DiscountCode;

    public function update(DiscountCode $discount, array $data): bool;

    public function delete(DiscountCode $discount): bool;

    /**
     * Catalog query for users: only active/valid/within usage limit.
     */
    public function paginateForCatalog(?string $q, int $perPage = 12): LengthAwarePaginator;

    public function incrementUsedCount(DiscountCode $discount, int $by = 1): int;

    public function currentUsedCount(int $id): int;
}
