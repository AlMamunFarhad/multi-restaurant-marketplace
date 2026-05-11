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
            $translation = $product->translate_product->first();
            $sizes = json_decode($translation->size, true) ?? [];
            foreach ($sizes as $size) {
                if ($size['size_name'] === $selectedSize) {
                    $sizePrice = (float)($size['size_price'] ?? 0);
                    break;
                }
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

        return Cart::create([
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
        return Cart::where('user_id', $userId)
            ->where('product_id', $productId)
            ->where('status', 'active')
            ->delete();
    }

    /**
     * Clear the cart.
     */
    public function clearCart($userId = null)
    {
        $userId = $userId ?: Auth::id();
        if (!$userId) $userId = \App\Models\User::first()->id ?? 0;
        return Cart::where('user_id', $userId)->where('status', 'active')->delete();
    }
}
