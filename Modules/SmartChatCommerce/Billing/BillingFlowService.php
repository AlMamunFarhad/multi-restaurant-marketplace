<?php

namespace Modules\SmartChatCommerce\Billing;

use Modules\SmartChatCommerce\Chat\ConversationStateService;

class BillingFlowService
{
    protected $stateService;

    public function __construct(ConversationStateService $stateService)
    {
        $this->stateService = $stateService;
    }

    /**
     * Start the billing flow.
     */
    public function startBilling(int $conversationId)
    {
        $this->stateService->updateState($conversationId, [
            'step' => 'BILLING_NAME',
            'billing_info' => []
        ]);

        return "Please provide your full name for the delivery.";
    }

    /**
     * Process billing info based on current step.
     */
    public function processBillingStep(int $conversationId, string $message, string $currentStep)
    {
        $state = $this->stateService->getState($conversationId);
        $billingInfo = $state['billing_info'] ?? [];

        switch ($currentStep) {
            case 'BILLING_NAME':
                $billingInfo['name'] = $message;
                $this->stateService->updateState($conversationId, [
                    'step' => 'BILLING_PHONE',
                    'billing_info' => $billingInfo
                ]);
                return "Great, {$message}. Now, what's your phone number?";

            case 'BILLING_PHONE':
                // Basic phone validation (digits and length 10-15)
                if (!preg_match('/^[0-9+]{10,15}$/', $message)) {
                    return "দয়া করে একটি সঠিক ফোন নাম্বার দিন (যেমন: 017xxxxxxxx)। আপনার ফোন নাম্বারটি আবার লিখুন:";
                }
                $billingInfo['phone'] = $message;
                $this->stateService->updateState($conversationId, [
                    'step' => 'BILLING_EMAIL',
                    'billing_info' => $billingInfo
                ]);
                return "চমৎকার! এবার আপনার ইমেইল অ্যাড্রেসটি দিন (অর্ডার কনফার্মেশন এই ইমেইলে পাঠানো হবে):";

            case 'BILLING_EMAIL':
                // Email validation
                if (!filter_var($message, FILTER_VALIDATE_EMAIL)) {
                    return "আপনার ইমেইল অ্যাড্রেসটি সঠিক মনে হচ্ছে না। দয়া করে আবার সঠিক ইমেইলটি লিখুন (যেমন: user@example.com):";
                }
                $billingInfo['email'] = $message;
                $this->stateService->updateState($conversationId, [
                    'step' => 'BILLING_ADDRESS',
                    'billing_info' => $billingInfo
                ]);
                return "ধন্যবাদ! সবশেষে আপনার পূর্ণাঙ্গ ডেলিভারি ঠিকানাটি দিন:";

            case 'BILLING_ADDRESS':
                $billingInfo['address'] = $message;
                $this->stateService->updateState($conversationId, [
                    'step' => 'CHECKOUT_SUMMARY',
                    'billing_info' => $billingInfo
                ]);
                return "Perfect. I have all your info. Let me show you a summary of your order.";
        }

        return null;
    }
}
