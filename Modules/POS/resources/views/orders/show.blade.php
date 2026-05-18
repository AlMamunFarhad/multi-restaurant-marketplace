@extends('pos::layouts.master')

@section('pos_title', 'Order Details')
@section('pos_header_title', 'Order Details')
@section('pos_header_subtitle', 'POS >> Orders')

@section('pos_body')
    <div class="crancy-table crancy-table--v3 mg-top-30">
        <div class="crancy-customer-filter">
            <div
                class="crancy-customer-filter__single crancy-customer-filter__single--csearch d-flex items-center justify-between create_new_btn_box">
                <div class="crancy-header__form crancy-header__form--customer create_new_btn_inline_box">
                    <h4 class="crancy-product-card__title">Order #{{ $order->id }}</h4>
                    <div class="d-flex gap-2">
                        <a class="crancy-btn" href="{{ route('pos.orders.receipt', $order->id) }}"><i
                                class="fas fa-receipt"></i> Receipt</a>
                        <a class="crancy-btn" href="{{ route('pos.sale.create') }}"><i class="fas fa-cash-register"></i> New
                            Sale</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="pos-split mt-3">
            <div class="pos-kpi-card">
                <div class="fw-bold mb-2">Summary</div>
                <div class="pos-product-meta"><strong>Receipt:</strong> {{ $order->receipt_number ?? '-' }}</div>
                <div class="pos-product-meta">
                    <strong>Payment:</strong>
                    @if ($order->payment_status === 'success')
                        <span class="badge ms-1" style="background:#dcfce7; color:#16a34a;">Fully Paid</span>
                    @elseif($order->payment_status === 'partial')
                        <span class="badge ms-1" style="background:#fef3c7; color:#d97706;">Partial Payment</span>
                    @else
                        <span class="badge ms-1"
                            style="background:#fee2e2; color:#dc2626;">{{ ucfirst($order->payment_status) }}</span>
                    @endif
                </div>
                <div class="pos-product-meta"><strong>Total:</strong> {{ number_format((float) $order->grand_total, 2) }}
                </div>
                <div class="pos-product-meta text-success"><strong>Paid:</strong>
                    {{ number_format((float) $order->paid_amount, 2) }}</div>
                <div class="pos-product-meta text-danger"><strong>Due:</strong>
                    {{ number_format((float) $order->due_amount, 2) }}</div>
                <div class="pos-product-meta">
                    <strong>{{ $order->payment_status === 'partial' ? 'Partial Payment At:' : 'Paid at:' }}</strong>
                    @php
                        $paymentDate = $order->paid_at ?? ($order->paid_amount > 0 ? $order->created_at : null);
                    @endphp
                    {{ $paymentDate ? \Carbon\Carbon::parse($paymentDate)->format('M d, Y h:i A') : '-' }}
                </div>

                @if ($order->pos_customer_name)
                    <div class="mt-3">
                        <div class="fw-bold mb-2">Customer Info</div>
                        <div class="pos-product-meta"><strong>Name:</strong> {{ $order->pos_customer_name }}</div>
                        <div class="pos-product-meta"><strong>Phone:</strong> {{ $order->pos_customer_phone }}</div>
                        <div class="pos-product-meta"><strong>Address:</strong> {{ $order->pos_customer_address }}</div>
                    </div>
                @endif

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
                                @foreach ($order->items as $item)
                                    <tr>
                                        <td>{{ $item->product?->name ?? '#' . $item->product_id }}</td>
                                        <td>{{ $item->qty }}</td>
                                        <td class="text-end">{{ number_format((float) $item->total, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="d-flex flex-column gap-4" style="gap: 24px; display: flex; flex-direction: column;">
                @if ((float) $order->due_amount > 0)
                    <div class="pos-kpi-card" style="background:#ffffff; border: 1px solid rgba(226, 232, 240, 0.8); border-top: 4px solid var(--pos-primary, #6366f1); border-radius: 12px; padding: 24px;">
                        <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                            <div class="d-flex align-items-center justify-content-center rounded-3" style="width: 36px; height: 36px; background: rgba(99, 102, 241, 0.1); color: var(--pos-primary, #6366f1);">
                                <i class="fas fa-hand-holding-usd" style="font-size: 18px;"></i>
                            </div>
                            <h5 class="fw-bold m-0" style="font-size: 15px; color: #1e293b;">Settle Due Balance</h5>
                        </div>
                        <div class="text-muted mb-3" style="font-size: 13px; line-height: 1.5;">This order has an outstanding balance of <strong class="text-danger">${{ number_format((float)$order->due_amount, 2) }}</strong>. Settle it below.</div>

                        <form method="post" action="{{ route('pos.orders.collect_due', $order->id) }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-bold" style="font-size: 12px; color: #475569; margin-bottom: 6px;">Amount to Receive ($)</label>
                                <input class="form-control" name="amount" type="number" step="0.01" min="0.01" max="{{ (float)$order->due_amount }}" value="{{ (float)$order->due_amount }}" required style="background:#ffffff !important; border-radius: 10px !important;">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold" style="font-size: 12px; color: #475569; margin-bottom: 6px;">Payment Option</label>
                                <select class="form-control form-select" name="tender_type" required style="background:#ffffff !important;">
                                    <option value="cash">💵 Cash</option>
                                    <option value="card_external">💳 Card (External)</option>
                                    <option value="bank_transfer">🏦 Bank Transfer</option>
                                    <option value="other">⚙️ Other</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold" style="font-size: 12px; color: #475569; margin-bottom: 6px;">Reference / Memo</label>
                                <input class="form-control" name="reference" placeholder="e.g. TXN-98432" style="background:#ffffff !important;">
                            </div>
                            <button type="submit" class="crancy-btn w-100 d-flex align-items-center justify-content-center gap-2 mt-3" style="background: linear-gradient(135deg, var(--pos-primary, #6366f1) 0%, var(--pos-primary-hover, #4f46e5) 100%) !important; color:#ffffff !important; border:none !important; font-weight:700; padding:12px; border-radius:10px; cursor:pointer; box-shadow: 0 4px 12px rgba(99, 102, 241, 0.2);">
                                <i class="fas fa-check-circle"></i> Settle Payment
                            </button>
                        </form>
                    </div>
                @endif

                <div class="pos-kpi-card" style="background:#ffffff; border: 1px solid rgba(226, 232, 240, 0.8); border-top: 4px solid #ef4444; border-radius: 12px; padding: 24px;">
                    <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                        <div class="d-flex align-items-center justify-content-center rounded-3" style="width: 36px; height: 36px; background: rgba(239, 68, 68, 0.1); color: #ef4444;">
                            <i class="fas fa-undo" style="font-size: 16px;"></i>
                        </div>
                        <h5 class="fw-bold m-0" style="font-size: 15px; color: #1e293b;">Process Refund</h5>
                    </div>
                    <div class="text-muted mb-3" style="font-size: 13px; line-height: 1.5;">Issue a full or partial refund for this order. Max allowed: <strong class="text-success">${{ number_format((float)$order->paid_amount, 2) }}</strong>.</div>
                    
                    <form method="post" action="{{ route('pos.refund.store', $order->id) }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-bold" style="font-size: 12px; color: #475569; margin-bottom: 6px;">Refund Amount ($)</label>
                            <input class="form-control" name="refund_amount" type="number" step="0.01" min="0.01" max="{{ (float)$order->paid_amount }}" required style="background:#ffffff !important; border-radius: 10px !important;">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold" style="font-size: 12px; color: #475569; margin-bottom: 6px;">Refund Method</label>
                            <select class="form-control form-select" name="refund_method" style="background:#ffffff !important;">
                                <option value="cash" {{ ($tenderType ?? 'cash') === 'cash' ? 'selected' : '' }}>💵 Cash</option>
                                <option value="card_external" {{ ($tenderType ?? '') === 'card_external' ? 'selected' : '' }}>💳 Card (External)</option>
                                <option value="bank_transfer" {{ ($tenderType ?? '') === 'bank_transfer' ? 'selected' : '' }}>🏦 Bank Transfer</option>
                                <option value="other" {{ ($tenderType ?? '') === 'other' ? 'selected' : '' }}>⚙️ Other</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold" style="font-size: 12px; color: #475569; margin-bottom: 6px;">Reason for Refund</label>
                            <input class="form-control" name="reason" placeholder="Optional notes" style="background:#ffffff !important;">
                        </div>
                        <button type="submit" class="crancy-btn delete_danger_btn w-100 d-flex align-items-center justify-content-center gap-2 mt-3" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%) !important; color:#ffffff !important; border:none !important; font-weight:700; padding:12px; border-radius:10px; cursor:pointer; box-shadow: 0 4px 12px rgba(239,68,68,0.2);">
                            <i class="fas fa-undo"></i> Issue Refund
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
