@extends('pos::layouts.master')

@section('pos_title', 'Order Details')
@section('pos_header_title', 'Order Details')
@section('pos_header_subtitle', 'POS >> Orders')

@section('pos_body')
    <div class="crancy-table crancy-table--v3 mg-top-30">
        <div class="crancy-customer-filter">
            <div class="crancy-customer-filter__single crancy-customer-filter__single--csearch d-flex items-center justify-between create_new_btn_box">
                <div class="crancy-header__form crancy-header__form--customer create_new_btn_inline_box">
                    <h4 class="crancy-product-card__title">Order #{{ $order->id }}</h4>
                    <div class="d-flex gap-2">
                        <a class="crancy-btn" href="{{ route('pos.orders.receipt', $order->id) }}"><i class="fas fa-receipt"></i> Receipt</a>
                        <a class="crancy-btn" href="{{ route('pos.sale.create') }}"><i class="fas fa-cash-register"></i> New Sale</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="pos-split mt-3">
            <div class="pos-kpi-card">
                <div class="fw-bold mb-2">Summary</div>
                <div class="pos-product-meta"><strong>Receipt:</strong> {{ $order->receipt_number ?? '-' }}</div>
                <div class="pos-product-meta"><strong>Payment:</strong> {{ $order->payment_status }}</div>
                <div class="pos-product-meta"><strong>Total:</strong> {{ number_format((float)$order->grand_total,2) }}</div>
                <div class="pos-product-meta"><strong>Paid at:</strong> {{ $order->paid_at ? \Carbon\Carbon::parse($order->paid_at)->format('M d, Y h:i A') : '-' }}</div>

                <div class="mt-3">
                    <div class="fw-bold mb-2">Items</div>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                            <tr>
                                <th>Product</th>
                                <th width="90">Qty</th>
                                <th width="120" class="text-end">Total</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($order->items as $item)
                                <tr>
                                    <td>{{ $item->product?->name ?? ('#'.$item->product_id) }}</td>
                                    <td>{{ $item->qty }}</td>
                                    <td class="text-end">{{ number_format((float)$item->total,2) }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="pos-kpi-card">
                <div class="fw-bold mb-2">Refund</div>
                <div class="text-muted mb-2">Process refund for this order (max up to paid amount).</div>
                <form method="post" action="{{ route('pos.refund.store', $order->id) }}">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label">Refund amount</label>
                        <input class="form-control" name="refund_amount" type="number" step="0.01" min="0.01" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Method</label>
                        <select class="form-control" name="refund_method">
                            <option value="cash" {{ ($tenderType ?? 'cash') === 'cash' ? 'selected' : '' }}>Cash</option>
                            <option value="card_external" {{ ($tenderType ?? '') === 'card_external' ? 'selected' : '' }}>Card (External)</option>
                            <option value="bank_transfer" {{ ($tenderType ?? '') === 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                            <option value="other" {{ ($tenderType ?? '') === 'other' ? 'selected' : '' }}>Other</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Reason</label>
                        <input class="form-control" name="reason" placeholder="Optional">
                    </div>
                    <button class="crancy-btn delete_danger_btn"><i class="fas fa-undo"></i> Process Refund</button>
                </form>
            </div>
        </div>
    </div>
@endsection
