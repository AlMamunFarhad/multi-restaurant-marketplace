<?php

namespace Modules\SmartChatCommerce\Payments;

use Modules\PaymentGateway\App\Models\PaymentGateway;

class PaymentFlowService
{
    /**
     * Get available payment methods for the chat.
     */
    public function getPaymentMethods()
    {
        $gateways = PaymentGateway::all()->groupBy(function($item) {
            return explode('_', $item->key)[0];
        });

        $supported = [
            'stripe' => 'Stripe',
            'paypal' => 'Paypal',
            'razorpay' => 'Razorpay',
            'flutterwave' => 'Flutterwave',
            'mollie' => 'Mollie',
            'paystack' => 'Paystack',
            'instamojo' => 'Instamojo',
            'bank' => 'Bank Payment',
            'cod' => 'Cash On Delivery'
        ];

        $methods = [];
        foreach ($supported as $key => $label) {
            $statusKey = $key . '_status';
            $gatewayItem = PaymentGateway::where('key', $statusKey)->first();
            
            if ($gatewayItem && $gatewayItem->value == 1) {
                $methods[] = [
                    'name' => $key,
                    'label' => $label
                ];
            }
        }

        // Ensure COD is always available
        $hasCod = false;
        foreach ($methods as $m) {
            if ($m['name'] === 'cod') {
                $hasCod = true;
                break;
            }
        }
        
        if (!$hasCod) {
            $methods[] = ['name' => 'cod', 'label' => 'Cash On Delivery'];
        }

        return $methods;
    }

    /**
     * Generate payment URL or instruction for the selected method.
     */
    public function initiatePayment(string $method, $order)
    {
        switch ($method) {
            case 'cod':
                return [
                    'type' => 'success',
                    'message' => 'Your order has been placed with Cash On Delivery. Please keep the exact amount ready.'
                ];
            
            case 'stripe':
            case 'paypal':
            case 'razorpay':
            case 'flutterwave':
            case 'mollie':
            case 'paystack':
            case 'instamojo':
                // Use a generic payment route or a placeholder if specific one doesn't exist
                $url = url("/payment/{$method}?order_id={$order->id}");
                return [
                    'type' => 'redirect',
                    'url' => $url,
                    'message' => "Please complete your payment via " . ucwords($method) . "."
                ];

            default:
                return [
                    'type' => 'info',
                    'message' => "Please follow the instructions for {$method} to complete your order."
                ];
        }
    }
}
