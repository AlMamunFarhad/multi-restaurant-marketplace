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

    public function analyze(string $message, int $conversationId)
    {
        $state = $this->stateService->getState($conversationId);
        $currentStep = $state['step'] ?? 'IDLE';

        // 1. Direct command mapping if needed
        if (strtolower($message) === 'reset' || strtolower($message) === 'শুরু করো') {
            $this->stateService->clearState($conversationId);
            return [
                'type' => 'text',
                'message' => 'চ্যাট সিস্টেম রিসেট করা হয়েছে। আমি আপনাকে কিভাবে সাহায্য করতে পারি?'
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
            return $this->handleLocalFallback($message, $conversationId, $state);
        }

        // Robust JSON extraction
        $jsonStart = strpos($aiRawResponse, '{');
        $jsonEnd = strrpos($aiRawResponse, '}');
        
        if ($jsonStart !== false && $jsonEnd !== false) {
            $aiRawResponse = substr($aiRawResponse, $jsonStart, $jsonEnd - $jsonStart + 1);
        }

        $analysis = json_decode($aiRawResponse, true);
        if (!$analysis || !isset($analysis['intent'])) {
            return $this->handleLocalFallback($message, $conversationId, $state);
        }

        return $this->processIntent($analysis, $conversationId, $state);
    }

    protected function handleLocalFallback($message, $conversationId, $state)
    {
        $lowerMsg = strtolower($message);

        // 1. Detect Add to Cart pattern (e.g., "Add [Product] to my cart with size [Size]...")
        if (str_contains($lowerMsg, 'add') && str_contains($lowerMsg, 'cart')) {
            return $this->processAddToCart($message, $conversationId);
        }

        // 2. Detect Checkout intent
        if (str_contains($lowerMsg, 'checkout') || str_contains($lowerMsg, 'অর্ডার')) {
            $billingMessage = $this->billingFlow->startBilling($conversationId);
            return [
                'type' => 'text',
                'message' => $billingMessage
            ];
        }

        // 3. Detect View Cart
        if (str_contains($lowerMsg, 'view cart') || str_contains($lowerMsg, 'কার্ট')) {
            return $this->checkoutFlow->getOrderSummary($conversationId);
        }

        // 4. Detect Confirmation (Yes/Confirm/হ্যাঁ)
        if (($state['step'] ?? '') === 'CHECKOUT_SUMMARY' && 
            (str_contains($lowerMsg, 'confirm') || str_contains($lowerMsg, 'yes') || str_contains($lowerMsg, 'হ্যাঁ'))) {
            
            $paymentMethod = 'cod';
            if (preg_match('/with\s+([a-zA-Z0-9_]+)/i', $message, $matches)) {
                $paymentMethod = $matches[1];
            }
            
            return $this->processIntent(['intent' => 'CONFIRM_ORDER', 'payment_method' => $paymentMethod], $conversationId, $state);
        }

        // 5. If the message is short, assume it's a food search
        if (strlen($message) < 50) {
            $products = $this->productSearch->search($message);
            if ($products->count() > 0) {
                return [
                    'type' => 'product_list',
                    'data' => $products->map(fn($p) => $this->productSearch->formatForChat($p)),
                    'message' => "আপনার সার্চের ভিত্তিতে আমি এগুলো খুঁজে পেয়েছি:"
                ];
            }
        }

        return $this->getFallbackResponse($message);
    }

    protected function processAddToCart($message, $conversationId)
    {
        // Example: "Add Chicken Burger to my cart with size Large and addons: Extra Cheese, Sauce"
        
        // 1. Extract Product Name (very simple regex)
        preg_match('/Add (.*?) to my cart/i', $message, $nameMatch);
        $productName = $nameMatch[1] ?? null;

        if (!$productName) return $this->getFallbackResponse($message);

        // 2. Extract Size
        preg_match('/with size (.*?)( and addons:|$)/i', $message, $sizeMatch);
        $size = $sizeMatch[1] ?? null;

        // 3. Extract Addons
        preg_match('/addons: (.*?)$/i', $message, $addonMatch);
        $addonsStr = $addonMatch[1] ?? '';
        $addons = $addonsStr ? array_map('trim', explode(',', $addonsStr)) : [];

        // 4. Find product in DB
        $product = \Modules\Product\App\Models\Product::whereHas('translate_product', function($q) use ($productName) {
            $q->where('name', 'LIKE', "%{$productName}%");
        })->first();

        if (!$product) {
            return ['type' => 'text', 'message' => "দুঃখিত, আমি '{$productName}' পণ্যটি খুঁজে পাইনি।"];
        }

        // 5. Add to Cart
        $this->cartManager->addToCart($product->id, [
            'size' => $size,
            'addons' => $addons,
            'quantity' => 1
        ]);

        return [
            'type' => 'text',
            'message' => "{$product->name} কার্টে যুক্ত করা হয়েছে। আপনি কি আরও কিছু অর্ডার করবেন নাকি 'চেকআউট' করবেন?"
        ];
    }

    protected function getFallbackResponse($message)
    {
        return [
            'type' => 'text',
            'message' => "দুঃখিত, আমি আপনার কথাটি বুঝতে পারিনি। আপনি কি 'বার্গার' বা 'পিজ্জা' খুঁজতে চাচ্ছেন? অথবা অর্ডার শেষ করতে 'চেকআউট' বলতে পারেন।"
        ];
    }

    protected function processIntent(array $data, int $conversationId, array $state)
    {
        $intent = $data['intent'] ?? 'UNKNOWN';

        switch ($intent) {
            case 'SEARCH_PRODUCT':
                $keywords = $data['data']['keywords'] ?? '';
                $products = $this->productSearch->search($keywords);
                return [
                    'type' => 'product_list',
                    'data' => $products->map(fn($p) => $this->productSearch->formatForChat($p)),
                    'message' => $data['message'] ?? "আপনার জন্য আমি এগুলো খুঁজে পেয়েছি:"
                ];

            case 'SEARCH_RESTAURANT':
                $keywords = $data['data']['keywords'] ?? '';
                $restaurants = $this->restaurantSearch->search($keywords);
                return [
                    'type' => 'restaurant_list',
                    'data' => $restaurants->map(fn($r) => $this->restaurantSearch->formatForChat($r)),
                    'message' => $data['message'] ?? "আপনার কাছাকাছি এই রেস্টুরেন্টগুলো আছে:"
                ];

            case 'SELECT_SIZE':
            case 'SELECT_ADDON':
                return [
                    'type' => 'text',
                    'message' => "ঠিক আছে! আমি আপনার সিলেকশনটি যুক্ত করে নিয়েছি।"
                ];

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
                            'message' => 'দুঃখিত, আপনার ডেলিভারি তথ্য খুঁজে পাচ্ছি না। দয়া করে আবার চেকআউট প্রসেস শুরু করুন।'
                        ];
                    }
                    
                    $paymentMethod = $data['payment_method'] ?? 'cod';
                    
                    // 1. Place the Order
                    $order = $this->orderPlacement->placeOrder($billingInfo, $paymentMethod);
                    
                    // 2. Clear state
                    $this->stateService->clearState($conversationId);

                    // 3. Initiate payment
                    $paymentResponse = $this->paymentService->initiatePayment($paymentMethod, $order);
                    
                    if (($paymentResponse['type'] ?? '') === 'redirect') {
                        return [
                            'type' => 'redirect',
                            'message' => "আপনার অর্ডার #{$order->id} সফলভাবে সম্পন্ন হয়েছে। পেমেন্ট সম্পন্ন করতে নিচের লিঙ্কে ক্লিক করুন।",
                            'data' => [
                                'order_id' => $order->id,
                                'url' => $paymentResponse['url']
                            ]
                        ];
                    }
                    
                    return [
                        'type' => 'order_placed',
                        'message' => "ধন্যবাদ! আপনার অর্ডার #{$order->id} সফলভাবে সম্পন্ন হয়েছে। শীঘ্রই আপনি একটি ইমেইল পাবেন।",
                        'data' => ['order_id' => $order->id]
                    ];
                } catch (\Exception $e) {
                    \Log::error("SmartChatCommerce Order Error: " . $e->getMessage() . "\n" . $e->getTraceAsString());
                    return [
                        'type' => 'text',
                        'message' => 'দুঃখিত, অর্ডারটি প্লেস করার সময় একটি কারিগরি সমস্যা হয়েছে। দয়া করে কিছুক্ষণ পর আবার চেষ্টা করুন। (' . $e->getMessage() . ')'
                    ];
                }

            case 'VIEW_CART':
                $summary = $this->checkoutFlow->getOrderSummary($conversationId);
                return is_array($summary) ? $summary : ['type' => 'text', 'message' => $summary];

            case 'GREETING':
                return ['type' => 'text', 'message' => $data['message'] ?? "আসসালামু আলাইকুম! আমি আপনাকে কিভাবে সাহায্য করতে পারি?"];

            default:
                return $this->getFallbackResponse($message);
        }
    }
}
