<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\NewsletterSubscriber;
use App\Services\GeneralSettingsService;
use App\Services\OrderService;
use App\Services\ProductCategoryService;
use App\Services\ProductService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SiteApiController extends Controller
{
    protected ProductCategoryService $productCategoryService;
    protected GeneralSettingsService $generalSettingsService;
    protected OrderService $orderService;
    protected ProductService $productService;

    public function __construct(
        ProductCategoryService $productCategoryService,
        GeneralSettingsService $generalSettingsService,
        OrderService $orderService,
        ProductService $productService
    ) {
        $this->productCategoryService = $productCategoryService;
        $this->generalSettingsService = $generalSettingsService;
        $this->orderService = $orderService;
        $this->productService = $productService;
    }

    /**
     * Get home page storefront data: hero banners, categories, featured/bestseller/new products.
     */
    public function home(): JsonResponse
    {
        try {
            // Get Hero sections
            list($all, $minor1, $minor2) = $this->generalSettingsService->getHeroSections();

            // Product categories and subcategories
            $categories = $this->productCategoryService->getProductCategoriesAndSubCategories();

            // Best-selling products
            $bestSellingProducts = $this->productService->getBestSellingProducts(8);

            // Latest products
            $newestProducts = $this->productService->getLatestProducts();

            // Most viewed products
            $mostViewedProducts = $this->productService->getMostViewedProducts();

            // Featured products (strictly limited to 5 at a time)
            $featuredProducts = $this->productService->getFeaturedProducts(5);

            return response()->json([
                'success' => true,
                'data' => [
                    'hero' => [
                        'main' => $all,
                        'minor1' => $minor1,
                        'minor2' => $minor2,
                    ],
                    'categories' => $categories,
                    'featuredProducts' => $featuredProducts,
                    'bestSellingProducts' => $bestSellingProducts,
                    'newestProducts' => $newestProducts,
                    'mostViewedProducts' => $mostViewedProducts,
                ]
            ]);
        } catch (Exception $e) {
            Log::error("API home error: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to load home page data',
                'message' => 'Unable to load site data.'
            ], 500);
        }
    }

    /**
     * Newsletter subscription.
     */
    public function newsletter(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => 'required|email|max:255'
        ]);

        try {
            $subscriber = NewsletterSubscriber::firstOrCreate([
                'email' => strtolower(trim($validated['email']))
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Thank you for subscribing to our newsletter!',
                'data' => $subscriber
            ]);
        } catch (Exception $e) {
            Log::error("Newsletter error: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to subscribe. Please try again.'
            ], 500);
        }
    }
}
