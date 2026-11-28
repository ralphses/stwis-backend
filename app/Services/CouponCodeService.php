<?php

namespace App\Services;

use App\Models\Coupon;
use App\Utils\Utils;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class CouponCodeService
{
    /**
     * @param mixed $search
     * @return LengthAwarePaginator
     */
    public function getAllCoupons(?string $search): LengthAwarePaginator
    {
        $query = Coupon::query();

        if ($search && strlen($search) > 0) {
            $query->where(function ($query) use ($search) {
                $query->where('code', 'LIKE', "%$search%")
                    ->orWhere('status', $search);
            });
        }

        return $query->paginate(10)->withQueryString();
    }

    /**
     * @param mixed $couponReference
     * @param mixed $status
     * @return bool
     */
    public function changeStatus(string $couponReference, string $status): bool
    {
        try {
            $coupon = Coupon::query()->where('reference', $couponReference)->firstOrFail();

            $coupon->status = $status == 0 ? Utils::STATUS_CANCELED : Utils::STATUS_ACTIVE;
            return $coupon->save();
        } catch (ModelNotFoundException $exception) {
            Log::error("Error fetching coupon: " . $exception->getMessage());
            return false;
        }
    }

    public function create(mixed $validated): void
    {
        $validated['reference'] = Str::uuid()->toString();
        Coupon::query()->create($validated);
    }

    /**
     * @param string $code
     * @return Coupon|Model
     */
    public function getByCode(string $code): Coupon|Model
    {
        return Coupon::query()->where('code', $code)->firstOrFail();
    }

    public function validate(mixed $code): int|float
    {
        $coupon = $this->getByCode($code);
        return $coupon->status === Utils::STATUS_ACTIVE ? $coupon->rate : 0;
    }
}
