<?php

namespace App\Services;

use App\Events\ProductCategoryDeletedEvent;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductSubCategory;
use App\Utils\Utils;
use Exception;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ProductCategoryService
{

    protected MediaService $mediaService;

    public function __construct(MediaService $mediaService)
    {
        $this->mediaService = $mediaService;
    }

    public function getProductCategories(?string $search): LengthAwarePaginator
    {
        $query = ProductCategory::query()->where('status', Utils::STATUS_ACTIVE);

        if ($search && strlen($search) > 0) {
            $query->where(function ($query) use ($search) {
                $query->where('name', 'LIKE', "%$search%")
                    ->orWhere('description', $search)
                    ->orderBy('name');
            });
        }

        return $query->paginate(10)->withQueryString();
    }

    public function create(array $validatedData): bool
    {
        DB::beginTransaction();

        try {
            $productCategory = $this->createCategory($validatedData);

            if (!empty($validatedData['subcategories']['name'])) {
                $this->createSubcategories($validatedData['subcategories'], $productCategory);
            }

            DB::commit();
            return true;
        } catch (Exception $e) {
            Log::error("Failed to create product category: {$e->getMessage()}");
            DB::rollBack();
            return false;
        }
    }

    private function createCategory(array &$validatedData): ProductCategory
    {
        $attributes = [
            'reference' => Str::uuid(), // Generate a unique reference
            'name' => $validatedData['name'],
            'description' => $validatedData['description'],
        ];

        // Handle the image if provided
        list($validatedData, $attributes) = $this->handleTheImageIfProvided($validatedData, $attributes);

        return ProductCategory::query()->create($attributes);
    }

    private function createSubcategories(array $subcategories, ProductCategory $productCategory): void
    {
        $subcategoriesData = $this->prepareSubcategoriesForCreation($subcategories, $productCategory);
        $this->insertSubcategories($subcategoriesData);
    }

    private function prepareSubcategoriesForCreation(array $subcategories, ProductCategory $productCategory): array
    {
        $subcategoriesNames = $subcategories['name'];
        $subcategoriesDescriptions = $subcategories['description'];

        return array_map(function ($name, $index) use ($subcategoriesDescriptions, $productCategory) {
            return [
                'reference' => Str::uuid()->toString(),
                'product_category_id' => $productCategory->id,
                'name' => $name,
                'description' => $subcategoriesDescriptions[$index],
            ];
        }, $subcategoriesNames, array_keys($subcategoriesNames));
    }

    private function insertSubcategories(array $subcategoriesData): void
    {
        if (!empty($subcategoriesData)) {
            ProductSubCategory::query()->insert($subcategoriesData);
        }
    }


    public function getProductCategoriesForAddProduct(): array
    {
        return ProductCategory::query()
            ->where('status', Utils::STATUS_ACTIVE)
            ->select(['reference', 'name'])
            ->get()
            ->toArray();
    }

    public function getCategoryByRef(string $product_category_ref)
    {
        return ProductCategory::query()->where('reference', $product_category_ref)->first();

    }

    public function getSubCategoryByRef(string $product_sub_category_ref)
    {
        return ProductSubCategory::query()->where('reference', $product_sub_category_ref)->first();
    }

    public function update(array $validatedData, string $categoryReference): bool
    {
        DB::beginTransaction();

        try {
            $productCategory = $this->updateCategoryAttributes($validatedData, $categoryReference);
            $this->processSubcategories($validatedData['subcategories'] ?? [], $productCategory);

            DB::commit();
            return true;
        } catch (Exception $e) {
            Log::error("Failed to update product category: {$e->getMessage()}");
            DB::rollBack();
            return false;
        }
    }

    private function updateCategoryAttributes(array &$validatedData, string $categoryReference): ProductCategory
    {
        $attributes = [
            'name' => $validatedData['name'],
            'description' => $validatedData['description'],
        ];

        list($validatedData, $attributes) = $this->handleTheImageIfProvided($validatedData, $attributes);

        $productCategory = ProductCategory::query()
            ->where('reference', $categoryReference)
            ->firstOrFail();

        $productCategory->update($attributes);

        return $productCategory;
    }

    private function processSubcategories(array $subcategories, ProductCategory $productCategory): void
    {
        if ($this->noSubcategoriesProvided($subcategories)) {
            $this->deleteAllSubcategories($productCategory);
            return;
        }

        $subcategoriesData = $this->prepareSubcategoriesData($subcategories);
        $this->syncSubcategories($subcategoriesData, $productCategory);
    }

    private function noSubcategoriesProvided(array $subcategories): bool
    {
        return empty($subcategories['name'] ?? []);
    }

    private function deleteAllSubcategories(ProductCategory $productCategory): void
    {
        $productCategory->subCategories()->delete();
    }

    private function prepareSubcategoriesData(array $subcategories): array
    {
        $data = ['new' => [], 'existing' => []];

        foreach ($subcategories['name'] as $index => $name) {
            $description = $subcategories['description'][$index];
            $reference = $subcategories['reference'][$index] ?? null;

            if ($reference) {
                $data['existing'][] = [
                    'reference' => $reference,
                    'name' => $name,
                    'description' => $description,
                ];
            } else {
                $data['new'][] = [
                    'reference' => Str::uuid()->toString(),
                    'name' => $name,
                    'description' => $description,
                ];
            }
        }

        return $data;
    }

    private function syncSubcategories(array $subcategoriesData, ProductCategory $productCategory): void
    {
        $existingReferences = $this->updateExistingSubcategories($subcategoriesData['existing']);
        $this->insertNewSubcategories($subcategoriesData['new'], $productCategory);
        $this->deleteRemovedSubcategories($existingReferences, $productCategory);
    }

    private function updateExistingSubcategories(array $existingSubcategories): array
    {
        $references = [];

        foreach ($existingSubcategories as $subcategory) {
            ProductSubCategory::query()
                ->where('reference', $subcategory['reference'])
                ->update([
                    'name' => $subcategory['name'],
                    'description' => $subcategory['description'],
                ]);

            $references[] = $subcategory['reference'];
        }

        return $references;
    }

    private function insertNewSubcategories(array $newSubcategories, ProductCategory $productCategory): void
    {
        if (!empty($newSubcategories)) {
            foreach ($newSubcategories as &$subcategory) {
                $subcategory['product_category_id'] = $productCategory->id;
            }

            ProductSubCategory::query()->insert($newSubcategories);
        }
    }

    private function deleteRemovedSubcategories(array $existingReferences, ProductCategory $productCategory): void
    {
        $productCategory->subCategories()
            ->whereNotIn('reference', $existingReferences)
            ->delete();
    }



    /**
     * @param array $validatedData
     * @param array $attributes
     * @return array
     */
    public function handleTheImageIfProvided(array $validatedData, array $attributes): array
    {
        if (!empty($validatedData['image'])) {
            $imageUrl = $this->mediaService->saveImage(
                base64_encode(file_get_contents($validatedData['image'])),
                "categories"
            );
            $attributes['image'] = $imageUrl;
        }
        return array($validatedData, $attributes);
    }

    public function moveProductsToOthers(array $references, bool $isMain): void
    {
        // Determine whether we're working with main or subcategories
        $categoryModel = $isMain ? ProductCategory::class : ProductSubCategory::class;

        // Fetch or create the "Others" category (for main or subcategories)
        $others = $this->getOthersCategory($categoryModel, $isMain);

        // Fetch all categories by references in one query
        $categories = $isMain ? $categoryModel::query()
            ->whereIn('reference', $references)
            ->with('products', 'subCategories') // Make sure to load subcategories if it's a main category
            ->get() :
            $categoryModel::query()
                ->whereIn('reference', $references)
                ->with('products') // Make sure to load subcategories if it's a main category
                ->get();


        // Collect all product IDs from the categories that need to be moved
        $productIds = $categories->flatMap(fn($category) => $category->products->pluck('id'));


        // Update all products in a single query to set the category to "Others"
        $column = $isMain ? 'category_id' : 'product_sub_category_id';
        Product::query()->whereIn('id', $productIds)->update([$column => $others->id]);


        // If it's a main category, update all of its subcategories to point to "Others"
        if ($isMain) {
            $this->updateSubCategoriesToOthers($categories, $others);
        }

        // Delete the old categories or subcategories after moving the products
        $this->deleteOldCategories($categoryModel, $references);
    }

    /**
     * Update all subcategories of the main category to now use "Others" as the main category.
     *
     * @param Collection $categories
     * @param mixed $others
     * @return void
     */
    protected function updateSubCategoriesToOthers(Collection $categories, mixed $others): void
    {
        // Loop through all categories to update their subcategories
        foreach ($categories as $category) {
            foreach ($category->subcategories as $subcategory) {
                $subcategory->update(['product_category_id' => $others->id]);
            }
        }
    }

    /**
     * Delete the old categories or subcategories after moving the products
     *
     * @param string $categoryModel
     * @param array $references
     * @return void
     */
    protected function deleteOldCategories(string $categoryModel, array $references): void
    {
//        dd($references);
        // Delete the old categories or subcategories after moving the products
        try {
            $categoryModel::query()->whereIn('reference', $references)->delete();
        } catch (Exception $exception) {
            Log::error($exception->getMessage());
        }
    }

    /**
     * Get or create the "Others" category (for main or subcategories)
     *
     * @param string $categoryModel
     * @param bool $isMain
     * @return mixed
     */
    protected function getOthersCategory(string $categoryModel, bool $isMain): mixed
    {
        $attributes = [
            'reference' => Str::uuid()->toString(),
            'status' => Utils::STATUS_ACTIVE,
            'description' => "A general product category"
        ];

        if (!$isMain) {
            $others = ProductCategory::query()->where('name', "Others")->first();
            $attributes['product_category_id'] = $others->id;
        }
        return $categoryModel::query()->firstOrCreate(
            ['name' => 'Others'],
            $attributes
        );
    }

    public function getProductSubCategories(string $category): Collection
    {
        return ProductCategory::query()
            ->where('reference', $category)
            ->first()
            ->subCategories()
            ->select(['reference', 'name'])
            ->get();
    }

    public function getProductCategoriesAndSubCategories(): Collection
    {
        return ProductCategory::query()
            ->where('status', Utils::STATUS_ACTIVE)
            ->select(['id', 'name', 'reference', 'image'])
            ->take(4)
            ->with(['subCategories' => function ($query) {
                $query->take(2);
            }])->get();

    }

    public function getProductCategoriesAndProductCount(): Collection
    {
        return ProductCategory::query()
            ->where('status', Utils::STATUS_ACTIVE)
            ->select(['id', 'name', 'reference', 'image'])
            ->withCount('products') // Adds a 'products_count' attribute to the results
            ->get();

    }
}
