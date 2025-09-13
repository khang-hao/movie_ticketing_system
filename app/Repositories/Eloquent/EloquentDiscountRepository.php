<?php

namespace App\Repositories\Eloquent;

use App\Models\DiscountCode;
use App\Repositories\Contracts\DiscountRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class EloquentDiscountRepository implements DiscountRepositoryInterface
{
    public function paginateForAdmin(?string $q, int $perPage = 12): LengthAwarePaginator
    {
        return DiscountCode::query()
            ->when($q, fn($qq) => $qq->where(function($w) use ($q) {
                $w->where('code','like',"%{$q}%")
                  ->orWhere('description','like',"%{$q}%");
            }))
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    public function findById(int $id): ?DiscountCode
    {
        return DiscountCode::find($id);
    }

    public function create(array $data): DiscountCode
    {
        return DiscountCode::create($data);
    }

    public function update(DiscountCode $discount, array $data): bool
    {
        return $discount->update($data);
    }

    public function delete(DiscountCode $discount): bool
    {
        return (bool) $discount->delete();
    }

    public function paginateForCatalog(?string $q, int $perPage = 12): LengthAwarePaginator
    {
        $now = now();

        return DiscountCode::query()
            ->where(function ($qb) use ($now) {
                $qb->whereNull('valid_from')->orWhere('valid_from', '<=', $now);
            })
            ->where(function ($qb) use ($now) {
                $qb->whereNull('valid_till')->orWhere('valid_till', '>=', $now);
            })
            ->where(function ($qb) {
                $qb->whereNull('usage_limit')->orWhereColumn('used_count', '<', 'usage_limit');
            })
            ->when($q, function ($qb, $term) {
                $qb->where(function ($w) use ($term) {
                    $w->where('code', 'like', "%{$term}%")
                      ->orWhere('description', 'like', "%{$term}%");
                });
            })
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    public function incrementUsedCount(DiscountCode $discount, int $by = 1): int
    {
        return $discount->increment('used_count', $by);
    }

    public function currentUsedCount(int $id): int
    {
        return (int) (DiscountCode::whereKey($id)->value('used_count') ?? 0);
    }
}
