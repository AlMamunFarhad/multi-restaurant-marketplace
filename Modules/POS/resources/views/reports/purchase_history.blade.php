@extends('pos::layouts.master')

@section('pos_title', 'Purchase History')
@section('pos_header_title', 'Purchase History')
@section('pos_header_subtitle', 'POS >> Reports >> Purchase History')

@section('pos_body')
    <div class="crancy-table crancy-table--v3 mg-top-30">
        <div class="crancy-customer-filter">
            <div
                class="crancy-customer-filter__single crancy-customer-filter__single--csearch d-flex items-center justify-between create_new_btn_box">
                <div class="crancy-header__form crancy-header__form--customer create_new_btn_inline_box">
                    <h4 class="crancy-product-card__title">Purchase History</h4>
                    <div class="d-flex gap-2">
                        <a href="{{ route('pos.reports.index') }}" class="crancy-btn"><i class="fas fa-arrow-left"></i>
                            Back</a>
                        <a href="{{ route('pos.sale.create') }}" class="crancy-btn"><i class="fas fa-cash-register"></i> New
                            Sale</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="pos-kpi mt-3">
            <div class="pos-kpi-card">
                <div class="pos-kpi-label">Total Due Amount</div>
                <div class="pos-kpi-value">{{ number_format((float) $totalDueAmount, 2) }}</div>
                <div class="pos-product-meta">{{ \Carbon\Carbon::parse($from)->format('M d, Y') }} to
                    {{ \Carbon\Carbon::parse($to)->format('M d, Y') }}</div>
            </div>
            <div class="pos-kpi-card">
                <div class="pos-kpi-label">Total Paid Amount</div>
                <div class="pos-kpi-value">{{ number_format((float) $totalPaidAmount, 2) }}</div>
                <div class="pos-product-meta">Captured payments</div>
            </div>
            <div class="pos-kpi-card">
                <div class="pos-kpi-label">Total Products Bought</div>
                <div class="pos-kpi-value">{{ (int) $totalProductsBought }}</div>
                <div class="pos-product-meta">Sum of item quantities</div>
            </div>
        </div>

        <div class="pos-kpi-card mt-3">
            <form id="purchase-history-form" method="get" action="{{ route('pos.reports.purchase_history') }}" class="d-flex gap-2 flex-wrap">
                <div>
                    <label class="form-label">From</label>
                    <input class="form-control" type="date" name="from" value="{{ $from }}" onchange="document.getElementById('purchase-history-form').submit()">
                </div>
                <div>
                    <label class="form-label">To</label>
                    <input class="form-control" type="date" name="to" value="{{ $to }}" onchange="document.getElementById('purchase-history-form').submit()">
                </div>
            </form>
        </div>

        <div class="pos-split mt-3">
            <div class="pos-kpi-card">
                <div class="fw-bold mb-2">Purchased Products</div>
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th width="90">Qty</th>
                                <th width="120" class="text-end">Avg Price</th>
                                <th width="120" class="text-end">Total</th>
                                <th width="90" class="text-end">Orders</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($purchasedProducts as $p)
                                <tr>
                                    <td>{{ $p['name'] }}</td>
                                    <td>{{ (int) $p['qty'] }}</td>
                                    <td class="text-end">{{ number_format((float) $p['avg_price'], 2) }}</td>
                                    <td class="text-end">{{ number_format((float) $p['total'], 2) }}</td>
                                    <td class="text-end">{{ (int) $p['orders_count'] }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-muted">No purchases found for this period.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="pos-kpi-card">
                <div class="fw-bold mb-2">Recent Orders</div>
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Receipt</th>
                                <th>Payment</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orders as $o)
                                <tr>
                                    <td><a href="{{ route('pos.orders.show', $o->id) }}">{{ $o->id }}</a></td>
                                    <td>{{ $o->receipt_number ?? '-' }}</td>
                                    <td>{{ $o->payment_status }}</td>
                                    <td class="text-end">{{ number_format((float) $o->grand_total, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-muted">No orders found for this period.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
