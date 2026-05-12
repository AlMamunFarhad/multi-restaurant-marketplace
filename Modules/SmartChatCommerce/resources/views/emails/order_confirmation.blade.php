<!DOCTYPE html>
<html>
<head>
    <title>Order Confirmation</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 10px;">
        <h2 style="color: #FF5252;">Thank you for your order!</h2>
        <p>Hello,</p>
        <p>Your order <strong>#{{ $order->id }}</strong> has been placed successfully through SmartChat.</p>
        
        <h3>Order Details:</h3>
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #f8f8f8;">
                    <th style="padding: 10px; border: 1px solid #ddd; text-align: left;">Item</th>
                    <th style="padding: 10px; border: 1px solid #ddd; text-align: center;">Qty</th>
                    <th style="padding: 10px; border: 1px solid #ddd; text-align: right;">Price</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                <tr>
                    <td style="padding: 10px; border: 1px solid #ddd;">
                        {{ $item->product->name ?? 'N/A' }}
                        @if(!empty($item->size) && $item->size !== '' && $item->size !== 'null')
                            <br><small style="color:#888;">Size: {{ $item->size }}</small>
                        @endif
                    </td>
                    <td style="padding: 10px; border: 1px solid #ddd; text-align: center;">{{ $item->qty }}</td>
                    <td style="padding: 10px; border: 1px solid #ddd; text-align: right;">{{ $item->total }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="2" style="padding: 10px; border: 1px solid #ddd; text-align: right;"><strong>Grand Total</strong></td>
                    <td style="padding: 10px; border: 1px solid #ddd; text-align: right;"><strong>{{ $order->grand_total }}</strong></td>
                </tr>
            </tfoot>
        </table>

        <div style="margin-top: 20px; padding: 15px; background: #fff5f5; border-radius: 5px;">
            <strong>Delivery Address:</strong><br>
            {{ $order->delivery_address }}
        </div>

        <p style="margin-top: 30px; font-size: 12px; color: #888;">
            This is an automated message from {{ config('app.name') }}.
        </p>
    </div>
</body>
</html>
