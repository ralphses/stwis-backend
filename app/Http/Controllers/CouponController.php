<?php

namespace App\Http\Controllers;

use App\Http\Requests\NewCouponRequest;
use App\Http\Requests\UpdateCouponStatusRequest;
use App\Services\CartService;
use App\Services\CouponCodeService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;

class CouponController extends Controller
{

    protected CouponCodeService $couponCodeService;
    protected CartService $cartService;

    public function __construct(CouponCodeService $couponCodeService, CartService $cartService){
        $this->couponCodeService = $couponCodeService;
        $this->cartService = $cartService;
    }

    public function index(Request $request): Response
    {
        $search = $request->input('search');
        $coupons = $this->couponCodeService->getAllCoupons($search);

        return response()->view("dashboard.coupons.index", compact('coupons'));
    }

    public function status(UpdateCouponStatusRequest $request, string $reference): RedirectResponse
    {
        $status = $request->status;

        $statusChanged = $this->couponCodeService->changeStatus($reference, $status);

        return back()->with(
            $statusChanged ? 'success' : 'error',
            $statusChanged
                ? "Coupon has been updated successfully."
                : "Unable to update coupon status."
        );
    }

    public function store(NewCouponRequest $request): RedirectResponse
    {
        $this->couponCodeService->create($request->validated());

        return redirect()->route('dashboard.coupons')
            ->with('success', 'Coupon created successfully!');
    }

    public function apply(Request $request) : RedirectResponse
    {
        try {
            $request->validate([
                'coupon_code' => 'required|exists:coupons,code',
            ]);

            $code = $request->get('coupon_code');
            $rate = $this->couponCodeService->validate($code);
            $this->cartService->applyCoupon(auth()->user()->id, $rate, $code);

            return back()->with('success', 'Coupon applied successfully!');

        }catch (Exception $exception){
            Log::error("Error applying coupon: " . $exception->getMessage());
            return back()->with('error', 'Invalid coupon code!');
        }
    }
}
