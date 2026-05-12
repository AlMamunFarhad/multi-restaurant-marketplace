<?php

namespace Modules\SmartChatCommerce\Email;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Modules\Order\App\Models\Order;

class SendOrderConfirmationEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $order;
    protected $guestEmail;

    public function __construct(Order $order, $guestEmail = null)
    {
        $this->order = $order;
        $this->guestEmail = $guestEmail;
    }

    public function handle()
    {
        // Eager load relationships to ensure data is available in the email view
        $this->order->load(['items.product.translate_product', 'user']);

        // Prioritize the email provided in the chat (guestEmail) over the database user's email
        $email = $this->guestEmail;

        if (!$email && $this->order->user) {
            $email = $this->order->user->email;
        }
        
        if (!$email && $this->order->delivery_address) {
            $email = $this->extractEmail($this->order->delivery_address);
        }

        if ($email) {
            Mail::send('smartchatcommerce::emails.order_confirmation', ['order' => $this->order], function ($message) use ($email) {
                $message->to($email)->subject('Order Confirmation - ' . config('app.name'));
            });
        }
    }

    protected function extractEmail($address)
    {
        // Simple extraction logic if email is stored in address text
        if (filter_var($address, FILTER_VALIDATE_EMAIL)) {
            return $address;
        }
        return null;
    }
}
