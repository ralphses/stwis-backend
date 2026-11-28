<?php

namespace App\Services;

use App\Http\Payloads\GetProductsPayload;
use App\Models\Product;
use App\Models\User;
use App\Utils\CartItem;
use App\Utils\Utils;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ProductService
{

    protected MediaService $mediaService;
    protected ProductCategoryService $productCategoryService;

    public function __construct(MediaService $mediaService, ProductCategoryService $productCategoryService)
    {
        $this->mediaService = $mediaService;
        $this->productCategoryService = $productCategoryService;
    }

    public function getProducts(GetProductsPayload $payload, $partner = null): LengthAwarePaginator
    {
        $user = auth()->user();
        $isAdmin = $payload->isAdmin;

        // Start the base query with a condition for partner users
        $query = Product::query();

        if ($user->role === Utils::USER_ROLE_PARTNER) {
            $query->where('user_id', $user->id);
        }

        // If a specific partner is provided, retrieve the partner's user ID
        if ($partner) {
            $partnerUser = User::query()->where('reference', $partner)->first();
            if ($partnerUser) {
                $payload->userId = $partnerUser->id;
                // If admin and partner are specified, override the base query to filter by partner's user ID
                if ($isAdmin) {
                    $query->where('user_id', $payload->userId);
                }
            }
        }

        // Apply search functionality if provided
        if (!empty($payload->search)) {
            return $this->searchProducts($query, $payload->search);
        }

        // Apply additional filters to the query
        $filteredQuery = $this->filterProducts(
            $query,
            $payload->sort,
            $payload->status,
            $payload->category,
            $payload->subCategory,
            $payload->amountFrom,
            $payload->amountTo
        );

        // Return paginated results with query string retained
        return $filteredQuery->paginate(10)->withQueryString();
    }


    public function createProduct(array $data): Product
    {
        // Generate the product code
        $productCode = $this->generateProductCode($data['product_title']);

        // Get product categories
        list($categoryId, $subCategoryId) = $this->resolveCategories($data['product_category'], $data['product_sub_category']);

        // Build product data
        $productData = $this->buildProductData($data, $productCode, $categoryId, $subCategoryId);

        // Create the product
        return Product::query()->create($productData);
    }

    private function generateProductCode(string $productTitle): string
    {
        $prefix = strtoupper(str_replace(' ', '', $productTitle));
        $suffix = substr(Str::replace("-", "", Str::uuid()->toString()), 0, 7);

        return substr($prefix, 0, 3) . Str::upper($suffix);
    }

    private function buildProductData(array $data, string $productCode, int $categoryId, int $subCategoryId): array
    {
        $productData = [
            "title" => $data['product_title'],
            "code" => $productCode,
            "reference" => Str::uuid()->toString(),
            "user_id" => auth()->user()->id,
            "active" => true,
            "category_id" => $categoryId,
            "product_sub_category_id" => $subCategoryId,
            "current_rating" => 0.0,
            "description" => $data["product_description"],
            "quantity" => $data["product_quantity"],
            "price" => $data["product_price"],
            "minimum_bidding" => $data["minimum_bidding"],
            "bidding" => $data["for_bidding"] != 0,
            "featured" => $data["featured_product"] != 0,
            "state" => $data["product_state"],
            "main_image_url" => $this->mediaService->saveImage($data["product_cropped_image_data"], $productCode),
        ];

        if (isset($data["specification_name"]) && isset($data["specification_value"])) {
            $productData['specifications'] = $this->getSpecifications(
                $data["specification_name"],
                $data["specification_value"]
            );
        }
        return $productData;
    }

    public function getSpecifications(array $specificationNames, array $specificationValues, $product = false): bool|string
    {
        $specs = array_combine($specificationNames, $specificationValues);

        if ($product) {
            $productSpecifications = json_decode($product->specifications, true);
            $specs = array_merge($specs, $productSpecifications);
        }

        return json_encode($specs);
    }

    protected function searchProducts(Builder $query, string $search): LengthAwarePaginator
    {
        return $query->where('title', 'LIKE', "%$search%")
            ->orWhere('category', 'LIKE', "%$search%")
            ->paginate(10)->withQueryString();
    }

    protected function filterProducts(Builder $query, ?string $sort, ?bool $status, ?string $category, ?string $subCategory, ?float $amountFrom, ?float $amountTo): Builder
    {
        // Apply filters
        if ($status !== null) {
            $query = $query->where('active', $status);
        }

        if ($category) {

            $catId = $this->productCategoryService->getCategoryByRef($category)->id;
            $query = $query->where('category_id', $catId);
        }

        if ($subCategory) {

            $catId = $this->productCategoryService->getSubCategoryByRef($subCategory)->id;
            $query = $query->where('product_sub_category_id', $catId);
        }

        if ($amountFrom !== null) {
            $query = $query->where('price', ">=", $amountFrom);
        }

        if ($amountTo !== null) {
            $query = $query->where('price', "<=", $amountTo);
        }

        // Apply sorting if provided
        if ($sort && isset(Utils::PRODUCT_SORT[$sort])) {
            $query->orderBy(Utils::PRODUCT_SORT[$sort]);
        }

        return $query;
    }

    public function getProductByReference(mixed $reference): Product|bool
    {
        try {
            return Product::query()->where('reference', $reference)->firstOrFail();
        } catch (ModelNotFoundException $exception) {
            Log::error("Error fetching product via reference: " . $exception->getMessage());
            return false;
        }
    }

    private function resolveCategories(string $product_category_ref, string $product_sub_category_ref): array
    {
        $categoryId = $this->productCategoryService->getCategoryByRef($product_category_ref)->id;
        $subCategoryId = $this->productCategoryService->getSubCategoryByRef($product_sub_category_ref)->id;

        return array($categoryId, $subCategoryId);
    }

    public function getFeaturedProducts(int $quantity = 5): Collection
    {
        $featured = Product::query()
            ->where('active', true)
            ->where('featured', true)
            ->with(['category', 'subCategory'])
            ->orderBy('created_at', 'desc')
            ->take($quantity)
            ->get();

        if ($featured->isEmpty()) {
            $featured = Product::query()
                ->where('active', true)
                ->with(['category', 'subCategory'])
                ->orderBy('created_at', 'desc')
                ->take($quantity)
                ->get();
        }

        return $featured;
    }

    public function getLatestProducts(): Collection
    {
        return Product::query()
            ->where('active', true) // Only active products
            ->orderBy('created_at', 'desc') // Latest first
            ->take(10) // Limit to 10 products
            ->get();
    }

    public function getMostViewedProducts(): Collection
    {
        return Product::query()
            ->where('active', true) // Only active products
            ->orderBy('views', 'desc') // Highest views first
            ->take(6) // Limit to 6 products
            ->get();
    }

    public function getBestSellingProducts(int $quantity = 10): Collection
    {
        return Product::query()
            ->select('products.*')
            ->selectSub(function ($query) {
                $query->from('order_products')
                    ->selectRaw('COALESCE(SUM(quantity), 0)')
                    ->whereColumn('order_products.product_id', 'products.id');
            }, 'total_sold')
            ->where('products.active', true)
            ->orderByDesc('total_sold') // Highest sales first
            ->take($quantity) // Limit to 10 products
            ->get();

    }

    public function getFilteredProducts(array $filters, string $sortOrder, int $quantity): LengthAwarePaginator
    {
        return Product::query()
            ->when(!empty($filters['brands']), function ($query) use ($filters) {
                $query->whereIn('brand', $filters['brands']);
            })
            ->when(!empty($filters['ratings']), function ($query) use ($filters) {
                $query->whereIn('current_rating', $filters['ratings']);
            })
            ->when(isset($filters['price_min']), function ($query) use ($filters) {
                $query->where('price', '>=', $filters['price_min']);
            })
            ->when(isset($filters['price_max']), function ($query) use ($filters) {
                $query->where('price', '<=', $filters['price_max']);
            })
            ->when(!empty($filters['keyword']), function ($query) use ($filters) {
                $keyword = '%' . $filters['keyword'] . '%';
                $query->where(function ($query) use ($keyword) {
                    $query->where('title', 'LIKE', $keyword)
                        ->orWhere('description', 'LIKE', $keyword)
                        ->orWhereHas('category', function ($categoryQuery) use ($keyword) {
                            $categoryQuery->where('name', 'LIKE', $keyword);
                        }) ->orWhereHas('subCategory', function ($subcategoryQuery) use ($keyword) {
                            $subcategoryQuery->where('name', 'LIKE', $keyword);
                        });
                });
            })
            ->when($filters['for_bidding'] !== false, function ($query) use ($filters) {
                $query->where('bidding', $filters['for_bidding']);
            })
            ->when($filters['highest_views'], function ($query) use ($filters) {
                $query->orderBy('views', $filters['highest_views']);
            })
            ->when(!empty($filters['categories']), function ($query) use ($filters) {
                $query->whereHas('category', function ($categoryQuery) use ($filters) {
                    $categoryQuery->whereIn('reference', $filters['categories']);
                });
            })
            ->when(!empty($filters['category']), function ($query) use ($filters) {
                $cat = trim((string) $filters['category']);
                if (strtolower($cat) === 'deals') {
                    $query->where(function ($q) {
                        $q->where('bidding', true)
                          ->orWhere('featured', true)
                          ->orWhere('bidding_active', true);
                    });
                } else {
                    $catLower = strtolower($cat);
                    $query->where(function ($q) use ($cat, $catLower) {
                        $q->whereHas('category', function ($categoryQuery) use ($cat, $catLower) {
                            $categoryQuery->where('name', 'LIKE', "%{$cat}%")
                                          ->orWhere('reference', 'LIKE', "%{$cat}%");
                            if (str_contains($catLower, 'desktop')) {
                                $categoryQuery->orWhere('id', 3);
                            } elseif (str_contains($catLower, 'laptop')) {
                                $categoryQuery->orWhereIn('id', [2, 8]);
                            } elseif (str_contains($catLower, 'phone')) {
                                $categoryQuery->orWhereIn('id', [1, 5, 7]);
                            } elseif (str_contains($catLower, 'access')) {
                                $categoryQuery->orWhere('id', 4);
                            }
                        });

                        // Fallback title / brand keyword matching
                        if (str_contains($catLower, 'desktop')) {
                            $q->orWhere('title', 'LIKE', '%desktop%')
                              ->orWhere('title', 'LIKE', '%optiplex%')
                              ->orWhere('title', 'LIKE', '%elitedesk%')
                              ->orWhere('title', 'LIKE', '%imac%')
                              ->orWhere('title', 'LIKE', '%mac studio%')
                              ->orWhere('title', 'LIKE', '%prodesk%')
                              ->orWhere('category_id', 3);
                        } elseif (str_contains($catLower, 'laptop')) {
                            $q->orWhere('title', 'LIKE', '%laptop%')
                              ->orWhere('title', 'LIKE', '%macbook%')
                              ->orWhere('title', 'LIKE', '%thinkpad%')
                              ->orWhere('title', 'LIKE', '%xps%')
                              ->orWhereIn('category_id', [2, 8]);
                        } elseif (str_contains($catLower, 'phone')) {
                            $q->orWhere('title', 'LIKE', '%phone%')
                              ->orWhere('title', 'LIKE', '%iphone%')
                              ->orWhere('title', 'LIKE', '%galaxy%')
                              ->orWhere('title', 'LIKE', '%pixel%')
                              ->orWhereIn('category_id', [1, 5, 7]);
                        } elseif (str_contains($catLower, 'access')) {
                            $q->orWhere('title', 'LIKE', '%accessory%')
                              ->orWhere('title', 'LIKE', '%airpod%')
                              ->orWhere('title', 'LIKE', '%headphone%')
                              ->orWhere('title', 'LIKE', '%charger%')
                              ->orWhere('category_id', 4);
                        }
                    });
                }
            })
            ->when(!empty($filters['colors']), function ($query) use ($filters) {
                $query->whereJsonContains('colors', $filters['colors']);
            })
            ->where('active', true) // Ensure only active products are fetched
            ->with(['category', 'subCategory']) // Eager load related models
            ->orderBy('created_at', $sortOrder) // Sort by creation date
            ->paginate($quantity, ['*'])
            ->withQueryString();
    }


    public function getPopularBrands(): Collection
    {
        return Product::query()
            ->select('brand', DB::raw('COUNT(*) as product_count'))
            ->groupBy('brand')
            ->orderByDesc('product_count')
            ->limit(10)
            ->get();
    }


    public function getPopularColors()
    {
        // Retrieve all products with their colors and filter out null values for colors
        $colors = Product::query()
            ->whereNotNull('colors')
            ->pluck('colors') // Get the 'colors' field for each product
            ->flatten()
            ->unique(); // Flatten the array to get a single list of colors

        // Use the collection's countBy method to count occurrences of each color and sort by count in descending order
        return $colors->sortDesc()
            ->take(5); // Adjust the number of popular colors you need (5 here)
    }

    public function getSimilarProducts(Product $product)
    {
        // Fetch similar products from the same sub-category
        $similarProducts = $product->subCategory->products()
            ->where('id', '!=', $product->id) // Exclude the current product
            ->limit(5) // Use limit for SQL optimization
            ->get();

        $remainingCount = 5 - $similarProducts->count();

        // If we still need more products, fetch from the same category
        if ($remainingCount > 0) {
            $lessSimilarProducts = $product->category->products()
                ->where('id', '!=', $product->id) // Exclude the current product
                ->whereNotIn('id', $similarProducts->pluck('id')->toArray()) // Avoid duplicates
                ->limit($remainingCount)
                ->get();

            $similarProducts = $similarProducts->concat($lessSimilarProducts);
        }

        return $similarProducts;
    }

    public function getCartProducts(array $items): \Illuminate\Support\Collection
    {
        // Get all references from $items
        $productReferences = array_keys($items);

        // Fetch all active products with sufficient stock in one query
        $products = Product::query()->whereIn('reference', $productReferences)
            ->where('active', true)
            ->whereIn('reference', function ($query) use ($productReferences, $items) {
                // Filter products based on quantity required in $items
                $query->select('reference')
                    ->from('products')
                    ->whereIn('reference', $productReferences)
                    ->whereColumn('quantity', '>=', DB::raw('quantity'));
            })
            ->get();

        // Map the products to CartItem objects
        return $products->filter(function ($product) use ($items) {
            // Ensure the product's quantity is sufficient for the requested quantity
            return $product->quantity >= $items[$product->reference];
        })->map(function ($product) use ($items) {
            // Create a CartItem object for each filtered product
            return new CartItem($product, $items[$product->reference], $product->quantity);
        });
    }
}
