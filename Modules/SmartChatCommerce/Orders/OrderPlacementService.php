<?php

namespace Modules\SmartChatCommerce\Orders;

use Modules\Order\App\Models\Order;
use Modules\Order\App\Models\OrderItem;
use Modules\SmartChatCommerce\Cart\CartManagerService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class OrderPlacementService
{
    protected $cartService;

    public function __construct(CartManagerService $cartService)
    {
        $this->cartService = $cartService;
    }

    /**
     * Place the order.
     */
    public function placeOrder(array $billingInfo, string $paymentMethod = 'cod')
    {
        return DB::transaction(function () use ($billingInfo, $paymentMethod) {
            $userId = Auth::id();
            if (!$userId) $userId = \App\Models\User::first()->id ?? 0;
            
            $cartItems = $this->cartService->getCart($userId);

            if ($cartItems->isEmpty()) {
                throw new \Exception("Cart is empty");
            }

            $total = $cartItems->sum('total_price');
            $restaurantId = $cartItems->first()->restaurant_id;

            $order = Order::create([
                'user_id' => $userId,
                'restaurant_id' => $restaurantId,
                'order_type' => 'delivery',
                'delivery_day' => 'today',
                'delivery_charge' => 0, // Should be calculated
                'vat' => 0, // Should be calculated
                'total' => $total,
                'grand_total' => $total,
                'payment_method' => $paymentMethod,
                'payment_status' => 'pending',
                'order_status' => 0,
                'is_guest' => $userId ? 0 : 1,
                'delivery_address' => $billingInfo['address'] ?? '',
                'time_slot_id' => 1, // Default or selected
            ]);

            foreach ($cartItems as $item) {
                $product = $item->product;
                $translation = $product?->translate_product;
                $productSizes = json_decode($translation?->size ?? '[]', true) ?: [];

                // If product has sizes, size must be selected
                if (!empty($productSizes) && empty($item->size)) {
                    throw new \Exception("'". ($product->name ?? 'Product') ."' এর জন্য সাইজ সিলেক্ট করা বাধ্যতামূলক।");
                }

                $sizeData = $item->size ? [$item->size => (float)$item->size_price] : null;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'size' => $sizeData ? json_encode($sizeData) : '',
                    'addons' => json_encode($item->addons ?? []),
                    'qty' => $item->qty,
                    'total' => $item->total_price,
                ]);
            }

            // Clear cart only for manual/offline payments. 
            // For online payments, the cart will be cleared in the payment success callback.
            if ($paymentMethod === 'cod' || $paymentMethod === 'bank') {
                $this->cartService->clearCart($userId);
            }

            // Dispatch Email Notification
            // Dispatch email confirmation (don't let email failure block the order)
            try {
                \Modules\SmartChatCommerce\Email\SendOrderConfirmationEmail::dispatch($order, $billingInfo['email'] ?? null);
            } catch (\Exception $e) {
                \Log::warning("Could not send order confirmation email: " . $e->getMessage());
            }

            return $order;
        });
    }
}
