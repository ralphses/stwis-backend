<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\CartService;
use App\Services\ProductService;
use App\Utils\Utils;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CheckoutApiController extends Controller
{
    protected CartService $cartService;
    protected ProductService $productService;

    public function __construct(CartService $cartService, ProductService $productService)
    {
        $this->cartService = $cartService;
        $this->productService = $productService;
    }

    /**
     * Get Nigerian States and their Local Government Areas.
     */
    public function states(): JsonResponse
    {
        $states = array_keys(Utils::NIGERIAN_STATES_AND_CAPITAL);
        return response()->json([
            'success' => true,
            'data' => [
                'states' => $states,
                'states_and_lgas' => Utils::NIGERIAN_STATES_AND_CAPITAL,
            ]
        ]);
    }

    /**
     * Get LGAs for a specific state.
     */
    public function stateLgas(Request $request): JsonResponse
    {
        $state = $request->get('state');
        if ($state && isset(Utils::NIGERIAN_STATES_AND_CAPITAL[$state])) {
            return response()->json([
                'success' => true,
                'data' => Utils::NIGERIAN_STATES_AND_CAPITAL[$state]
            ]);
        }

        return response()->json([
            'success' => true,
            'data' => []
        ]);
    }

    /**
     * Get checkout summary.
     */
    public function summary(Request $request): JsonResponse
    {
        try {
            $cartReference = $request->header('X-Cart-Reference', $request->get('cart_reference', ''));
            $customerCart = $this->cartService->getCartItems($cartReference);
            $rawItems = method_exists($customerCart, 'getItems') ? $customerCart->getItems() : [];
            $cartProducts = $this->productService->getCartProducts($rawItems);

            $items = [];
            foreach ($cartProducts as $cartItem) {
                $product = $cartItem->getProduct();
                $items[] = [
                    'product_reference' => $product->reference,
                    'title' => $product->title,
                    'price' => $product->price,
                    'quantity' => $cartItem->getQuantity(),
                    'subtotal' => $cartItem->getSubTotal(),
                    'image' => $product->main_image_url,
                ];
            }

            $total = method_exists($customerCart, 'getTotal') ? $customerCart->getTotal() : 0;

            return response()->json([
                'success' => true,
                'data' => [
                    'items' => $items,
                    'item_count' => count($items),
                    'total' => $total,
                ]
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to load checkout summary',
                'message' => 'Unable to load checkout data.'
            ], 500);
        }
    }
}
