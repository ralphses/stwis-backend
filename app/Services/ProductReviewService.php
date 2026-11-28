<?php

namespace App\Services;

use App\Models\ProductReview;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ProductReviewService
{

    protected ProductService $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    public function addReview(mixed $validatedData, mixed $productReference)
    {
        try {

            $product = $this->productService->getProductByReference($productReference);

            return ProductReview::query()->create([
                'reference' => Str::uuid()->toString(),
                'rating' => $validatedData['rating'],
                'comment' => $validatedData['comment'],
                'name' => $validatedData['name'],
                'email' => $validatedData['email'],
                'product_id' => $product->id
            ]);

        } catch (ModelNotFoundException|Exception $exception) {
            Log::error($exception->getMessage());
            return false;
        }

    }
}
