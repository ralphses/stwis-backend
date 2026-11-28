<?php

namespace App\Http\Controllers;

use App\Services\GeneralSettingsService;
use App\Services\OrderService;
use App\Services\ProductCategoryService;
use App\Services\ProductService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class SiteController extends Controller
{
    protected ProductCategoryService $productCategoryService;
    protected GeneralSettingsService $generalSettingsService;
    protected OrderService $orderService;
    protected ProductService $productService;

    public function __construct(ProductCategoryService $productCategoryService,
                                GeneralSettingsService $generalSettingsService,
                                OrderService $orderService,
                                ProductService $productService)
    {
        $this->productCategoryService = $productCategoryService;
        $this->generalSettingsService = $generalSettingsService;
        $this->orderService = $orderService;
        $this->productService = $productService;
    }

    public function home(Request $request): Response
    {
        // Get Hero sections
        list($all, $minor1, $minor2) = $this->generalSettingsService->getHeroSections();

        //Get product categories and sub categories
        $categories = $this->productCategoryService->getProductCategoriesAndSubCategories();

        //Get best-selling products
        $bestSellingProducts = $this->productService->getBestSellingProducts();

        // Get newest products
        $newestProducts = $this->productService->getLatestProducts();

        // Get most viewed products
        $mostViewedProducts = $this->productService->getMostViewedProducts();

        $pageProps = [
            'heroSectionSettings' => $all,
            'minor1' => $minor1,
            'minor2' => $minor2,
            'categories' => $categories,
            'bestSellingProducts' => $bestSellingProducts,
            'newestProducts' => $newestProducts,
            'mostViewedProducts' => $mostViewedProducts,
        ];

        return response()->view('home', $pageProps);
    }
}
