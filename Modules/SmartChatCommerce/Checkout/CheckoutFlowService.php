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

        $summary = "🛒 *Order Summary*\n";
        $summary .= "-------------------\n";
        foreach ($cartItems as $item) {
            $summary .= "• {$item->product->name} (x{$item->qty}) - {$item->total_price} ৳\n";
            if ($item->size) $summary .= "  Size: {$item->size}\n";
        }
        $summary .= "-------------------\n";
        $summary .= "Restaurant: {$restaurant}\n";
        $summary .= "Total Amount: {$total} ৳\n\n";
        $summary .= "📍 *Delivery Information*\n";
        $summary .= "Name: " . ($billing['name'] ?? 'N/A') . "\n";
        $summary .= "Phone: " . ($billing['phone'] ?? 'N/A') . "\n";
        $summary .= "Email: " . ($billing['email'] ?? 'N/A') . "\n";
        $summary .= "Address: " . ($billing['address'] ?? 'N/A') . "\n\n";
        $summary .= "Shall I place the order? (For online payment, please provide card details; the order won't be confirmed without payment)";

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
