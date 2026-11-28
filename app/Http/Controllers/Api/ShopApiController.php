<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\ProductCategoryService;
use App\Services\ProductService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ShopApiController extends Controller
{
    protected ProductService $productService;
    protected ProductCategoryService $productCategoryService;

    public function __construct(ProductService $productService, ProductCategoryService $productCategoryService)
    {
        $this->productService = $productService;
        $this->productCategoryService = $productCategoryService;
    }

    /**
     * Get filtered catalog products, brands, and categories.
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $filters = [
                'brands' => (array) $request->get('brand', []),
                'ratings' => (array) $request->get('rating', []),
                'free_shipping' => $request->get('shipping') === 'free',
                'price_min' => $request->filled('min_price') ? (float) $request->get('min_price') : null,
                'price_max' => $request->filled('max_price') ? (float) $request->get('max_price') : null,
                'for_bidding' => $request->has('bidding') ? filter_var($request->get('bidding'), FILTER_VALIDATE_BOOLEAN) : false,
                'highest_views' => $request->get('views') === '1',
                'category' => $request->get('category'),
                'keyword' => $request->get('keyword'),
                'colors' => (array) $request->get('colors', []),
            ];

            $rawSort = strtolower((string) $request->get('sort', 'desc'));
            $sortOrder = in_array($rawSort, ['asc', 'desc']) ? $rawSort : 'desc';
            $quantity = min((int) $request->get('quantity', 16), 50);

            $filteredProducts = $this->productService->getFilteredProducts($filters, $sortOrder, $quantity);
            $categories = collect([
                [
                    'id' => 1,
                    'name' => 'Phones',
                    'reference' => 'Phones',
                    'products_count' => Product::where('active', true)->where(function ($q) {
                        $q->whereIn('category_id', [1, 5, 7])
                          ->orWhereHas('category', fn ($cq) => $cq->where('name', 'LIKE', '%phone%'))
                          ->orWhere('title', 'LIKE', '%phone%')
                          ->orWhere('title', 'LIKE', '%iphone%')
                          ->orWhere('title', 'LIKE', '%galaxy%')
                          ->orWhere('title', 'LIKE', '%pixel%');
                    })->count(),
                ],
                [
                    'id' => 2,
                    'name' => 'Laptops',
                    'reference' => 'Laptops',
                    'products_count' => Product::where('active', true)->where(function ($q) {
                        $q->whereIn('category_id', [2, 8])
                          ->orWhereHas('category', fn ($cq) => $cq->where('name', 'LIKE', '%laptop%'))
                          ->orWhere('title', 'LIKE', '%laptop%')
                          ->orWhere('title', 'LIKE', '%macbook%')
                          ->orWhere('title', 'LIKE', '%thinkpad%')
                          ->orWhere('title', 'LIKE', '%xps%');
                    })->count(),
                ],
                [
                    'id' => 3,
                    'name' => 'Desktops',
                    'reference' => 'Desktops',
                    'products_count' => Product::where('active', true)->where(function ($q) {
                        $q->where('category_id', 3)
                          ->orWhereHas('category', fn ($cq) => $cq->where('name', 'LIKE', '%desktop%'))
                          ->orWhere('title', 'LIKE', '%desktop%')
                          ->orWhere('title', 'LIKE', '%optiplex%')
                          ->orWhere('title', 'LIKE', '%elitedesk%')
                          ->orWhere('title', 'LIKE', '%imac%')
                          ->orWhere('title', 'LIKE', '%mac studio%')
                          ->orWhere('title', 'LIKE', '%prodesk%');
                    })->count(),
                ],
                [
                    'id' => 4,
                    'name' => 'Accessories',
                    'reference' => 'Accessories',
                    'products_count' => Product::where('active', true)->where(function ($q) {
                        $q->where('category_id', 4)
                          ->orWhereHas('category', fn ($cq) => $cq->where('name', 'LIKE', '%access%'))
                          ->orWhere('title', 'LIKE', '%accessory%')
                          ->orWhere('title', 'LIKE', '%airpod%')
                          ->orWhere('title', 'LIKE', '%headphone%')
                          ->orWhere('title', 'LIKE', '%charger%');
                    })->count(),
                ],
                [
                    'id' => 5,
                    'name' => 'Deals',
                    'reference' => 'Deals',
                    'products_count' => Product::where('active', true)->where(function ($q) {
                        $q->where('bidding', true)
                          ->orWhere('featured', true)
                          ->orWhere('bidding_active', true);
                    })->count(),
                ],
            ]);
            $brands = $this->productService->getPopularBrands();
            $colors = $this->productService->getPopularColors();
            $bestSellingProducts = $this->productService->getBestSellingProducts(5);

            return response()->json([
                'success' => true,
                'data' => [
                    'products' => $filteredProducts->items(),
                    'pagination' => [
                        'current_page' => $filteredProducts->currentPage(),
                        'last_page' => $filteredProducts->lastPage(),
                        'per_page' => $filteredProducts->perPage(),
                        'total' => $filteredProducts->total(),
                    ],
                    'categories' => $categories,
                    'brands' => $brands,
                    'colors' => $colors,
                    'best_selling' => $bestSellingProducts,
                    'filters' => $filters,
                ]
            ]);
        } catch (Exception $e) {
            Log::error("API Shop index error: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch catalog',
                'message' => 'Unable to load products.'
            ], 500);
        }
    }

    /**
     * Get single product details by reference.
     */
    public function product(string $reference): JsonResponse
    {
        try {
            $product = $this->productService->getProductByReference($reference);

            if (!$product) {
                return response()->json([
                    'success' => false,
                    'message' => 'Product not found'
                ], 404);
            }

            // Load relationships
            $product->load(['category', 'subCategory', 'reviews']);

            // Increment views
            $product->increment('views');

            // Similar products
            $similarProducts = $this->productService->getSimilarProducts($product);

            return response()->json([
                'success' => true,
                'data' => [
                    'product' => $product,
                    'similar_products' => $similarProducts,
                ]
            ]);
        } catch (Exception $e) {
            Log::error("API Product detail error: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to load product details',
                'message' => 'Unable to load product.'
            ], 500);
        }
    }

    /**
     * Get all categories and their sub-categories.
     */
    public function categories(): JsonResponse
    {
        try {
            $categories = $this->productCategoryService->getProductCategoriesAndSubCategories();

            return response()->json([
                'success' => true,
                'data' => $categories
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to load categories',
                'message' => 'Unable to load categories.'
            ], 500);
        }
    }

    /**
     * Get sub-categories for a given category reference.
     */
    public function subCategories(string $reference): JsonResponse
    {
        try {
            $category = $this->productCategoryService->getCategoryByRef($reference);
            if (!$category) {
                return response()->json([
                    'success' => false,
                    'message' => 'Category not found'
                ], 404);
            }

            $subCategories = $this->productCategoryService->getSubCategories($category->id);

            return response()->json([
                'success' => true,
                'data' => [
                    'category' => $category,
                    'sub_categories' => $subCategories
                ]
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to load subcategories',
                'message' => 'Unable to load subcategories.'
            ], 500);
        }
    }
}
