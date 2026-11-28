<?php

namespace App\Http\Controllers;

use App\Services\ReviewService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ReviewController extends Controller
{
    protected ReviewService $reviewService;

    public function __construct(ReviewService $reviewService) {
        $this->reviewService = $reviewService;
    }

    public function index(Request $request): Response
    {
        $search = $request->input('search');
        $reviews = $this->reviewService->getAllReviews($search);

        return response()->view("dashboard.reviews.index", compact('reviews'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        $referenceId = $request->reference;

        $delete = $this->reviewService->delete($referenceId);

        return back()->with(
            $delete ? 'success' : 'error',
            $delete
                ? "Review has been deleted successfully."
                : "Invalid Request."
        );
    }

}
