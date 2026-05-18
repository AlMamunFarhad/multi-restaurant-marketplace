<?php

namespace Modules\POS\App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\Order\App\Models\Order;
use Modules\Order\App\Models\OrderItem;
use Modules\Product\App\Models\Product;
use Modules\POS\App\Events\PosOrderCompleted;
use Modules\POS\App\Models\PosPayment;

class PosCheckoutService
{
    public function __construct(
        private readonly ReceiptNumberService $receiptNumberService
    ) {
    }

    /**
     * @param array{
     *   restaurant_id:int,
     *   cashier_id:int,
     *   pos_shift_id?:int|null,
     *   pos_terminal_id?:int|null,
     *   order_type?:string,
     *   delivery_day?:string,
     *   time_slot_id?:int|null,
     *   items: array<int, array{product_id:int, qty:int, size?:array, addons?:array, total:float}>,
     *   payments: array<int, array{tender_type:string, amount:float, reference?:string|null, meta?:array|null}>,
     *   totals: array{subtotal:float, vat?:float, discount_amount?:float, delivery_charge?:float, grand_total:float}
     * } $payload
     */
    public function checkout(array $payload): Order
    {
        return DB::transaction(function () use ($payload) {
            $restaurantId = (int) $payload['restaurant_id'];
            $cashierId = (int) $payload['cashier_id'];

            $items = $payload['items'] ?? [];
            if (!is_array($items) || count($items) < 1) {
                throw ValidationException::withMessages(['items' => 'Cart is empty']);
            }

            foreach ($items as $index => $line) {
                $productId = (int) ($line['product_id'] ?? 0);
                $qty = (int) ($line['qty'] ?? 0);
                if ($productId < 1 || $qty < 1) {
                    throw ValidationException::withMessages(["items.$index" => 'Invalid cart line']);
                }

                $product = Product::query()->where('id', $productId)->where('restaurant_id', $restaurantId)->first();
                if (!$product) {
                    throw ValidationException::withMessages(["items.$index.product_id" => 'Product not found for this restaurant']);
                }
            }

            $totals = $payload['totals'] ?? [];
            $grandTotal = (float) ($totals['grand_total'] ?? 0);
            if ($grandTotal <= 0) {
                throw ValidationException::withMessages(['totals.grand_total' => 'Invalid total']);
            }

            $receiptMeta = $this->receiptNumberService->nextForRestaurant($restaurantId);

            $order = new Order();
            $order->user_id = $cashierId; // POS cashier as creator; customer mapping can be added later
            $order->restaurant_id = $restaurantId;
            $order->address_id = null;
            $order->time_slot_id = (int) ($payload['time_slot_id'] ?? 0);
            $order->order_type = $payload['order_type'] ?? 'pickup';
            $order->delivery_day = $payload['delivery_day'] ?? now()->toDateString();
            $order->coupon = null;
            $order->discount_amount = (float) ($totals['discount_amount'] ?? 0);
            $order->delivery_charge = (float) ($totals['delivery_charge'] ?? 0);
            $order->vat = (float) ($totals['vat'] ?? 0);
            $order->total = (float) ($totals['subtotal'] ?? $grandTotal);
            $order->grand_total = $grandTotal;
            $order->payment_method = 'POS';
            $order->payment_status = 'pending';
            $order->order_status = 1;
            $order->is_guest = 0;
            $order->tnx_info = null;
            $order->delivery_address = null;

            $order->sales_channel = 'pos';
            $order->pos_terminal_id = $payload['pos_terminal_id'] ?? null;
            $order->pos_shift_id = $payload['pos_shift_id'] ?? null;
            $order->cashier_id = $cashierId;
            $order->receipt_number = $receiptMeta['receipt_number'];
            
            $order->paid_amount = (float) ($payload['totals']['paid_amount'] ?? 0);
            $order->due_amount = (float) ($payload['totals']['due_amount'] ?? 0);
            $order->pos_customer_name = $payload['pos_customer_name'] ?? null;
            $order->pos_customer_phone = $payload['pos_customer_phone'] ?? null;
            $order->pos_customer_address = $payload['pos_customer_address'] ?? null;

            $order->save();

            foreach ($items as $line) {
                $productId = (int) $line['product_id'];
                $qty = (int) $line['qty'];
                $size = $line['size'] ?? [];
                $addons = $line['addons'] ?? [];

                $orderItem = new OrderItem();
                $orderItem->order_id = $order->id;
                $orderItem->product_id = $productId;
                $orderItem->qty = $qty;
                $orderItem->size = json_encode($size, JSON_UNESCAPED_UNICODE);
                $orderItem->addons = json_encode($addons, JSON_UNESCAPED_UNICODE);
                $orderItem->total = (float) ($line['total'] ?? 0);
                $orderItem->save();
            }

            $payments = $payload['payments'] ?? [];
            if (!is_array($payments) || count($payments) < 1) {
                throw ValidationException::withMessages(['payments' => 'At least one payment is required']);
            }

            $capturedSum = 0.0;
            foreach ($payments as $pIndex => $payment) {
                $tender = (string) ($payment['tender_type'] ?? '');
                $amount = (float) ($payment['amount'] ?? 0);
                if ($tender === '' || $amount <= 0) {
                    throw ValidationException::withMessages(["payments.$pIndex" => 'Invalid payment line']);
                }

                PosPayment::query()->create([
                    'order_id' => $order->id,
                    'restaurant_id' => $restaurantId,
                    'pos_shift_id' => $order->pos_shift_id,
                    'pos_terminal_id' => $order->pos_terminal_id,
                    'cashier_id' => $cashierId,
                    'tender_type' => $tender,
                    'amount' => $amount,
                    'currency' => $payment['currency'] ?? null,
                    'reference' => $payment['reference'] ?? null,
                    'status' => 'captured',
                    'meta' => $payment['meta'] ?? null,
                ]);

                $capturedSum += $amount;
            }

            if ($capturedSum >= $grandTotal) {
                $order->payment_status = 'success';
                $order->paid_at = now();
            } else {
                $order->payment_status = 'partial';
                $order->paid_at = now(); // partial payment was made at this time
            }
            $order->save();

            event(new PosOrderCompleted($order->id));

            return $order;
        });
    }
}
