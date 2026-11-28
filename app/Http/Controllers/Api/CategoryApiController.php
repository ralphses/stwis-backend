<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ProductCategory;
use App\Models\ProductSubCategory;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryApiController extends Controller
{
    /**
     * List all categories with nested subcategories.
     */
    public function index(): JsonResponse
    {
        try {
            $categories = ProductCategory::with(['subCategories'])
                ->withCount('products')
                ->orderBy('name', 'asc')
                ->get();

            return response()->json([
                'success' => true,
                'data' => [
                    'categories' => $categories
                ]
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to load categories: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Create a new category with optional initial subcategories.
     */
    public function storeCategory(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
            ]);

            $ref = Str::slug($request->name) . '-' . Str::random(5);
            $category = ProductCategory::create([
                'reference' => $ref,
                'name' => $request->name,
                'description' => $request->description ?? "Category for {$request->name}",
                'status' => 'ACTIVE',
                'image' => 'assets/app/imgs/misc/cate.webp',
            ]);

            // If subcategories were provided (array or comma-separated string)
            if ($request->filled('subcategories')) {
                $subs = is_array($request->subcategories) 
                    ? $request->subcategories 
                    : array_map('trim', explode(',', (string) $request->subcategories));

                foreach ($subs as $subName) {
                    if (!empty($subName)) {
                        ProductSubCategory::create([
                            'reference' => Str::uuid()->toString(),
                            'product_category_id' => $category->id,
                            'name' => $subName,
                            'description' => "Subcategory {$subName} for {$category->name}",
                            'status' => 'ACTIVE',
                        ]);
                    }
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Category created successfully',
                'data' => [
                    'category' => $category->fresh()->load('subCategories')
                ]
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create category: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Add a subcategory under an existing category.
     */
    public function storeSubcategory(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'category_id' => 'required',
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
            ]);

            $category = is_numeric($request->category_id)
                ? ProductCategory::find($request->category_id)
                : ProductCategory::where('reference', $request->category_id)->first();

            if (!$category) {
                return response()->json([
                    'success' => false,
                    'message' => 'Parent category not found'
                ], 404);
            }

            $subcategory = ProductSubCategory::create([
                'reference' => Str::uuid()->toString(),
                'product_category_id' => $category->id,
                'name' => $request->name,
                'description' => $request->description ?? "Subcategory {$request->name} for {$category->name}",
                'status' => 'ACTIVE',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Subcategory added successfully',
                'data' => [
                    'subcategory' => $subcategory,
                    'category' => $category->load('subCategories')
                ]
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to add subcategory: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete a category.
     */
    public function deleteCategory(string $reference): JsonResponse
    {
        try {
            $category = is_numeric($reference)
                ? ProductCategory::find($reference)
                : ProductCategory::where('reference', $reference)->first();

            if (!$category) {
                return response()->json(['success' => false, 'message' => 'Category not found'], 404);
            }

            $category->subCategories()->delete();
            $category->delete();

            return response()->json([
                'success' => true,
                'message' => 'Category and its subcategories deleted successfully'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete category: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete a subcategory.
     */
    public function deleteSubcategory(string $reference): JsonResponse
    {
        try {
            $sub = is_numeric($reference)
                ? ProductSubCategory::find($reference)
                : ProductSubCategory::where('reference', $reference)->first();

            if (!$sub) {
                return response()->json(['success' => false, 'message' => 'Subcategory not found'], 404);
            }

            $sub->delete();

            return response()->json([
                'success' => true,
                'message' => 'Subcategory deleted successfully'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete subcategory: ' . $e->getMessage()
            ], 500);
        }
    }
}
