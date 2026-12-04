<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductSubCategory;
use App\Models\User;
use App\Services\MediaService;
use Throwable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AdminProductApiController extends Controller
{
    public function __construct(private MediaService $mediaService)
    {
    }

    /**
     * List all products for admin inventory table.
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $query = Product::with(['category', 'subCategory'])->orderBy('created_at', 'desc');

            if (Auth::user()?->role === \App\Utils\Utils::USER_ROLE_PARTNER) {
                $query->where('user_id', Auth::id());
            }

            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('brand', 'like', "%{$search}%")
                      ->orWhere('model', 'like', "%{$search}%")
                      ->orWhere('reference', 'like', "%{$search}%");
                });
            }

            if ($request->filled('category') && $request->category !== 'All') {
                $categoryName = trim($request->category);
                $catLower = strtolower($categoryName);
                if ($catLower === 'deals') {
                    $query->where(function ($q) {
                        $q->where('bidding', true)
                          ->orWhere('featured', true)
                          ->orWhere('bidding_active', true);
                    });
                } else {
                    $query->where(function ($q) use ($categoryName, $catLower) {
                        $q->whereHas('category', function ($cq) use ($categoryName, $catLower) {
                            $cq->where('name', 'like', "%{$categoryName}%")
                               ->orWhere('reference', 'like', "%{$categoryName}%");
                            if (str_contains($catLower, 'desktop')) {
                                $cq->orWhere('id', 3);
                            } elseif (str_contains($catLower, 'laptop')) {
                                $cq->orWhereIn('id', [2, 8]);
                            } elseif (str_contains($catLower, 'phone')) {
                                $cq->orWhereIn('id', [1, 5, 7]);
                            } elseif (str_contains($catLower, 'access')) {
                                $cq->orWhere('id', 4);
                            }
                        });

                        if (str_contains($catLower, 'desktop')) {
                            $q->orWhere('category_id', 3)
                              ->orWhere('title', 'like', '%desktop%')
                              ->orWhere('title', 'like', '%optiplex%')
                              ->orWhere('title', 'like', '%elitedesk%')
                              ->orWhere('title', 'like', '%imac%')
                              ->orWhere('title', 'like', '%mac studio%');
                        } elseif (str_contains($catLower, 'laptop')) {
                            $q->orWhereIn('category_id', [2, 8])
                              ->orWhere('title', 'like', '%laptop%')
                              ->orWhere('title', 'like', '%macbook%')
                              ->orWhere('title', 'like', '%thinkpad%');
                        } elseif (str_contains($catLower, 'phone')) {
                            $q->orWhereIn('category_id', [1, 5, 7])
                              ->orWhere('title', 'like', '%phone%')
                              ->orWhere('title', 'like', '%iphone%')
                              ->orWhere('title', 'like', '%galaxy%')
                              ->orWhere('title', 'like', '%pixel%');
                        } elseif (str_contains($catLower, 'access')) {
                            $q->orWhere('category_id', 4)
                              ->orWhere('title', 'like', '%accessory%')
                              ->orWhere('title', 'like', '%airpod%')
                              ->orWhere('title', 'like', '%headphone%');
                        }
                    });
                }
            }

            $products = $query->get();

            return response()->json([
                'success' => true,
                'data' => [
                    'products' => $products,
                    'total' => $products->count(),
                ]
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch admin products.'
            ], 500);
        }
    }

    /**
     * Store a newly created product in database.
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'price' => 'required|numeric|min:0',
                'original_price' => 'nullable|numeric|min:0',
                'quantity' => 'nullable|integer|min:0',
                'category' => 'nullable|string',
                'category_id' => 'nullable|integer',
                'grade' => 'nullable|string|max:255',
                // Uploaded images arrive as compressed base64 data URLs from the shared frontend editor.
                'main_image_url' => 'nullable|string|max:1000000',
                'images' => 'nullable|array|max:10',
                'images.*' => 'nullable|string|max:1000000',
                'specifications' => 'nullable',
                'featured' => 'nullable|boolean',
                'is_deal' => 'nullable|boolean',
                'description' => 'required|string|max:500',
                'included_items' => 'required|string|max:2000',
            ]);

            // Determine admin user ID
            $userId = Auth::id();
            if (!$userId) {
                $adminUser = User::where('role', 'Admin')->orWhere('role', 'Super Admin')->first();
                $userId = $adminUser ? $adminUser->id : 1;
            }

            // Resolve category & sub-category
            $categoryName = $validated['category'] ?? 'General';
            $categoryId = $validated['category_id'] ?? null;
            if (!$categoryId && $categoryName) {
                $cat = ProductCategory::firstOrCreate(
                    ['name' => $categoryName],
                    [
                        'reference' => Str::uuid()->toString(),
                        'status' => 'ACTIVE',
                        'description' => "Category for {$categoryName}",
                        'image' => 'assets/app/imgs/misc/cate.webp',
                    ]
                );
                $categoryId = $cat->id;
            }

            if (!$categoryId) {
                $firstCat = ProductCategory::first();
                $categoryId = $firstCat ? $firstCat->id : 1;
            }

            // Resolve sub-category
            $subCategory = ProductSubCategory::where('product_category_id', $categoryId)->first();
            if (!$subCategory) {
                $subCategory = ProductSubCategory::create([
                    'product_category_id' => $categoryId,
                    'name' => $categoryName,
                    'reference' => Str::uuid()->toString(),
                    'status' => 'ACTIVE',
                    'description' => "Subcategory for {$categoryName}",
                ]);
            }
            $subCategoryId = $subCategory->id;

            // Generate brand and model
            $title = $validated['title'];
            $brand = 'Apple';
            $lowerTitle = strtolower($title);
            if (str_contains($lowerTitle, 'samsung')) $brand = 'Samsung';
            elseif (str_contains($lowerTitle, 'dell')) $brand = 'Dell';
            elseif (str_contains($lowerTitle, 'hp')) $brand = 'HP';
            elseif (str_contains($lowerTitle, 'lenovo')) $brand = 'Lenovo';
            elseif (str_contains($lowerTitle, 'google') || str_contains($lowerTitle, 'pixel')) $brand = 'Google';
            elseif (str_contains($lowerTitle, 'macbook') || str_contains($lowerTitle, 'iphone') || str_contains($lowerTitle, 'ipad')) $brand = 'Apple';

            $slug = Str::slug($title);
            $reference = $slug . '-' . Str::lower(Str::random(6));

            $specs = $validated['specifications'] ?? [];
            if (is_string($specs)) {
                $specs = ['specifications' => $specs];
            }

            $isFeatured = filter_var($validated['featured'] ?? false, FILTER_VALIDATE_BOOLEAN);
            $isDeal = filter_var($validated['is_deal'] ?? false, FILTER_VALIDATE_BOOLEAN);

            if ($isFeatured) {
                // Ensure strictly maximum 5 featured products exist at a time
                $featuredCount = Product::where('featured', true)->count();
                if ($featuredCount >= 5) {
                    $toUnfeature = Product::where('featured', true)
                        ->orderBy('created_at', 'asc')
                        ->take($featuredCount - 4)
                        ->get();
                    foreach ($toUnfeature as $old) {
                        $old->update(['featured' => false]);
                    }
                }
            }

            // Process multiple images array
            $rawImages = $validated['images'] ?? ($request->input('other_images', []));
            $cleanImages = [];
            if (is_array($rawImages)) {
                foreach ($rawImages as $index => $img) {
                    if (is_string($img) && !empty($img)) {
                        $cleanImages[] = $this->persistImageReference($img, "products/{$reference}-{$index}");
                    } elseif (is_array($img) && !empty($img['image_url'])) {
                        $cleanImages[] = $this->persistImageReference(
                            $img['image_url'],
                            "products/{$reference}-{$index}"
                        );
                    }
                }
            }

            $mainImage = $validated['main_image_url'] ?? null;
            if (is_string($mainImage) && str_starts_with($mainImage, 'data:image/')) {
                $mainImage = $this->mediaService->saveImage($mainImage, "products/{$reference}-main");
            }

            $product = Product::create([
                'reference' => $reference,
                'title' => $title,
                'brand' => $brand,
                'model' => Str::words($title, 2, ''),
                'user_id' => $userId,
                'category_id' => $categoryId,
                'product_sub_category_id' => $subCategoryId,
                'code' => strtoupper(Str::random(6)),
                'active' => true,
                'current_rating' => 5.0,
                'description' => trim($validated['description']),
                'included_items' => trim($validated['included_items']),
                'quantity' => $validated['quantity'] ?? 10,
                'views' => 1,
                'price' => $validated['price'],
                'minimum_bidding' => $validated['original_price'] ?? 0,
                'bidding' => $isDeal,
                'bidding_active' => $isDeal,
                'state' => $validated['grade'] ?? 'Used',
                'featured' => $isFeatured,
                'free_delivery_all' => false,
                'main_image_url' => !empty($mainImage) ? $mainImage : '/images/prod_iphone_14_pro.jpg',
                'colors' => ['Default'],
                'features' => ['Verified Grade A', 'Full Warranty', 'Express Delivery'],
                'free_delivery_states' => [],
                'other_images' => $cleanImages,
                'specifications' => $specs,
            ]);

            return response()->json([
                'success' => true,
                'message' => "Device \"{$product->title}\" added to catalog successfully",
                'data' => [
                    'product' => $product->load(['category', 'subCategory'])
                ]
            ], 201);
        } catch (Throwable $e) {
            \Illuminate\Support\Facades\Log::error("Product store error: " . $e->getMessage() . "\n" . $e->getTraceAsString());
            return response()->json([
                'success' => false,
                'message' => 'Failed to save product.'
            ], 500);
        }
    }

    private function persistImageReference(string $image, string $uniqueCode): string
    {
        if (str_starts_with($image, 'data:image/')) {
            return $this->mediaService->saveImage($image, $uniqueCode);
        }

        return $image;
    }

    /**
     * Update an existing product.
     */
    public function update(Request $request, string $reference): JsonResponse
    {
        try {
            $product = Product::where('reference', $reference)->orWhere('id', $reference)->first();
            if (!$product) {
                return response()->json(['success' => false, 'message' => 'Product not found'], 404);
            }

            if (Auth::user()?->role === \App\Utils\Utils::USER_ROLE_PARTNER
                && (int) $product->user_id !== (int) Auth::id()) {
                return response()->json(['success' => false, 'message' => 'You can only update your own products.'], 403);
            }

            $data = $request->only([
                'title', 'price', 'quantity', 'active', 'main_image_url',
                'other_images', 'specifications', 'description', 'included_items', 'state'
            ]);

            if ($request->has('description')) {
                $request->validate(['description' => 'required|string|max:500']);
                $data['description'] = trim((string) $request->input('description'));
            }
            if ($request->has('included_items')) {
                $request->validate(['included_items' => 'required|string|max:2000']);
                $data['included_items'] = trim((string) $request->input('included_items'));
            }

            if ($request->has('grade')) {
                $data['state'] = $request->input('grade');
            }

            if ($request->has('featured')) {
                $isFeatured = filter_var($request->input('featured'), FILTER_VALIDATE_BOOLEAN);
                $data['featured'] = $isFeatured;
                if ($isFeatured) {
                    // Ensure strictly maximum 5 featured products exist at a time
                    $featuredCount = Product::where('featured', true)->where('id', '!=', $product->id)->count();
                    if ($featuredCount >= 5) {
                        $toUnfeature = Product::where('featured', true)
                            ->where('id', '!=', $product->id)
                            ->orderBy('created_at', 'asc')
                            ->take($featuredCount - 4)
                            ->get();
                        foreach ($toUnfeature as $old) {
                            $old->update(['featured' => false]);
                        }
                    }
                }
            }

            if ($request->filled('title')) {
                $data['title'] = $request->title;
            }
            if ($request->has('images') || $request->has('other_images')) {
                $rawImages = $request->input('images') ?? $request->input('other_images');
                $cleanImages = [];
                if (is_array($rawImages)) {
                    foreach ($rawImages as $index => $img) {
                        if (is_string($img) && !empty($img)) {
                            $cleanImages[] = $this->persistImageReference(
                                $img,
                                "products/{$product->reference}-{$index}"
                            );
                        } elseif (is_array($img) && !empty($img['image_url'])) {
                            $cleanImages[] = $this->persistImageReference(
                                $img['image_url'],
                                "products/{$product->reference}-{$index}"
                            );
                        }
                    }
                }
                $data['other_images'] = $cleanImages;
            }

            if (isset($data['main_image_url'])
                && is_string($data['main_image_url'])
                && str_starts_with($data['main_image_url'], 'data:image/')) {
                $data['main_image_url'] = $this->mediaService->saveImage(
                    $data['main_image_url'],
                    "products/{$product->reference}-main"
                );
            }
            if ($request->has('specifications') && is_string($request->specifications)) {
                $data['specifications'] = ['specifications' => $request->specifications];
            }
            if ($request->has('is_deal')) {
                $isDeal = filter_var($request->is_deal, FILTER_VALIDATE_BOOLEAN);
                $data['bidding'] = $isDeal;
                $data['bidding_active'] = $isDeal;
            }
            if ($request->has('original_price')) {
                $data['minimum_bidding'] = (float) $request->original_price;
            }
            if ($request->filled('category_id')) {
                $data['category_id'] = (int) $request->category_id;
            } elseif ($request->filled('category')) {
                $catName = trim((string) $request->category);
                $cat = ProductCategory::firstOrCreate(
                    ['name' => $catName],
                    [
                        'reference' => Str::slug($catName),
                        'status' => 'ACTIVE',
                        'description' => "Category for {$catName}",
                        'image' => 'assets/app/imgs/misc/cate.webp',
                    ]
                );
                $data['category_id'] = $cat->id;
            }

            $product->update($data);

            return response()->json([
                'success' => true,
                'message' => 'Product updated successfully',
                'data' => [
                    'product' => $product->fresh()->load(['category', 'subCategory'])
                ]
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update product.'
            ], 500);
        }
    }

    /**
     * Delete a product.
     */
    public function destroy(string $reference): JsonResponse
    {
        try {
            $product = Product::where('reference', $reference)->orWhere('id', $reference)->first();
            if (!$product) {
                return response()->json(['success' => false, 'message' => 'Product not found'], 404);
            }

            $product->delete();

            return response()->json([
                'success' => true,
                'message' => 'Product deleted successfully'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete product.'
            ], 500);
        }
    }
}
