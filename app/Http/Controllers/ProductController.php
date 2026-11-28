<?php

namespace App\Http\Controllers;

use App\Http\Payloads\GetProductsPayload;
use App\Http\Requests\NewProductRequest;
use App\Models\Product;
use App\Services\MediaService;
use App\Services\ProductCategoryService;
use App\Services\ProductService;
use App\Utils\Utils;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
    protected ProductService $productService;
    protected MediaService $mediaService;
    protected ProductCategoryService $productCategoryService;

    /**
     * @param ProductService $productService
     * @param MediaService $mediaService
     * @param ProductCategoryService $productCategoryService
     */
    public function __construct(ProductService $productService,
                                MediaService $mediaService,
                                ProductCategoryService $productCategoryService)
    {
        $this->productService = $productService;
        $this->mediaService = $mediaService;
        $this->productCategoryService = $productCategoryService;
    }

    public function index(Request $request): Response|RedirectResponse
    {
        if ($request->user()->cannot('viewAll', Product::class)) {
            return back(403)->with('error', "You are not authorized to perform this action.");
        }

        $sorters = Utils::PRODUCT_SORT;


        $partner = $request->partner;
        $subcategory = $request->subcategory;
        $isAdmin = $request->user()->role === Utils::USER_ROLE_ADMIN || $request->user()->role === Utils::USER_ROLE_SUPER_ADMIN;
        $status = $request->input('status') !== null ? (bool)$request->input('status') : null;

        $amountTo = $request->input('amount_to') !== null ? (float)$request->input('amount_to') : null;
        $amountFrom = $request->input('amount_from') !== null ? (float)$request->input('amount_from') : null;
        $category = $request->input('category');

        $payLoad = new GetProductsPayload(
            $request->user()->id,
            $request->input('search'),
            $isAdmin,
            $request->sort ?? null,
            $status,
            $category,
            $subcategory,
            $amountFrom,
            $amountTo
        );

        $products = $this->productService->getProducts($payLoad, $partner);
        $categories = $this->productCategoryService->getProductCategoriesForAddProduct();


        return response()->view("dashboard.products.index", compact('products', 'sorters', 'categories'));
    }

    public function create(Request $request): Response|RedirectResponse
    {
        if ($request->user()->cannot('create', Product::class)) {
            return back(403)->with('error', "You are not authorized to perform this action.");
        }

        $categories = $this->productCategoryService->getProductCategoriesForAddProduct();
        $states = Utils::ALL_PRODUCT_STATES;
        return response()->view("dashboard.products.create", compact('states', 'categories'));
    }

    public function store(NewProductRequest $request): RedirectResponse
    {
        // Check if the current user is authorized to perform this action
        if ($request->user()->cannot('create', Product::class)) {
            return back(403)->with('error', "You are not authorized to perform this action.");
        }

        // Use the service to create the product
        $this->productService->createProduct($request->validated());

        return back()->with('success', "Product added successfully.");
    }

    public function edit(Request $request): Response|RedirectResponse
    {
        $categories = $this->productCategoryService->getProductCategoriesForAddProduct();
        $states = Utils::ALL_PRODUCT_STATES;

        $product = $this->productService->getProductByReference($request->reference);

        // Check if the current user is authorized to perform this action
        if ($request->user()->cannot('update', $product)) {
            return back(403)->with('error', "You are not authorized to perform this action.");
        }

        $specifications = $product->specifications;

        return $product ?
            response()->view("dashboard.products.update", compact('categories', 'product', 'specifications', 'states')) :
            back()->with('error', 'Invalid product passed');
    }

    public function show(Request $request): Response|RedirectResponse
    {
        try {

            $product = Product::query()->where('reference', $request->reference)->firstOrFail();

            // Check if the current user is authorized to perform this action
            if ($request->user()->cannot('view', $product)) {
                return back(403)->with('error', "You are not authorized to perform this action.");
            }

            $specs = $product->specifications;
            $biddings = $product->biddings()->paginate(10);

            $reviews = $this->getReviews($request->search, $product);

            $availableColors = implode(", ", $product->colors);
            $features = implode(", ", $product->features ?? []);
            $freeDeliveryStates = $product->free_delivery_all ? 'All' : implode(", ", $product->free_delivery_states);

            return response()->view('dashboard.products.show', compact(
                'product',
                'specs',
                'reviews',
                'biddings',
                'availableColors',
                'freeDeliveryStates',
                'features'
            ));

        } catch (ModelNotFoundException $exception) {
            Log::error("Error fetching product via reference: " . $exception->getMessage());
            return back()->with('error', 'Invalid request!');
        }
    }

    public function uploadImages(Request $request): RedirectResponse
    {
        // Validate the request
        $request->validate([
            'images' => 'required|array|min:1',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:5048' // Adjust max file size if needed
        ]);

        // Find the product by its code
        try {

            $product = Product::query()->where('reference', $request->reference)->firstOrFail();

            // Check if the current user is authorized to perform this action
            if ($request->user()->cannot('update', $product)) {
                return back(403)->with('error', "You are not authorized to perform this action.");
            }

            // Initialize an array to store other images URL
            $otherImagesUrl = json_decode($product->other_images);

            // Process each uploaded image
            foreach ($request->file('images') as $image) {
                // Convert image to base64
                $base64ImageData = base64_encode(file_get_contents($image));

                // Save the image
                $savedImageUrl = $this->mediaService->saveImage($base64ImageData, "products/$product->code");

                // Add the saved image URL to the other images array
                $otherImagesUrl[] = $savedImageUrl;
            }

            // Update the product's other images URL
            $product->other_images = json_encode($otherImagesUrl);
            $product->save();

            // Return a response
            return back()->with('success', 'Images uploaded successfully');
        } catch (ModelNotFoundException $exception) {
            Log::error("Error fetching product via reference: " . $exception->getMessage());
            return back()->with('error', 'Invalid request');
        }
    }

    public function update(Request $request): RedirectResponse
    {
        try {

            $product = Product::query()
                ->where('reference', $request->reference)
                ->firstOrFail();

            // Check if the current user is authorized to perform this action
            if ($request->user()->cannot('update', $product)) {
                return back(403)->with('error', "You are not authorized to perform this action.");
            }

            $data = [
                'title' => $request->input('product_title', $product->title),
                'category' => $request->input('product_category', $product->category),
                'description' => $request->input('product_description', $product->description),
                'price' => $request->input('product_price', $product->price),
                'bidding' => $request->input('for_bidding', $product->bidding),
                'minimum_bidding' => $request->input('minimum_bidding', $product->minimum_bidding),
            ];

            if ($request->has('product_cropped_image_data') && $request->file('product_cropped_image_data')) {
                $data['main_image_url'] = $this->mediaService->saveImage($request->input('product_cropped_image_data'), "products/$product->code");
            }

            if ($request->has('specification_name')) {
                $data['specifications'] = $this->productService->getSpecifications($request->input('specification_name'), $request->input('specification_value'), $product);
            }

            $product->update($data);

            return redirect()->route('dashboard.products')->with('success', 'Product updated successfully');
        } catch (ModelNotFoundException $exception) {
            Log::error("Error fetching product via reference: " . $exception->getMessage());
            return back()->with('error', 'Invalid product passed');
        }
    }

    public function status(Request $request): RedirectResponse
    {
        try {

            $product = Product::query()->where('reference', $request->reference)->firstOrFail();

            // Check if the current user is authorized to perform this action
            if ($request->user()->cannot('update', $product)) {
                return back(403)->with('error', "You are not authorized to perform this action.");
            }

            $product->update(['active' => !$product->active]);

            return back()->with('success', 'Product status changed successfully');

        } catch (ModelNotFoundException $exception) {
            Log::error("Error fetching product via reference: " . $exception->getMessage());
            return back()->with('error', 'Invalid Request');
        }
    }

    private function getReviews($search, Product $product)
    {

        if ($search) {
            return $this->resolveReviewSearch($search, $product);
        } else return $product->reviews()->paginate(10);
    }

    private function resolveReviewSearch(mixed $search, $product)
    {
        return $product->reviews()
            ->where('comment', 'LIKE', "%$search%")
            ->orWhere('name', 'LIKE', "%$search%")
            ->orWhere('email', 'LIKE', "%$search%")
            ->paginate(10)->withQueryString();
    }

    private function cleanSpecs(string $input): string
    {
        return mb_substr($input, 1, mb_strlen($input) - 2) ?: '';
    }
}
