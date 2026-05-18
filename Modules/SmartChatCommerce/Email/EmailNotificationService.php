<?php

namespace Modules\SmartChatCommerce\Email;

use Illuminate\Support\Facades\Mail;
use Modules\Order\App\Models\Order;

class EmailNotificationService
{
    /**
     * Dispatch order confirmation email.
     */
    public function sendOrderConfirmation(Order $order)
    {
        // For now, we'll just log it or send a simple mail
        // Ideally, this should be a queued job
        \Log::info("Sending order confirmation email for Order #{$order->id}");
        
        // Dispatching a job would look like:
        // SendOrderEmailJob::dispatch($order);
    }
}
