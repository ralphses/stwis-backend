<?php

namespace App\Http\Controllers;

use App\Http\Requests\NewProductCategoryRequest;
use App\Http\Requests\UpdateProductCategoryRequest;
use App\Services\ProductCategoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ProductCategoryController extends Controller
{
    protected ProductCategoryService $productCategoryService;

    public function __construct(ProductCategoryService $productCategoryService)
    {
        $this->productCategoryService = $productCategoryService;
    }


    public function index(Request $request): Response
    {
        $search = $request->input('search');
        $categories = $this->productCategoryService->getProductCategories($search);
        return response()->view('dashboard.products.category.main.index', compact('categories'));
    }

    public function store(NewProductCategoryRequest $request): RedirectResponse
    {
        $validatedData = $request->validated();

        $image = ($request->hasFile('image')) ? $request->file('image') : false;
        $validatedData['image'] = $image;

        $inserted = $this->productCategoryService->create($validatedData);

        return $inserted ?
            response()->redirectToRoute('dashboard.products.category') :
            back()->withInput()->with('error', 'Something went wrong!');
    }

    public function show(Request $request): Response|RedirectResponse
    {
        $reference = $request->reference;

        if (!$reference) {
            return back()->with('error', 'Invalid request!');
        }

        $category = $this->productCategoryService->getCategoryByRef($reference);

        return $category ?
            response()->view('dashboard.products.category.main.show', compact('category')):
            back()->with('error', 'Invalid request!');
    }

    public function edit(Request $request): RedirectResponse|Response {
        $reference = $request->reference;

        if (!$reference) {
            return back()->with('error', 'Invalid request!');
        }

        $category = $this->productCategoryService->getCategoryByRef($reference);
        return $category ?
            response()->view('dashboard.products.category.main.edit', compact('category')) :
            back()->with('error', 'Invalid request!');
    }

    public function update(UpdateProductCategoryRequest $request)
    {
        $validatedData = $request->validated();
        $reference = $request->reference;

        $image = ($request->hasFile('image')) ? $request->file('image') : false;
        $validatedData['image'] = $image;

        $inserted = $this->productCategoryService->update($validatedData, $reference);

        return $inserted ?
            back()->with('success', 'Product category updated successfully!') :
            back()->withInput()->with('error', 'Something went wrong!');
    }

    public function subCategories(Request $request): JsonResponse
    {
        $category = $request->categoryReference;

        if (!$category) {
            return response()->json(['error' => "Invalid Request!"], 404);
        }

        $subCategories = $this->productCategoryService->getProductSubCategories($category);

        return response()->json($subCategories);
    }
}
