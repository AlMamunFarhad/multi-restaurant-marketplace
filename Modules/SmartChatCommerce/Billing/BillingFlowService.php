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
                $billingInfo['phone'] = $message;
                $this->stateService->updateState($conversationId, [
                    'step' => 'BILLING_ADDRESS',
                    'billing_info' => $billingInfo
                ]);
                return "Got it. And what's the delivery address?";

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
