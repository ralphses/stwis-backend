<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductReviewRequest;
use App\Http\Requests\UpdateProductReviewRequest;
use App\Models\Product;
use App\Models\ProductReview;
use App\Services\ProductReviewService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductReviewController extends Controller
{
    protected ProductReviewService  $productReviewService;

    public function __construct(ProductReviewService $productReviewService) {
        $this->productReviewService = $productReviewService;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductReviewRequest $request): RedirectResponse
    {
        $validatedData = $request->validated();
        $productReference = $request->get("reference");
        $created = $this->productReviewService->addReview($validatedData, $productReference);

        return $created ?
            back()->with('success', 'Review submitted successfully') :
            back()->with('error', 'Something went wrong');
    }

    /**
     * Display the specified resource.
     */
    public function show(ProductReview $productReview)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ProductReview $productReview)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductReviewRequest $request, ProductReview $productReview)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request): RedirectResponse
    {
        try {
            $review = ProductReview::query()->where('reference', $request->reference)->firstOrFail();

            ProductReview::destroy($review->id);
            return back()->with('success', "Review deleted successfully");

        }catch (ModelNotFoundException $exception) {
            return back()->with('error', "Invalid Request");
        }
    }
}
