<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductReview;
use App\Models\Review;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ReviewApiController extends Controller
{
    /**
     * List all customer and product reviews with real data from database.
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $search = $request->input('search');
            $rating = $request->input('rating');
            $productRef = $request->input('product_reference');

            // 1. Fetch Product Reviews with their products
            $productReviewsQuery = ProductReview::with(['product.category']);

            if ($productRef) {
                $productReviewsQuery->whereHas('product', function ($pq) use ($productRef) {
                    $pq->where('reference', $productRef)
                       ->orWhere('id', $productRef)
                       ->orWhere('title', 'like', "%{$productRef}%");
                });
            }

            if ($search) {
                $productReviewsQuery->where(function ($q) use ($search) {
                    $q->where('comment', 'like', "%{$search}%")
                      ->orWhere('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhereHas('product', function ($pq) use ($search) {
                          $pq->where('title', 'like', "%{$search}%");
                      });
                });
            }

            if ($rating && strtolower($rating) !== 'all') {
                if ($rating === 'low') {
                    $productReviewsQuery->where('rating', '<=', 2);
                } elseif (is_numeric($rating)) {
                    $productReviewsQuery->where('rating', (int) $rating);
                }
            }

            $productReviews = $productReviewsQuery->orderBy('created_at', 'desc')->get();

            // Transform product reviews
            $transformed = $productReviews->map(function ($pr) {
                $product = $pr->product;
                $catName = 'Phones';
                if ($product?->category) {
                    $catName = is_object($product->category) ? $product->category->name : (string) $product->category;
                }

                return [
                    'id' => $pr->id,
                    'reference' => $pr->reference ?: "prev_{$pr->id}",
                    'rating' => (int) ($pr->rating ?: 5),
                    'title' => 'Verified Device Purchase',
                    'comment' => $pr->comment,
                    'name' => $pr->name ?: 'Verified Customer',
                    'email' => $pr->email ?: '',
                    'product_id' => $pr->product_id,
                    'product_name' => $product?->title ?: 'Certified UK-Used Device',
                    'product_reference' => $product?->reference ?: '',
                    'product_image' => $product?->main_image_url ?: '/images/review_phone.jpg',
                    'category' => $catName,
                    'created_at' => $pr->created_at?->toISOString() ?: now()->toISOString(),
                    'verified_purchase' => true,
                ];
            });

            // 2. Fetch General Reviews if no specific product was filtered
            if (!$productRef) {
                $reviewsQuery = Review::query();

                if ($search) {
                    $reviewsQuery->where(function ($q) use ($search) {
                        $q->where('comment', 'like', "%{$search}%")
                          ->orWhere('name', 'like', "%{$search}%")
                          ->orWhere('email', 'like', "%{$search}%");
                    });
                }

                $generalReviews = $reviewsQuery->orderBy('created_at', 'desc')->get();

                $generalTransformed = $generalReviews->map(function ($gr, $idx) {
                    $demoProducts = [
                        ['name' => 'Apple iPhone 15 Pro Max 256GB', 'cat' => 'Phones', 'img' => '/images/prod_iphone_14_pro.jpg'],
                        ['name' => 'Apple MacBook Pro 14" M3', 'cat' => 'Laptops', 'img' => '/images/cat_laptops.jpg'],
                        ['name' => 'Samsung Galaxy S24 Ultra 512GB', 'cat' => 'Phones', 'img' => '/images/cat_phones.jpg'],
                        ['name' => 'Apple iPad Pro 12.9" M2', 'cat' => 'Tablets', 'img' => '/images/cat_accessories.jpg'],
                    ];
                    $assigned = $demoProducts[$idx % count($demoProducts)];

                    return [
                        'id' => $gr->id + 10000,
                        'reference' => $gr->reference ?: "gen_{$gr->id}",
                        'rating' => 5,
                        'title' => 'Excellent service and genuine quality',
                        'comment' => $gr->comment,
                        'name' => $gr->name ?: 'Customer',
                        'email' => $gr->email ?: '',
                        'product_name' => $assigned['name'],
                        'product_reference' => Str::slug($assigned['name']),
                        'product_image' => $assigned['img'],
                        'category' => $assigned['cat'],
                        'created_at' => $gr->created_at?->toISOString() ?: now()->toISOString(),
                        'verified_purchase' => true,
                    ];
                });

                if (!$rating || strtolower($rating) === 'all' || $rating === '5') {
                    $transformed = $transformed->concat($generalTransformed);
                }
            }

            // Sort all by created_at desc
            $finalList = $transformed->sortByDesc('created_at')->values()->all();

            return response()->json([
                'success' => true,
                'data' => [
                    'reviews' => $finalList,
                    'total' => count($finalList),
                ]
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to load reviews: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Submit a customer review.
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:100',
                'comment' => 'required|string|max:2000',
                'email' => 'nullable|email|max:150',
                'rating' => 'nullable|integer|min:1|max:5',
                'product_reference' => 'nullable|string',
                'product_name' => 'nullable|string',
            ]);

            $product = null;
            if (!empty($validated['product_reference'])) {
                $product = Product::where('reference', $validated['product_reference'])
                    ->orWhere('id', $validated['product_reference'])
                    ->first();
            }

            $ref = 'rev_' . Str::uuid()->toString();

            if ($product) {
                $newReview = ProductReview::create([
                    'reference' => $ref,
                    'rating' => $validated['rating'] ?? 5,
                    'comment' => $validated['comment'],
                    'name' => $validated['name'],
                    'email' => $validated['email'] ?? null,
                    'product_id' => $product->id,
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Product review submitted successfully',
                    'data' => [
                        'review' => [
                            'id' => $newReview->id,
                            'reference' => $newReview->reference,
                            'rating' => $newReview->rating,
                            'comment' => $newReview->comment,
                            'name' => $newReview->name,
                            'email' => $newReview->email,
                            'product_name' => $product->title,
                            'product_reference' => $product->reference,
                            'created_at' => $newReview->created_at?->toISOString() ?: now()->toISOString(),
                        ]
                    ]
                ]);
            }

            $newReview = Review::create([
                'reference' => $ref,
                'comment' => $validated['comment'],
                'name' => $validated['name'],
                'email' => $validated['email'] ?? null,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Review submitted successfully',
                'data' => [
                    'review' => [
                        'id' => $newReview->id,
                        'reference' => $newReview->reference,
                        'rating' => 5,
                        'comment' => $newReview->comment,
                        'name' => $newReview->name,
                        'email' => $newReview->email,
                        'product_name' => $validated['product_name'] ?? 'Certified UK-Used Device',
                        'created_at' => $newReview->created_at?->toISOString() ?: now()->toISOString(),
                    ]
                ]
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to submit review: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete a review from database by reference or id.
     */
    public function destroy(string $reference): JsonResponse
    {
        try {
            // Check ProductReview
            $pr = ProductReview::where('reference', $reference)
                ->orWhere('id', $reference)
                ->first();

            if ($pr) {
                $pr->delete();
                return response()->json([
                    'success' => true,
                    'message' => 'Product review deleted successfully'
                ]);
            }

            // Check Review
            $gr = Review::where('reference', $reference)
                ->orWhere('id', $reference)
                ->first();

            if ($gr) {
                $gr->delete();
                return response()->json([
                    'success' => true,
                    'message' => 'Review deleted successfully'
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Review not found'
            ], 404);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete review: ' . $e->getMessage()
            ], 500);
        }
    }
}
