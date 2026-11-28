<?php

namespace App\Services;

use App\Models\Review;
use Illuminate\Pagination\LengthAwarePaginator;

class ReviewService
{

    public function getAllReviews(?string $search): LengthAwarePaginator
    {
        $query = Review::query();

        if ($search && strlen($search) > 0) {
            $query->where(function ($query) use ($search) {
                $query->where('comment', 'LIKE', "%$search%")
                    ->orWhere('name', 'LIKE', "%$search%")
                    ->orWhere('email', 'LIKE', "%$search%");
            });
        }

        return $query->paginate(10)->withQueryString();
    }

    public function delete(mixed $reference) : bool
    {
        return Review::query()->where('reference', $reference)->first()->delete();
    }

}
