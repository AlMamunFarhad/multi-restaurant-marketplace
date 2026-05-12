<?php

namespace Modules\SmartChatCommerce\Checkout;

use Modules\SmartChatCommerce\Chat\ConversationStateService;
use Modules\SmartChatCommerce\Cart\CartManagerService;

class CheckoutFlowService
{
    protected $stateService;
    protected $cartService;
    protected $paymentService;

    public function __construct(
        ConversationStateService $stateService, 
        CartManagerService $cartService,
        \Modules\SmartChatCommerce\Payments\PaymentFlowService $paymentService
    ) {
        $this->stateService = $stateService;
        $this->cartService = $cartService;
        $this->paymentService = $paymentService;
    }

    /**
     * Generate order summary for the chat.
     */
    public function getOrderSummary(int $conversationId, $userId = null)
    {
        $cartItems = $this->cartService->getCart($userId);
        $state = $this->stateService->getState($conversationId);
        $billing = $state['billing_info'] ?? [];

        if ($cartItems->isEmpty()) {
            return "Your cart is empty.";
        }

        $total = $cartItems->sum('total_price');
        $restaurant = $cartItems->first()->product->restaurant->name ?? 'Multiple';
        $paymentMethods = $this->paymentService->getPaymentMethods();

        $summary = "🛒 *অর্ডার সারসংক্ষেপ (Order Summary)*\n";
        $summary .= "-------------------\n";
        foreach ($cartItems as $item) {
            $summary .= "• {$item->product->name} (x{$item->qty}) - {$item->total_price} ৳\n";
            if ($item->size) $summary .= "  Size: {$item->size}\n";
        }
        $summary .= "-------------------\n";
        $summary .= "Restaurant: {$restaurant}\n";
        $summary .= "Total Amount: {$total} ৳\n\n";
        $summary .= "📍 *ডেলিভারি তথ্য*\n";
        $summary .= "নাম: " . ($billing['name'] ?? 'N/A') . "\n";
        $summary .= "ফোন: " . ($billing['phone'] ?? 'N/A') . "\n";
        $summary .= "ইমেইল: " . ($billing['email'] ?? 'N/A') . "\n";
        $summary .= "ঠিকানা: " . ($billing['address'] ?? 'N/A') . "\n\n";
        $summary .= "আমি কি অর্ডারটি প্লেস করবো? (অনলাইন পেমেন্টের ক্ষেত্রে কার্ডের তথ্য দিন, পেমেন্ট ছাড়া অর্ডার কনফার্ম হবে না)";

        return [
            'message' => $summary,
            'type' => 'order_summary',
            'data' => [
                'total' => $total,
                'items' => $cartItems,
                'billing' => $billing,
                'payment_methods' => $paymentMethods
            ]
        ];
    }
}
