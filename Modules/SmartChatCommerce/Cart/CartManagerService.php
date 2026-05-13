<?php

namespace Modules\SmartChatCommerce\Cart;

use App\Models\Cart;
use Modules\Product\App\Models\Product;
use Illuminate\Support\Facades\Auth;

class CartManagerService
{
    /**
     * Add a product to the conversational cart.
     */
    public function addToCart(int $productId, array $options = [])
    {
        $product = Product::findOrFail($productId);
        $userId = Auth::id();
        
        // If guest, we try to use a default test user or handle it
        // Note: In a real app, you'd use session-based carts or allow null user_id
        if (!$userId) {
            $userId = \App\Models\User::first()->id ?? 0;
        }

        $selectedSize = $options['size'] ?? null;
        $qty = $options['quantity'] ?? 1;
        $selectedAddons = $options['addons'] ?? [];

        // 1. Calculate Size Price
        $sizePrice = 0;
        if ($selectedSize) {
            $translation = $product->translate_product;
            $sizes = json_decode($translation->size ?? '[]', true) ?: [];
            
            // In this DB, size is {"Small":"100", "Large":"200"}
            if (isset($sizes[$selectedSize])) {
                $sizePrice = (float)$sizes[$selectedSize];
            }
        }

        // 2. Calculate Addons Price
        $addonPrice = 0;
        $productAddons = json_decode($product->addons, true) ?? [];
        foreach ($selectedAddons as $addonName) {
            foreach ($productAddons as $pAddon) {
                if ($pAddon['addon_name'] === $addonName) {
                    $addonPrice += (float)($pAddon['addon_price'] ?? 0);
                }
            }
        }

        $basePrice = $product->offer_price > 0 ? $product->offer_price : $product->price;
        $totalPrice = ($basePrice + $sizePrice + $addonPrice) * $qty;

        // Remove existing cart item for same product to avoid duplicate/stale items
        Cart::where('user_id', $userId)->where('product_id', $productId)->where('status', 'active')->delete();

        $cartItemRecord = Cart::create([
            'user_id' => $userId,
            'product_id' => $productId,
            'restaurant_id' => $product->restaurant_id,
            'size' => $selectedSize,
            'size_price' => $sizePrice,
            'qty' => $qty,
            'addons' => $selectedAddons,
            'addon_price' => $addonPrice,
            'total_price' => $totalPrice,
            'status' => 'active'
        ]);

        // Sync with Session Cart for Navbar visibility
        $this->syncWithSession();

        return $cartItemRecord;
    }

    /**
     * Sync database cart to session cart for frontend/navbar consistency.
     */
    public function syncWithSession()
    {
        $userId = Auth::id() ?: (\App\Models\User::first()->id ?? 0);
        $dbCart = Cart::where('user_id', $userId)->where('status', 'active')->with('product')->get();
        
        $sessionCart = [];
        foreach ($dbCart as $item) {
            $sessionCart[] = [
                'product_id' => $item->product_id,
                'size' => [
                    $item->size => (float)$item->size_price,
                ],
                'addons' => $item->addons ?: [], // Usually stored as array in DB if cast, or json_decode
                'addon_price' => (float)$item->addon_price,
                'qty' => $item->qty,
                'price' => (float)($item->product->offer_price > 0 ? $item->product->offer_price : $item->product->price),
                'total' => (float)$item->total_price,
            ];
        }
        
        session()->put('cart', $sessionCart);
    }

    /**
     * Get the current cart for a user.
     */
    public function getCart($userId = null)
    {
        $userId = $userId ?: Auth::id();
        if (!$userId) $userId = \App\Models\User::first()->id ?? 0;
        return Cart::where('user_id', $userId)->where('status', 'active')->with('product')->get();
    }

    /**
     * Remove an item from the cart.
     */
    public function removeFromCart(int $productId, $userId = null)
    {
        $userId = $userId ?: Auth::id();
        if (!$userId) $userId = \App\Models\User::first()->id ?? 0;
        $deleted = Cart::where('user_id', $userId)
            ->where('product_id', $productId)
            ->where('status', 'active')
            ->delete();
            
        $this->syncWithSession();
        return $deleted;
    }

    /**
     * Update the quantity of a product in the cart.
     */
    public function updateQuantity(int $productId, int $quantity)
    {
        $userId = Auth::id() ?: (\App\Models\User::first()->id ?? 0);
        $cartItem = Cart::where('user_id', $userId)
            ->where('product_id', $productId)
            ->where('status', 'active')
            ->first();

        if ($cartItem) {
            $product = $cartItem->product;
            $basePrice = $product->offer_price > 0 ? $product->offer_price : $product->price;
            $sizePrice = (float)($cartItem->size_price ?? 0);
            $addonPrice = (float)($cartItem->addon_price ?? 0);
            
            $cartItem->qty = $quantity;
            $cartItem->total_price = ($basePrice + $sizePrice + $addonPrice) * $quantity;
            $cartItem->save();
            
            $this->syncWithSession();
        }
    }

    /**
     * Clear the cart.
     */
    public function clearCart($userId = null)
    {
        $userId = $userId ?: Auth::id();
        if (!$userId) $userId = \App\Models\User::first()->id ?? 0;
        $deleted = Cart::where('user_id', $userId)->where('status', 'active')->delete();
        
        session()->forget('cart');
        return $deleted;
    }
}
