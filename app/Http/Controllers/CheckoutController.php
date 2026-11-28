<?php

namespace App\Http\Controllers;

use App\Services\CartService;
use App\Services\ProductService;
use App\Utils\Utils;
use Illuminate\Foundation\Application;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\Log;

class CheckoutController extends Controller
{
    protected CartService $cartService;
    protected ProductService $productService;

    public function __construct(CartService $cartService, ProductService $productService) {
        $this->cartService = $cartService;
        $this->productService = $productService;
    }

    public function index(Request $request): Application|Response|Redirector|RedirectResponse
    {
        $reference = $this->cartService->getCartKey();

        if (!auth()->check()) {
            return redirect(route("login", ['redirect' => "checkout", 'cart' => $reference]))->with('error', 'Please login to continue');
        }

        session()->put(Utils::CART_REFERENCE, $reference);
        $cartItems = $this->cartService->getCartItems($reference);
        $productItems = $this->productService->getCartProducts($cartItems->getItems())->all();
        $statesAndCapital = Utils::NIGERIAN_STATES_AND_CAPITAL;

        return response()->view('checkout', compact('cartItems', 'statesAndCapital', 'productItems'));
    }

    public function stateLgas(Request $request): JsonResponse
    {
        $state = $request->state;
        Log::info($state);
        if ($state) {
            $lgas = Utils::NIGERIAN_STATES_AND_CAPITAL[$state] ?? []; // Ensure state exists in the array
            return response()->json($lgas);
        }
        return response()->json([]);
    }

    public function paymentStatus(Request $request)
    {
        dd($request->all());
    }

}
