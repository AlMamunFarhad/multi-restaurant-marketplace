<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Receipt {{ $order->receipt_number }}</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 20px 0;
            color: #111;
            background: #f1f5f9;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }

        .receipt-card {
            width: 340px; /* Standard 80mm thermal receipt representation */
            background: #ffffff;
            padding: 24px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            border-radius: 8px;
            margin-bottom: 20px;
            position: relative;
        }

        .center {
            text-align: center;
        }

        .hr {
            border: none;
            border-top: 1px dashed #777;
            margin: 10px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 3px 0;
            vertical-align: top;
        }

        .right {
            text-align: right;
        }

        .small {
            font-size: 11px;
            color: #555;
        }

        .bold {
            font-weight: bold;
        }

        .no-print {}

        .badge-paid {
            background: #dcfce7;
            color: #16a34a;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: 700;
        }

        .badge-partial {
            background: #fef3c7;
            color: #d97706;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: 700;
        }

        .badge-other {
            background: #fee2e2;
            color: #dc2626;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: 700;
        }

        @media print {
            .no-print {
                display: none !important;
            }

            body {
                background: #ffffff !important;
                padding: 0 !important;
                display: block !important;
                min-height: auto !important;
            }

            .receipt-card {
                width: 100% !important;
                border: none !important;
                box-shadow: none !important;
                padding: 0 !important;
                margin: 0 !important;
                border-radius: 0 !important;
            }
        }
    </style>
</head>

<body>

    {{-- Action buttons - hidden on print --}}
    <div class="center no-print" style="margin-bottom:15px;">
        <button onclick="window.print()"
            style="font-size:12px;padding:8px 16px;border:1px solid #cbd5e1;border-radius:8px;background:#fff;cursor:pointer;font-weight:700;box-shadow:0 1px 2px rgba(0,0,0,0.05);transition:all 0.2s;">🖨
            Print Receipt</button>
        <a href="{{ route('pos.orders.show', $order->id) }}"
            style="font-size:12px;padding:8px 16px;border:1px solid #cbd5e1;border-radius:8px;background:#fff;cursor:pointer;text-decoration:none;color:#1e293b;margin-left:6px;display:inline-block;font-weight:700;box-shadow:0 1px 2px rgba(0,0,0,0.05);transition:all 0.2s;">📋
            Details</a>
        <a href="{{ route('pos.sale.create') }}"
            style="font-size:12px;padding:8px 16px;border:1px solid #cbd5e1;border-radius:8px;background:#fff;cursor:pointer;text-decoration:none;color:#1e293b;margin-left:6px;display:inline-block;font-weight:700;box-shadow:0 1px 2px rgba(0,0,0,0.05);transition:all 0.2s;">🛒
            New Sale</a>
    </div>

    <div class="receipt-card">
        {{-- Restaurant Header --}}
        <div class="center" style="margin-bottom:12px;">
            <div class="bold" style="font-size:16px;color:#1e293b;margin-bottom:4px;">{{ $restaurant->name ?? 'Restaurant' }}</div>
            @if ($restaurant->address ?? null)
                <div class="small" style="color:#64748b;margin-bottom:2px;">{{ $restaurant->address }}</div>
            @endif
            @if ($restaurant->phone ?? null)
                <div class="small" style="color:#64748b;">Tel: {{ $restaurant->phone }}</div>
            @endif
        </div>

        <div class="hr"></div>

        {{-- Order Info --}}
        <div class="small">
            <div><strong>Receipt:</strong> {{ $order->receipt_number ?? '#' . $order->id }}</div>
            <div><strong>Order:</strong> #{{ $order->id }}</div>
            <div><strong>Date:</strong> {{ $order->created_at ? $order->created_at->format('M d, Y h:i A') : '-' }}</div>
            <div>
                <strong>Cashier:</strong>
                {{ $order->posShift?->user_name ?? 'N/A' }}
                @if (!empty($order->posShift?->meta['cashier_user_id']))
                    (ID: {{ $order->posShift->meta['cashier_user_id'] }})
                @endif
            </div>
            <div><strong>Shift #:</strong> {{ $order->pos_shift_id ?? '-' }}</div>
            @if ($order->pos_terminal_id)
                <div><strong>Terminal:</strong> #{{ $order->pos_terminal_id }}</div>
            @endif
        </div>

        <div class="hr"></div>

        {{-- Items --}}
        <table>
            <tr>
                <td class="bold">Item</td>
                <td class="right bold">Total</td>
            </tr>
            @foreach ($order->items as $item)
                <tr>
                    <td>
                        {{ $item->product?->name ?? '#' . $item->product_id }}
                        <span class="small"> x{{ $item->qty }}</span>
                    </td>
                    <td class="right">{{ number_format((float) $item->total, 2) }}</td>
                </tr>
            @endforeach
        </table>

        <div class="hr"></div>
        {{-- Payment Breakdown --}}
        <div class="small bold" style="margin-bottom:3px;">Payment</div>
        <table class="small">
            @forelse($payments as $pay)
                <tr>
                    <td>{{ ucwords(str_replace('_', ' ', $pay->tender_type)) }}</td>
                    <td class="right">{{ number_format((float) $pay->amount, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="2">No payments captured</td>
                </tr>
            @endforelse
        </table>

        <div class="hr"></div>

        {{-- Totals --}}
        <table>
            <tr>
                <td>Subtotal</td>
                <td class="right">{{ number_format((float) $order->total, 2) }}</td>
            </tr>
            @if ((float) ($order->vat ?? 0) > 0)
                <tr>
                    <td>VAT</td>
                    <td class="right">{{ number_format((float) $order->vat, 2) }}</td>
                </tr>
            @endif
            @if ((float) ($order->discount_amount ?? 0) > 0)
                <tr>
                    <td>Discount</td>
                    <td class="right">- {{ number_format((float) $order->discount_amount, 2) }}</td>
                </tr>
            @endif
            <tr>
                <td class="bold" style="font-size:13px;">Grand Total</td>
                <td class="right bold" style="font-size:13px;">{{ number_format((float) $order->grand_total, 2) }}</td>
            </tr>
        </table>

        {{-- Due Customer Info (only if due) --}}
        @if ($order->pos_customer_name)
            <div class="hr"></div>
            <div class="small">
                <div class="bold" style="margin-bottom:2px;">Due Customer Info</div>
                <div><strong>Name:</strong> {{ $order->pos_customer_name }}</div>
                <div><strong>Phone:</strong> {{ $order->pos_customer_phone }}</div>
                @if ($order->pos_customer_address)
                    <div><strong>Address:</strong> {{ $order->pos_customer_address }}</div>
                @endif
            </div>
        @endif

        <div class="hr"></div>
        <div class="center small" style="color:#64748b;">Thank you for your order!</div>
    </div>

    <script>
        // Clear POS cache upon successful receipt load
        try {
            localStorage.removeItem('pos_cart_cache');
            localStorage.removeItem('pos_payments_cache');
            localStorage.removeItem('pos_vat_cache');
            localStorage.removeItem('pos_discount_cache');
        } catch (e) {}
    </script>
</body>

</html>
