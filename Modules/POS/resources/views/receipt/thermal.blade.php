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
            padding: 10px;
            color: #111;
        }

        .center {
            text-align: center;
        }

        .hr {
            border: none;
            border-top: 1px dashed #555;
            margin: 8px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 2px 0;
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
            padding: 1px 6px;
            border-radius: 4px;
            font-size: 10px;
        }

        .badge-partial {
            background: #fef3c7;
            color: #d97706;
            padding: 1px 6px;
            border-radius: 4px;
            font-size: 10px;
        }

        .badge-other {
            background: #fee2e2;
            color: #dc2626;
            padding: 1px 6px;
            border-radius: 4px;
            font-size: 10px;
        }

        @media print {
            .no-print {
                display: none !important;
            }

            body {
                padding: 0;
            }
        }
    </style>
</head>

<body>

    {{-- Action buttons - hidden on print --}}
    <div class="center no-print" style="margin-bottom:10px;">
        <button onclick="window.print()"
            style="font-size:12px;padding:6px 12px;border:1px solid #ddd;border-radius:8px;background:#fff;cursor:pointer;">🖨
            Print</button>
        <a href="{{ route('pos.orders.show', $order->id) }}"
            style="font-size:12px;padding:6px 12px;border:1px solid #ddd;border-radius:8px;background:#fff;cursor:pointer;text-decoration:none;color:#111;margin-left:6px;display:inline-block;">📋
            Order Details</a>
        <a href="{{ route('pos.sale.create') }}"
            style="font-size:12px;padding:6px 12px;border:1px solid #ddd;border-radius:8px;background:#fff;cursor:pointer;text-decoration:none;color:#111;margin-left:6px;display:inline-block;">🛒
            New Sale</a>
    </div>

    {{-- Restaurant Header --}}
    <div style="margin-bottom:6px;">
        <div class="bold" style="font-size:14px;">{{ $restaurant->name ?? 'Restaurant' }}</div>
        @if ($restaurant->address ?? null)
            <div class="small">{{ $restaurant->address }}</div>
        @endif
        @if ($restaurant->phone ?? null)
            <div class="small">Tel: {{ $restaurant->phone }}</div>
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
                <td colspan="2">-</td>
            </tr>
        @endforelse
        @if ((float) ($order->paid_amount ?? 0) > 0)
            <tr>
                <td class="bold">Total Paid</td>
                <td class="right bold">{{ number_format((float) $order->paid_amount, 2) }}</td>
            </tr>
        @endif
        @if ((float) ($order->due_amount ?? 0) > 0)
            <tr>
                <td class="bold" style="color:#dc2626;">Due Amount</td>
                <td class="right bold" style="color:#dc2626;">{{ number_format((float) $order->due_amount, 2) }}</td>
            </tr>
        @endif
    </table>

    {{-- Payment Status --}}
    <div style="margin-top:6px;">
        <strong>Status:</strong>
        @if ($order->payment_status === 'success')
            <span class="badge-paid">Fully Paid</span>
        @elseif($order->payment_status === 'partial')
            <span class="badge-partial">Partial Payment</span>
        @else
            <span class="badge-other">{{ ucfirst($order->payment_status) }}</span>
        @endif
    </div>

    {{-- Due Customer Info (only if due) --}}
    {{-- @if ($order->pos_customer_name)
        <div class="hr"></div>
        <div class="small">
            <div class="bold" style="margin-bottom:2px;">Due Customer Info</div>
            <div><strong>Name:</strong> {{ $order->pos_customer_name }}</div>
            <div><strong>Phone:</strong> {{ $order->pos_customer_phone }}</div>
            @if ($order->pos_customer_address)
                <div><strong>Address:</strong> {{ $order->pos_customer_address }}</div>
            @endif
        </div>
    @endif --}}

    <div class="hr"></div>
    <div class="center small">Thank you for your order!</div>

</body>

</html>
