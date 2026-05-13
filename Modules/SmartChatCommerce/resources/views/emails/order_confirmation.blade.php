<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation - {{ env('APP_NAME') }}</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; background-color: #f4f7f6; }
        .container { max-width: 600px; margin: 20px auto; background: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.08); }
        .header { background: linear-gradient(135deg, #FF5252 0%, #D32F2F 100%); color: #ffffff; padding: 40px 20px; text-align: center; }
        .header h1 { margin: 0; font-size: 28px; letter-spacing: 1px; font-weight: 700; }
        .content { padding: 30px; }
        .order-info { background: #f8f9fa; border-radius: 8px; padding: 20px; margin-bottom: 25px; border-left: 4px solid #FF5252; }
        .order-info p { margin: 5px 0; font-size: 14px; color: #666; }
        .order-info strong { color: #333; }
        .table { width: 100%; border-collapse: collapse; margin-bottom: 25px; }
        .table th { text-align: left; padding: 12px; border-bottom: 2px solid #eee; color: #888; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; }
        .table td { padding: 15px 12px; border-bottom: 1px solid #f0f0f0; }
        .product-name { font-weight: 600; color: #333; font-size: 15px; margin: 0; }
        .product-meta { font-size: 12px; color: #888; margin: 4px 0 0 0; }
        .total-section { border-top: 2px solid #eee; padding-top: 20px; }
        .total-row { display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 14px; }
        .total-row.grand-total { font-size: 20px; font-weight: 700; color: #FF5252; border-top: 1px solid #eee; padding-top: 15px; margin-top: 15px; }
        .footer { background: #2d3436; color: #dfe6e9; padding: 30px; text-align: center; font-size: 13px; }
        .footer a { color: #FF5252; text-decoration: none; font-weight: 600; }
        .badge { display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: 700; text-transform: uppercase; }
        .badge-pending { background: #fff3cd; color: #856404; }
        .badge-success { background: #d4edda; color: #155724; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Thank You for Your Order!</h1>
            <p style="margin-top: 10px; opacity: 0.9;">We've received your order and it's being processed.</p>
        </div>
        <div class="content">
            <div class="order-info">
                <p>Order ID: <strong>#{{ $order->id }}</strong></p>
                <p>Date: <strong>{{ $order->created_at->format('M d, Y h:i A') }}</strong></p>
                <p>Payment Method: <span class="badge {{ $order->payment_status == 'success' ? 'badge-success' : 'badge-pending' }}">{{ strtoupper($order->payment_method) }}</span></p>
            </div>

            <table class="table">
                <thead>
                    <tr>
                        <th>Item Description</th>
                        <th style="text-align: center;">Qty</th>
                        <th style="text-align: right;">Price</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                    <tr>
                        <td>
                            <p class="product-name">{{ $item->product->name ?? 'N/A' }}</p>
                            @php
                                $sizeName = $item->size;
                                if (!empty($sizeName) && (str_starts_with($sizeName, '{') || str_starts_with($sizeName, '['))) {
                                    $sizeArray = json_decode($sizeName, true);
                                    if (is_array($sizeArray)) {
                                        $sizeName = array_key_first($sizeArray);
                                    }
                                }
                                $addons = [];
                                if (!empty($item->addons)) {
                                    $decodedAddons = is_string($item->addons) ? json_decode($item->addons, true) : $item->addons;
                                    if (is_array($decodedAddons)) $addons = $decodedAddons;
                                }
                            @endphp
                            @if(!empty($sizeName) && $sizeName !== 'null' && $sizeName !== '')
                                <p class="product-meta">Size: {{ $sizeName }}</p>
                            @endif
                            @if(!empty($addons))
                                <p class="product-meta">Addons: {{ implode(', ', $addons) }}</p>
                            @endif
                        </td>
                        <td style="text-align: center;">{{ $item->qty }}</td>
                        <td style="text-align: right; font-weight: 600;">৳{{ number_format($item->total, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="total-section">
                <div class="total-row">
                    <span>Subtotal</span>
                    <span>৳{{ number_format($order->total, 2) }}</span>
                </div>
                @if($order->delivery_charge > 0)
                <div class="total-row">
                    <span>Delivery Charge</span>
                    <span>৳{{ number_format($order->delivery_charge, 2) }}</span>
                </div>
                @endif
                @if($order->discount_amount > 0)
                <div class="total-row" style="color: #00B894;">
                    <span>Discount</span>
                    <span>-৳{{ number_format($order->discount_amount, 2) }}</span>
                </div>
                @endif
                <div class="total-row grand-total">
                    <span>Total Amount</span>
                    <span style="display: flex; align-items: center; gap: 4px;">৳{{ number_format($order->grand_total, 2) }}</span>
                </div>
            </div>

            @if($order->delivery_address)
                @php $address = json_decode($order->delivery_address); @endphp
                <div style="margin-top: 30px; padding: 20px; background: #fdfdfd; border: 1px dashed #ddd; border-radius: 8px;">
                    <h4 style="margin: 0 0 10px 0; color: #333; font-size: 14px;">Delivery Address</h4>
                    <p style="margin: 0; font-size: 13px; color: #666; line-height: 1.5;">
                        <strong>{{ $address->contact_person_name ?? '' }}</strong><br>
                        {{ $address->address ?? '' }}<br>
                        Phone: {{ $address->contact_person_number ?? '' }}
                    </p>
                </div>
            @endif
        </div>
        <div class="footer">
            <p>If you have any questions, please contact us at <a href="mailto:{{ env('MAIL_FROM_ADDRESS') }}">{{ env('MAIL_FROM_ADDRESS') }}</a></p>
            <p style="margin-top: 15px; opacity: 0.6; font-size: 11px;">&copy; {{ date('Y') }} {{ env('APP_NAME') }}. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
