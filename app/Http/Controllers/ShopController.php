<?php

namespace App\Http\Controllers;

use App\Services\ProductCategoryService;
use App\Services\ProductService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;

class ShopController extends Controller
{
    protected ProductService $productService;
    protected ProductCategoryService $productCategoryService;

    public function __construct(ProductService $productService, ProductCategoryService $productCategoryService) {
        $this->productService = $productService;
        $this->productCategoryService = $productCategoryService;
    }

    public function index(Request $request): RedirectResponse|Response
    {
        try {
            // Extract filters and other parameters from the request
            $filters = [
                'brands' => $request->get('brand', []),
                'ratings' => $request->get('rating', []),
                'free_shipping' => $this->resolveShipping($request->get('shipping')),
                'price_min' => $request->get('min_price'),
                'price_max' => $request->get('max_price'),
                'for_bidding' => boolval($request->get('bidding') ?? false),
                'highest_views' => $request->get('views') == '1' ? 'desc' : 'asc',
                'categories' => $request->get('category'),
                'keyword' => $request->get('keyword'),
                'colors' => $request->get('colors', []),
            ];


            // Sort order (default is descending)
            $sortOrder = $request->get('sort', 'desc');

            // Quantity per page (maximum limit of 30)
            $quantity = min((int)$request->get('quantity', 16), 30);

            // Apply filters, sorting, and pagination
            $filteredProducts = $this->productService->getFilteredProducts($filters, $sortOrder, $quantity);

            // Get product categories with product count
            $categories = $this->productCategoryService->getProductCategoriesAndProductCount();

            // Get popular brands
            $brands = $this->productService->getPopularBrands();

            // Get popular colors
            $colors = $this->productService->getPopularColors();

            // Get best-selling products
            $bestSellingProducts = $this->productService->getBestSellingProducts(5);

            $pageProps = [
                'categories' => $categories,
                'products' => $filteredProducts,
                'filters' => $filters,
                'sortOrder' => $sortOrder,
                'quantity' => $quantity,
                'brands' => $brands,
                'colors' => $colors,
                'bestSellingProducts' => $bestSellingProducts,
            ];

            return response()->view('shop', $pageProps);
        } catch (Exception $e) {
            Log::error("Failed to load shop page: {$e->getMessage()}");
            return back()->with('error');
        }


    }

    public function product(Request $request): Response|RedirectResponse
    {
        $productReference = $request->productReference;
        $product = $this->productService->getProductByReference($productReference);

       if($product) {
           // Fetch similar products excluding the current one
           $similarProducts = $this->productService->getSimilarProducts($product);

           return response()->view('item', [
               'product' => $product,
               'similarProducts' => $similarProducts,
           ]);
       }
       else
           return back()->with('error', 'Product not found');
    }


    private function resolveShipping(mixed $method): bool
    {
        return $method == 'paid';
    }


}
