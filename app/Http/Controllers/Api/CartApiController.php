<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductBidder;
use App\Models\ProductBidding;
use App\Services\CartService;
use App\Services\CouponCodeService;
use App\Services\ProductService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class CartApiController extends Controller
{
    protected CartService $cartService;
    protected ProductService $productService;
    protected CouponCodeService $couponCodeService;

    public function __construct(
        CartService $cartService,
        ProductService $productService,
        CouponCodeService $couponCodeService
    ) {
        $this->cartService = $cartService;
        $this->productService = $productService;
        $this->couponCodeService = $couponCodeService;
    }

    /**
     * Get all cart items and total for the current user/session.
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $cartReference = $request->header('X-Cart-Reference', $request->get('cart_reference', ''));
            $customerCart = $this->cartService->getCartItems($cartReference) ?? collect();

            $rawItems = method_exists($customerCart, 'getItems') ? $customerCart->getItems() : [];
            $cartProducts = $this->productService->getCartProducts($rawItems);

            // Format items cleanly for JSON
            $items = [];
            foreach ($cartProducts as $cartItem) {
                $product = $cartItem->getProduct();
                $items[] = [
                    'product' => [
                        'id' => $product->id,
                        'reference' => $product->reference,
                        'title' => $product->title,
                        'price' => $product->price,
                        'main_image_url' => $product->main_image_url,
                        'quantity' => $product->quantity,
                        'state' => $product->state,
                        'bidding' => (bool) $product->bidding,
                    ],
                    'quantity' => $cartItem->getQuantity(),
                    'subtotal' => method_exists($cartItem, 'getSubTotal') ? $cartItem->getSubTotal() : (method_exists($cartItem, 'getAmount') ? $cartItem->getAmount() : 0),
                ];
            }

            $totalAmount = method_exists($customerCart, 'getTotal') ? $customerCart->getTotal() : 0;
            $cartRefKey = method_exists($customerCart, 'getReference') ? $customerCart->getReference() : $cartReference;

            return response()->json([
                'success' => true,
                'data' => [
                    'cart_reference' => $cartRefKey,
                    'items' => $items,
                    'count' => count($items),
                    'total' => $totalAmount,
                ]
            ]);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        } catch (Exception $e) {
            Log::error("API Cart index error: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch cart',
            ], 500);
        }
    }

    /**
     * Add item to cart or place a bid.
     */
    public function add(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'product' => 'required',
            'quantity' => 'nullable|integer|min:1|max:100',
            'place_bid' => 'nullable|boolean',
            'bidder_name' => 'nullable|string|max:100',
            'bidder_phone' => 'required_if:place_bid,true|string|max:20',
            'bid_amount' => 'required_if:place_bid,true|numeric|min:1',
        ]);

        try {
            $productRef = $validated['product'];
            $product = Product::query()
                ->where('reference', $productRef)
                ->orWhere('id', is_numeric($productRef) ? (int) $productRef : -1)
                ->first();

            if (!$product) {
                return response()->json([
                    'success' => false,
                    'message' => 'Product not found'
                ], 404);
            }

            // Handle bidding if requested
            if (!empty($validated['place_bid']) && !empty($validated['bid_amount'])) {
                if (!$product->bidding_active || (float) $validated['bid_amount'] < (float) $product->minimum_bidding) {
                    return response()->json(['success' => false, 'message' => 'This bid is not available.'], 422);
                }

                $bidder = ProductBidder::firstOrCreate(
                    ['phone' => $validated['bidder_phone']],
                    ['name' => $validated['bidder_name'] ?? 'Anonymous Bidder']
                );

                ProductBidding::updateOrCreate(
                    [
                        'product_id' => $product->id,
                        'product_bidder_id' => $bidder->id,
                    ],
                    [
                        'reference' => Str::uuid()->toString(),
                        'amount' => $validated['bid_amount'],
                    ]
                );

                return response()->json([
                    'success' => true,
                    'message' => 'Your bid has been submitted successfully! You will be contacted if accepted.'
                ]);
            }

            // Normal Cart add
            $qty = $validated['quantity'] ?? 1;
            $cartReference = $request->header('X-Cart-Reference', $request->get('cart_reference', ''));
            $this->cartService->addItemToCart($product->reference, $qty, $cartReference);

            return response()->json([
                'success' => true,
                'message' => 'Product added to cart'
            ]);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        } catch (Exception $e) {
            Log::error("API Cart add error: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Could not add item to cart',
            ], 500);
        }
    }

    /**
     * Update cart items quantities.
     */
    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'quantities' => 'required|array|max:50',
            'quantities.*' => 'integer|min:0|max:100'
        ]);

        try {
            $cartReference = $request->header('X-Cart-Reference', $request->get('cart_reference', ''));
            $this->cartService->updateCartItems($validated['quantities'], $cartReference);

            return response()->json([
                'success' => true,
                'message' => 'Cart updated successfully'
            ]);
        } catch (Exception $e) {
            Log::error("API Cart update error: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e instanceof \InvalidArgumentException ? $e->getMessage() : 'Failed to update cart',
            ], $e instanceof \InvalidArgumentException ? 422 : 500);
        }
    }

    /**
     * Remove item from cart.
     */
    public function remove(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'productReference' => 'required'
        ]);

        try {
            $cartReference = $request->header('X-Cart-Reference', $request->get('cart_reference', ''));
            $this->cartService->removeCartItem($validated['productReference'], $cartReference);

            return response()->json([
                'success' => true,
                'message' => 'Item removed from cart'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to remove item',
            ], 500);
        }
    }

    /**
     * Clear all items in the cart.
     */
    public function clear(Request $request): JsonResponse
    {
        try {
            $cartReference = $request->header('X-Cart-Reference', $request->get('cart_reference', ''));
            $this->cartService->clearCart($cartReference);

            return response()->json([
                'success' => true,
                'message' => 'Cart cleared successfully'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to clear cart',
            ], 500);
        }
    }

    /**
     * Apply coupon code.
     */
    public function coupon(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50'
        ]);

        try {
            $coupon = $this->couponCodeService->getCouponByCode($validated['code']);
            if (!$coupon || !$coupon->active) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid or expired coupon code'
                ], 422);
            }

            $cartReference = $request->header('X-Cart-Reference', $request->get('cart_reference', ''));
            $this->cartService->applyCoupon($cartReference, $coupon->discount, $coupon->code);

            return response()->json([
                'success' => true,
                'message' => 'Coupon applied successfully',
                'data' => [
                    'code' => $coupon->code,
                    'discount_percentage' => $coupon->discount,
                    'type' => $coupon->type ?? 'percentage',
                ]
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Could not apply coupon',
            ], 500);
        }
    }
}
