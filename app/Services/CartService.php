<?php

namespace App\Services;

use App\Utils\CustomerCart;
use App\Utils\Utils;
use App\Models\Product;
use InvalidArgumentException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class CartService
{
    protected ProductService $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    /**
     * Generate the cart cache key for the user.
     */
    public function getCartKey(): string
    {
        return session()->remember(Utils::CART_REFERENCE, function () {
            $userId = auth()->id() ?? 0;
            $reference = Str::uuid()->toString();
            return $userId ? "user_cart_{$userId}_$reference" : "user_cart_$reference";
        });
    }

    /**
     * Retrieve the user's cart or initialize a new one.
     */
    protected function getUserCart(string $cartReference = ""): CustomerCart
    {
        $key = $this->getCartKey();
        return Cache::get($key, new CustomerCart([], auth()->id() ?? 0, $key));
    }

    /**
     * Get all cart items for the user.
     */
    public function getCartItems(string $cartReference = ""): CustomerCart
    {
        return $this->getUserCart($cartReference);
    }

    /**
     * Add an item to the user's cart.
     */
    public function addItemToCart(string $productId, int $quantity, string $cartReference = ""): void
    {
        $cart = $this->getUserCart($cartReference);
        $items = $cart->getItems();

        $product = $this->findProduct($productId);
        if (!$product || !$product->active) {
            throw new InvalidArgumentException('This product is no longer available.');
        }

        // Update item quantity or add new item
        $newQuantity = (int) ($items[$product->reference] ?? 0) + $quantity;
        if ($newQuantity > (int) $product->quantity) {
            throw new InvalidArgumentException("Only {$product->quantity} unit(s) of {$product->title} are available.");
        }
        $items[$product->reference] = $newQuantity;

        $cart->setItems($items);
        $cart->setTotal($this->resolveCartTotal($items));

        $this->saveCart($cart, $cartReference);
    }


    /**
     * Update the quantities of multiple items in the user's cart.
     */
    public function updateCartItems(array $newQuantities, string $cartReference = ""): void
    {
        $cart = $this->getUserCart($cartReference);

        foreach ($newQuantities as $productId => $quantity) {
            $quantity = (int) $quantity;
            if ($quantity <= 0) continue;
            $product = $this->findProduct((string) $productId);
            if (!$product || !$product->active) {
                throw new InvalidArgumentException('One or more products are no longer available.');
            }
            if ($quantity > (int) $product->quantity) {
                throw new InvalidArgumentException("Only {$product->quantity} unit(s) of {$product->title} are available.");
            }
        }

        $cart->setItems($newQuantities);
        $cart->setTotal($this->resolveCartTotal($newQuantities));

        $this->saveCart($cart, $cartReference);
    }

    /**
     * Remove an item from the user's cart.
     */
    public function removeCartItem(string $productId, string $cartReference = ""): void
    {
        $cart = $this->getUserCart($cartReference);
        $items = $cart->getItems();

        if (isset($items[$productId])) {
            unset($items[$productId]);
            $cart->setItems($items);
            $cart->setTotal($this->resolveCartTotal($items));
            $this->saveCart($cart, $cartReference);
        }
    }

    /**
     * Clear all items from the user's cart.
     */
    public function clearCart(string $cartReference = ""): void
    {
        Cache::forget($this->getCartKey());
    }


    /**
     * Apply a coupon to the user's cart by adjusting the total.
     */
    public function applyCoupon(string $cartReference, float $rate, string $code): void
    {
        $cart = $this->getUserCart($cartReference);
        $couponsApplied = $cart->getCouponsApplied();
        $cart->setTotal($cart->getTotal() * (1 - $rate / 100));
        $couponsApplied[] = $code;
        $cart->setCouponsApplied($couponsApplied);
        $this->saveCart($cart, $cartReference);
    }

    /**
     * Resolve the total amount for the cart items.
     */
    private function resolveCartTotal(array $items): float
    {
        $cartProducts = $this->productService->getCartProducts($items);
        return $cartProducts->reduce(fn(float $total, $item) => $total + $item->getAmount(), 0);
    }

    /**
     * Save the user's cart to the cache.
     */
    private function saveCart(CustomerCart $cart, string $cartReference = ""): void
    {
        $key = $this->getCartKey();
        Cache::put($key, $cart, now()->addDays(30));
    }

    private function findProduct(string $productId): ?Product
    {
        return Product::query()
            ->where('reference', $productId)
            ->orWhere('id', is_numeric($productId) ? (int) $productId : -1)
            ->first();
    }

}
