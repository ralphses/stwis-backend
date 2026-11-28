<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductBidder;
use App\Models\ProductBidding;
use App\Services\CartService;
use App\Services\ProductService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CartController extends Controller
{
    protected CartService $cartService;
    protected ProductService $productService;

    public function __construct(CartService $cartService, ProductService $productService)
    {
        $this->cartService = $cartService;
        $this->productService = $productService;
    }

    // Fetch all items in the user's cart
    public function index(): Response
    {
        // Fetch cart items and determine similar products
        $customerCart = $this->cartService->getCartItems() ?? collect();
        $cartItems = $this->productService->getCartProducts($customerCart->getItems());

        $similarProducts = $this->resolveSimilarProducts($cartItems);

        $totalAmount = $customerCart->getTotal() ?? 0;

        // Return the view with necessary data
        return response()->view('cart', compact('cartItems', 'similarProducts', 'totalAmount'));
    }


    // Add an item to the user's cart
    public function add(Request $request): RedirectResponse
    {

        try {
            $request->validate([
                'product' => 'required|uuid|exists:products,reference',
                'quantity' => 'required|integer|min:1',
                'place_bid' => [Rule::in(['true', 'false'])],
                'bidder_name' => ['nullable', 'string'],
                'bidder_phone' => ['required_if:place_bid,true', 'string', 'max:20'],
                'bid_amount' => ['required_if:for_bidding,true', 'numeric', 'min:1'],
                'checkout' => 'bool',
            ]);

            $product = Product::query()->where('reference', $request->get('product'))->first();

            if ($request->input('place_bid')) {
                $bidder = ProductBidder::query()
                    ->where('phone', $request->input('bidder_phone'))
                    ->firstOrCreate([
                        'phone' => $request->input('bidder_phone'),
                        'name' => $request->input('bidder_name'),
                    ]);

                ProductBidding::query()->where('product_id', $product->id)
                    ->where('product_bidder_id', $bidder->id)
                    ->updateOrCreate(
                        [
                            'amount' => $request->input('bid_amount'),
                        ],
                        [
                            'reference' => Str::uuid()->toString(),
                            'amount' => $request->input('bid_amount'),
                            'product_bidder_id' => $bidder->id,
                            'product_id' => $product->id,
                        ]
                    );

                return back()->with('success', 'Product bidding placed successfully! You will be contacted if accepted');
            }


            $this->cartService->addItemToCart($request->product, $request->quantity);

            if ($request->get('checkout')) {
                return redirect()->route('checkout');

            }
            return redirect()->route('cart');

        } catch (Exception $exception) {
            Log::error("Error adding item to cart: {$exception->getMessage()}");
            return back()->with('error', 'Could not add cart item');
        }
    }

    // Update an item's quantity in the user's cart
    public function update(Request $request): JsonResponse
    {
        $newValues = $request->validate(['quantities' => 'required'])['quantities'];
        $this->cartService->updateCartItems($newValues);
        return response()->json(['status' => 'success', 'message' => 'Cart item updated']);
    }

    // Remove an item from the user's cart
    public function destroy(Request $request): RedirectResponse
    {
        $request->validate([
            'productReference' => 'required|uuid|exists:products,reference'
        ]);
        $productId = $request->productReference;
        if ($productId) {
            $this->cartService->removeCartItem($productId);
            return back()->with('success', 'Item removed from cart');
        }

        return back()->with('error', 'failed to remove item from cart');
    }

    // Clear the user's cart
    public function clear(): JsonResponse
    {
        $this->cartService->clearCart();

        return response()->json(['status' => 'success', 'message' => 'Cart cleared']);
    }

    /**
     * @param Collection $cartItems
     * @return mixed
     */
    public function resolveSimilarProducts(Collection $cartItems): mixed
    {
        return $cartItems->isNotEmpty()
            ? $this->productService->getSimilarProducts($cartItems->first()->getProduct())
            : $this->productService->getLatestProducts();
    }
}
