<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Receipt {{ $order->receipt_number }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; margin: 0; padding: 10px; }
        .center { text-align: center; }
        .hr { border-top: 1px dashed #333; margin: 8px 0; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 2px 0; vertical-align: top; }
        .right { text-align: right; }
        .small { font-size: 11px; }
    </style>
</head>
<body>
    <div class="center" style="margin-bottom:8px;">
        <button onclick="window.print()" style="font-size:12px;padding:6px 10px;border:1px solid #ddd;border-radius:8px;background:#fff;cursor:pointer;">Print</button>
        <a href="{{ route('pos.orders.show', $order->id) }}" style="font-size:12px;padding:6px 10px;border:1px solid #ddd;border-radius:8px;background:#fff;cursor:pointer;text-decoration:none;color:#111827;margin-left:6px;display:inline-block;">Order Details</a>
        <a href="{{ route('pos.sale.create') }}" style="font-size:12px;padding:6px 10px;border:1px solid #ddd;border-radius:8px;background:#fff;cursor:pointer;text-decoration:none;color:#111827;margin-left:6px;display:inline-block;">New Sale</a>
    </div>
    <div class="center">
        <div class="fw-bold">{{ $restaurant->name ?? 'Restaurant' }}</div>
        <div class="small">POS Receipt</div>
    </div>

    <div class="hr"></div>

    <div class="small">
        <div><strong>Receipt:</strong> {{ $order->receipt_number ?? ('#'.$order->id) }}</div>
        <div><strong>Order:</strong> #{{ $order->id }}</div>
        <div><strong>Date:</strong> {{ $order->created_at ? $order->created_at->format('M d, Y h:i A') : '-' }}</div>
        <div><strong>Cashier:</strong> {{ $order->cashier_id ?? '-' }}</div>
        <div><strong>Shift:</strong> {{ $order->pos_shift_id ?? '-' }}</div>
        <div><strong>Terminal:</strong> {{ $order->pos_terminal_id ?? '-' }}</div>
    </div>

    <div class="hr"></div>

    <table>
        @foreach($order->items as $item)
            <tr>
                <td>
                    {{ $item->product?->name ?? ('#'.$item->product_id) }}
                    <div class="small">x{{ $item->qty }}</div>
                </td>
                <td class="right">{{ number_format((float)$item->total, 2) }}</td>
            </tr>
        @endforeach
    </table>

    <div class="hr"></div>

    <table>
        <tr>
            <td>Subtotal</td>
            <td class="right">{{ number_format((float)$order->total, 2) }}</td>
        </tr>
        <tr>
            <td>VAT</td>
            <td class="right">{{ number_format((float)($order->vat ?? 0), 2) }}</td>
        </tr>
        <tr>
            <td>Discount</td>
            <td class="right">{{ number_format((float)($order->discount_amount ?? 0), 2) }}</td>
        </tr>
        <tr>
            <td><strong>Grand Total</strong></td>
            <td class="right"><strong>{{ number_format((float)$order->grand_total, 2) }}</strong></td>
        </tr>
    </table>

    <div class="hr"></div>

    <div class="center small">Thank you</div>
</body>
</html>
