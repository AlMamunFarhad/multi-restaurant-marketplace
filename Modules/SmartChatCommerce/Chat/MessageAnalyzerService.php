<?php

namespace Modules\SmartChatCommerce\Chat;

use Modules\SmartChatCommerce\AI\AIService;
use Modules\SmartChatCommerce\ProductSearch\ProductSearchService;
use Modules\SmartChatCommerce\RestaurantSearch\RestaurantSearchService;
use Modules\SmartChatCommerce\Cart\CartManagerService;
use Modules\SmartChatCommerce\Billing\BillingFlowService;
use Modules\SmartChatCommerce\Checkout\CheckoutFlowService;
use Modules\SmartChatCommerce\Orders\OrderPlacementService;
use Illuminate\Support\Facades\Log;

class MessageAnalyzerService
{
    protected $aiService;
    protected $productSearch;
    protected $restaurantSearch;
    protected $cartManager;
    protected $billingFlow;
    protected $checkoutFlow;
    protected $orderPlacement;
    protected $stateService;
    protected $paymentService;

    public function __construct(
        AIService $aiService,
        ProductSearchService $productSearch,
        RestaurantSearchService $restaurantSearch,
        CartManagerService $cartManager,
        BillingFlowService $billingFlow,
        CheckoutFlowService $checkoutFlow,
        OrderPlacementService $orderPlacement,
        ConversationStateService $stateService,
        \Modules\SmartChatCommerce\Payments\PaymentFlowService $paymentService
    ) {
        $this->aiService = $aiService;
        $this->productSearch = $productSearch;
        $this->restaurantSearch = $restaurantSearch;
        $this->cartManager = $cartManager;
        $this->billingFlow = $billingFlow;
        $this->checkoutFlow = $checkoutFlow;
        $this->orderPlacement = $orderPlacement;
        $this->stateService = $stateService;
        $this->paymentService = $paymentService;
    }

    public function analyze(string $message, int $conversationId, ?array $metadata = null)
    {
        $state = $this->stateService->getState($conversationId);
        $currentStep = $state['step'] ?? 'IDLE';

        // 1. Direct command mapping if needed
        if (strtolower($message) === 'reset' || strtolower($message) === 'start') {
            $this->stateService->clearState($conversationId);
            return [
                'type' => 'text',
                'message' => 'Chat system has been reset. How can I help you?'
            ];
        }

        // 2. Check if we are in a sequential flow (Billing, etc.)
        if (str_starts_with($currentStep, 'BILLING_')) {
            $response = $this->billingFlow->processBillingStep($conversationId, $message, $currentStep);
            if ($response) {
                // If billing is finished, show summary
                $newState = $this->stateService->getState($conversationId);
                if (($newState['step'] ?? '') === 'CHECKOUT_SUMMARY') {
                    return $this->checkoutFlow->getOrderSummary($conversationId);
                }
                return ['type' => 'text', 'message' => $response];
            }
        }

        // 3. Use AI to detect intent
        $aiRawResponse = $this->aiService->analyzeMessage($message, $state);
        
        // 4. Fallback to Local Search/Manual Parsing if AI fails
        if (!$aiRawResponse) {
            return $this->handleLocalFallback($message, $conversationId, $state, true);
        }

        // Robust JSON extraction
        $jsonStart = strpos($aiRawResponse, '{');
        $jsonEnd = strrpos($aiRawResponse, '}');
        
        if ($jsonStart !== false && $jsonEnd !== false) {
            $aiRawResponse = substr($aiRawResponse, $jsonStart, $jsonEnd - $jsonStart + 1);
        }

        $analysis = json_decode($aiRawResponse, true);
        if (!$analysis || !isset($analysis['intent'])) {
            return $this->handleLocalFallback($message, $conversationId, $state, true, $metadata);
        }

        // Merge metadata into analysis if present
        if ($metadata) {
            $analysis = array_merge($analysis, $metadata);
        }

        return $this->processIntent($analysis, $conversationId, $state);
    }

    protected function handleLocalFallback($message, $conversationId, $state, $aiFailed = false, ?array $metadata = null)
    {
        $lowerMsg = strtolower($message);

        // 1. Detect Add to Cart pattern (e.g., "Add [Product] to my cart with size [Size]...")
        if (str_contains($lowerMsg, 'add') && str_contains($lowerMsg, 'cart')) {
            return $this->processAddToCart($message, $conversationId);
        }

        // 2. Detect Confirmation (Yes/Confirm/Ok/Sure) - PRIORITY check if in summary state
        if (str_contains($lowerMsg, 'confirm') || str_contains($lowerMsg, 'confrm') || str_contains($lowerMsg, 'yes') || str_contains($lowerMsg, 'yeah') || str_contains($lowerMsg, 'ok') || str_contains($lowerMsg, 'sure')) {
            $cartItems = $this->cartManager->getCart(\Auth::id() ?: (\App\Models\User::first()->id ?? 0));
            if ($cartItems->isEmpty()) {
                // Check if there's a recent pending order to provide a better message
                $lastOrder = \Modules\Order\App\Models\Order::where('user_id', \Auth::id() ?: (\App\Models\User::first()->id ?? 0))
                    ->orderBy('id', 'desc')
                    ->first();

                if ($lastOrder && $lastOrder->payment_status === 'pending' && $lastOrder->created_at->diffInMinutes(now()) < 30) {
                    $paymentInit = $this->paymentService->initiatePayment($lastOrder->payment_method, $lastOrder);
                    if ($paymentInit['type'] === 'redirect') {
                        return [
                            'type' => 'redirect',
                            'message' => "Payment for your order #{$lastOrder->id} is still pending. Please click the button below to complete the payment.",
                            'data' => [
                                'order_id' => $lastOrder->id,
                                'url' => $paymentInit['url']
                            ]
                        ];
                    }
                }

                return [
                    'type' => 'text',
                    'message' => 'Your cart is currently empty. The order might have already been placed or payment completed.'
                ];
            }

            if (($state['step'] ?? '') === 'CHECKOUT_SUMMARY') {
                $paymentMethod = $metadata['payment_method'] ?? 'cod';
                if ($paymentMethod === 'cod' && preg_match('/with\s+([a-zA-Z0-9_]+)/i', $message, $matches)) {
                    $paymentMethod = $matches[1];
                }
                
                $cardNumber = $metadata['card_number'] ?? null;
                if (!$cardNumber && preg_match('/card_number:\s*(\d+)/i', $message, $cardMatches)) {
                    $cardNumber = $cardMatches[1];
                }
                
                return $this->processIntent(['intent' => 'CONFIRM_ORDER', 'payment_method' => $paymentMethod, 'card_number' => $cardNumber], $conversationId, $state);
            }
        }

        // 3. Detect Checkout intent (only if NOT confirming)
        if (str_contains($lowerMsg, 'checkout') || str_contains($lowerMsg, 'checkot') || str_contains($lowerMsg, 'check out') || str_contains($lowerMsg, 'place order') || (str_contains($lowerMsg, 'order') && !str_contains($lowerMsg, 'confirm'))) {
            $billingMessage = $this->billingFlow->startBilling($conversationId);
            return [
                'type' => 'text',
                'message' => $billingMessage
            ];
        }

        // 4. Detect View Cart
        if (str_contains($lowerMsg, 'view cart') || str_contains($lowerMsg, 'cart') || str_contains($lowerMsg, 'basket') || str_contains($lowerMsg, 'my items')) {
            return $this->checkoutFlow->getOrderSummary($conversationId);
        }

        // 5. Detect Quantity Update (e.g. "Update quantity of product 5 to 2")
        if (str_contains($lowerMsg, 'update quantity') || str_contains($lowerMsg, 'quantity') || str_contains($lowerMsg, 'qty')) {
            if (preg_match('/product\s+(\d+)\s+to\s+(\d+)/i', $message, $matches)) {
                $productId = $matches[1];
                $quantity = $matches[2];
                return $this->processIntent([
                    'intent' => 'UPDATE_QUANTITY',
                    'data' => ['product_id' => $productId, 'quantity' => $quantity]
                ], $conversationId, $state);
            }
        }

        // 6. If the message is short, assume it's a food search
        if (strlen($message) < 50) {
            $products = $this->productSearch->search($message);
            if ($products->count() > 0) {
                return [
                    'type' => 'product_list',
                    'data' => $products->map(fn($p) => $this->productSearch->formatForChat($p)),
                    'message' => "Based on your search, I found these:"
                ];
            }
        }

        return $this->getFallbackResponse($message, $state, $aiFailed);
    }

    protected function processAddToCart($message, $conversationId, $aiData = [])
    {
        // 1. Extract data (prioritize AI data if available)
        $productName = $aiData['product'] ?? null;
        $size = $aiData['size'] ?? null;
        $addons = $aiData['addons'] ?? [];
        $quantity = $aiData['quantity'] ?? 1;

        if (!$productName) {
            // Fallback to regex if no AI data (e.g. "Add 2 Burger to my cart")
            if (preg_match('/Add\s+(\d+)?\s*(.*?)\s*to\s*my\s*cart/i', $message, $nameMatch)) {
                $quantity = !empty($nameMatch[1]) ? (int)$nameMatch[1] : $quantity;
                $productName = trim($nameMatch[2]);
            }
            
            if (preg_match('/with size (.*?)( and addons:|$)/i', $message, $sizeMatch)) {
                $size = trim($sizeMatch[1]);
            }
        }

        if (!$productName) return $this->getFallbackResponse($message, $this->stateService->getState($conversationId));

        // 2. Find product in DB
        $product = \Modules\Product\App\Models\Product::whereHas('translate_product', function($q) use ($productName) {
            $q->where('name', 'LIKE', "%{$productName}%");
        })->first();

        if (!$product) {
            return ['type' => 'text', 'message' => "Sorry, I couldn't find the product '{$productName}'."];
        }

        // 3. Validate/Handle Size
        $translation = $product->translate_product;
        $productSizes = json_decode($translation?->size ?? '[]', true) ?: [];

        if (!empty($productSizes)) {
            if (!$size) {
                // DON'T default to first size anymore as requested. 
                // Return a specific message asking for size selection.
                return [
                    'type' => 'product_list',
                    'data' => [$this->productSearch->formatForChat($product)],
                    'message' => "No size selected for '{$product->name}'. Please select the correct size from the card below."
                ];
            } elseif (!array_key_exists($size, $productSizes)) {
                return ['type' => 'text', 'message' => "Sorry, the size '{$size}' for '{$product->name}' is currently unavailable. Please try another size."];
            }
        }

        // 4. Add to Cart
        $this->cartManager->addToCart($product->id, [
            'size' => $size,
            'addons' => $addons,
            'quantity' => $quantity
        ]);

        return [
            'type' => 'text',
            'message' => "{$product->name}" . ($size ? " ({$size})" : "") . " has been added to your cart. Would you like to order more or 'checkout'?"
        ];
    }

    protected function getFallbackResponse($message, $state = [], $aiFailed = false)
    {
        $step = $state['step'] ?? 'IDLE';
        
        $reason = "I couldn't quite understand you.";
        // Only show "Server busy" if it's likely a real failure, otherwise just say "couldn't understand"
        if ($aiFailed && strlen($message) > 10) {
            $reason = "My server is a bit busy or I'm temporarily unable to process your request.";
        }
        
        $guide = "";
        
        if (str_starts_with($step, 'BILLING_')) {
            $guide = "You are now in the checkout stage. Please provide your name, phone number, or address.";
        } elseif ($step === 'CHECKOUT_SUMMARY') {
            $guide = "To complete the order, type 'Confirm' or 'Yes', or click the 'Confirm & Place Order' button on the card below.";
        } else {
            $guide = "You can search directly by typing a food name (e.g., 'Burger', 'Pizza'), or type 'View Cart' to see your cart.";
        }
        
        return [
            'type' => 'text',
            'message' => "Sorry, {$reason}\n\n💡 {$guide}"
        ];
    }

    protected function processIntent(array $data, int $conversationId, array $state)
    {
        $intent = $data['intent'] ?? 'UNKNOWN';

        switch ($intent) {
            case 'ADD_TO_CART':
                return $this->processAddToCart($data['message'] ?? '', $conversationId, $data['data'] ?? []);

            case 'SEARCH_PRODUCT':
                $keywords = $data['data']['keywords'] ?? '';
                $products = $this->productSearch->search($keywords);
                return [
                    'type' => 'product_list',
                    'data' => $products->map(fn($p) => $this->productSearch->formatForChat($p)),
                    'message' => $data['message'] ?? "I found these for you:"
                ];

            case 'SEARCH_RESTAURANT':
                $keywords = $data['data']['keywords'] ?? '';
                $restaurants = $this->restaurantSearch->search($keywords);
                return [
                    'type' => 'restaurant_list',
                    'data' => $restaurants->map(fn($r) => $this->restaurantSearch->formatForChat($r)),
                    'message' => $data['message'] ?? "These restaurants are near you:"
                ];

            case 'SELECT_SIZE':
            case 'SELECT_ADDON':
                return [
                    'type' => 'text',
                    'message' => "Alright! I've added your selection."
                ];

            case 'UPDATE_QUANTITY':
                $productId = $data['data']['product_id'] ?? null;
                $quantity = $data['data']['quantity'] ?? 1;
                
                if ($productId) {
                    $this->cartManager->updateQuantity($productId, $quantity);
                    return $this->checkoutFlow->getOrderSummary($conversationId);
                }
                return ['type' => 'text', 'message' => "Sorry, I couldn't update the quantity."];

            case 'START_CHECKOUT':
                $billingMessage = $this->billingFlow->startBilling($conversationId);
                return [
                    'type' => 'text',
                    'message' => $billingMessage
                ];

            case 'CONFIRM_ORDER':
                try {
                    $billingInfo = $state['billing_info'] ?? [];
                    if (empty($billingInfo)) {
                        return [
                            'type' => 'text',
                            'message' => "Sorry, I can't find your delivery information. Please start the checkout process again."
                        ];
                    }
                    
                    $paymentMethod = $data['payment_method'] ?? 'cod';
                    $cardNumber = $data['card_number'] ?? null;
                    
                    // Check if cart is already empty (double click prevention)
                    $cartItems = $this->cartManager->getCart(\Auth::id() ?: (\App\Models\User::first()->id ?? 0));
                    if ($cartItems->isEmpty()) {
                        // Check if there is a recently created pending order for this user
                        $lastOrder = \Modules\Order\App\Models\Order::where('user_id', \Auth::id() ?: (\App\Models\User::first()->id ?? 0))
                            ->orderBy('id', 'desc')
                            ->first();
                        
                        if ($lastOrder && $lastOrder->payment_status === 'pending' && $lastOrder->created_at->diffInMinutes(now()) < 30) {
                            $paymentInit = $this->paymentService->initiatePayment($lastOrder->payment_method, $lastOrder);
                            if ($paymentInit['type'] === 'redirect') {
                                return [
                                    'type' => 'redirect',
                                    'message' => 'Payment for your previous order is still pending. Please complete the payment.',
                                    'data' => [
                                        'order_id' => $lastOrder->id,
                                        'url' => $paymentInit['url']
                                    ]
                                ];
                            }
                        }

                        return [
                            'type' => 'text',
                            'message' => 'Your cart is currently empty. The order might have already been placed.'
                        ];
                    }

                    // Pre-validate: If items are missing required sizes, DON'T default to first size anymore.
                    // Ask user to fix it.
                    foreach ($cartItems as $cartItem) {
                        $product = $cartItem->product;
                        $translation = $product?->translate_product;
                        $productSizes = json_decode($translation?->size ?? '[]', true) ?: [];

                        if (!empty($productSizes) && empty($cartItem->size)) {
                            return [
                                'type' => 'text',
                                'message' => "No size selected for '{$product->name}'. Please select a size from the cart."
                            ];
                        }
                    }

                    // Re-fetch cart after fix
                    $cartItems = $this->cartManager->getCart(\Auth::id() ?: (\App\Models\User::first()->id ?? 0));
                    if ($cartItems->isEmpty()) {
                        return [
                            'type' => 'text',
                            'message' => 'Your cart is currently empty. Please search for products and add them to your cart.'
                        ];
                    }

                    // 1. Place the Order first (it will be pending)
                    $order = $this->orderPlacement->placeOrder($billingInfo, $paymentMethod);
                    
                    // 2. Initiate Payment
                    $paymentInit = $this->paymentService->initiatePayment($paymentMethod, $order);
                    
                    // 3. Handle based on payment type
                    if ($paymentInit['type'] === 'redirect') {
                        // For online payments, we DON'T say "Order Placed" yet in the success sense, 
                        // we tell them to pay to complete it.
                        $methodLabels = [
                            'cod' => 'Cash On Delivery',
                            'bank' => 'Bank Payment',
                            'stripe' => 'Stripe',
                            'paypal' => 'Paypal',
                            'razorpay' => 'Razorpay',
                            'flutterwave' => 'Flutterwave',
                            'mollie' => 'Mollie',
                            'paystack' => 'Paystack',
                            'instamojo' => 'Instamojo'
                        ];
                        $methodLabel = $methodLabels[$paymentMethod] ?? ucwords($paymentMethod);

                        return [
                            'type' => 'redirect',
                            'message' => "Your order #{$order->id} has been created. To complete the order, please pay via **{$methodLabel}**.",
                            'data' => [
                                'order_id' => $order->id,
                                'url' => $paymentInit['url']
                            ]
                        ];
                    }

                    // For COD/Bank, order is considered "placed" effectively
                    $this->stateService->clearState($conversationId);

                    $methodLabels = [
                        'cod' => 'Cash On Delivery',
                        'bank' => 'Bank Payment'
                    ];
                    $methodLabel = $methodLabels[$paymentMethod] ?? ucwords($paymentMethod);

                    return [
                        'type' => 'order_placed',
                        'message' => "Thank you! Your order #{$order->id} via **{$methodLabel}** has been successfully received. You will receive a confirmation email soon.",
                        'data' => ['order_id' => $order->id]
                    ];

                } catch (\Exception $e) {
                    \Log::error("SmartChatCommerce Order Error: " . $e->getMessage() . "\n" . $e->getTraceAsString());
                    return [
                        'type' => 'text',
                        'message' => 'Sorry, a technical error occurred while placing your order. Please try again later. (' . $e->getMessage() . ')'
                    ];
                }

            case 'VIEW_CART':
                $summary = $this->checkoutFlow->getOrderSummary($conversationId);
                return is_array($summary) ? $summary : ['type' => 'text', 'message' => $summary];

            case 'GREETING':
                return ['type' => 'text', 'message' => $data['message'] ?? "Hello! How can I help you?"];

            default:
                return $this->getFallbackResponse($message, $state);
        }
    }
}
