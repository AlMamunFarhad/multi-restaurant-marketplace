@extends('pos::layouts.master')

@section('pos_title', 'Refunded Orders Report')
@section('pos_header_title', 'Refunded Orders Report')
@section('pos_header_subtitle', 'POS >> Reports >> Refunded Orders')

@section('pos_body')
    <div class="crancy-table crancy-table--v3 mg-top-30">
        <div class="crancy-customer-filter">
            <div class="crancy-customer-filter__single crancy-customer-filter__single--csearch d-flex items-center justify-between create_new_btn_box">
                <div class="crancy-header__form crancy-header__form--customer create_new_btn_inline_box">
                    <h4 class="crancy-product-card__title">Refunded Orders</h4>
                    <div class="d-flex gap-2">
                        <a href="{{ route('pos.reports.index') }}" class="crancy-btn"><i class="fas fa-arrow-left"></i> Back</a>
                        <a href="{{ route('pos.sale.create') }}" class="crancy-btn"><i class="fas fa-cash-register"></i> New Sale</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="pos-filter-card mt-3" style="background:#ffffff; border-radius:16px; padding:20px; border: 1px solid rgba(226, 232, 240, 0.8);">
            <form id="refund-filter-form" method="get" action="{{ route('pos.reports.refunds') }}" class="d-flex gap-3 flex-wrap align-items-end">
                <div>
                    <label class="pos-filter-label" style="font-size:13px; font-weight:600; color:#475569; margin-bottom:8px; display:block;">From</label>
                    <input class="form-control pos-input" type="date" name="from" value="{{ $from }}" onchange="document.getElementById('refund-filter-form').submit()">
                </div>
                <div>
                    <label class="pos-filter-label" style="font-size:13px; font-weight:600; color:#475569; margin-bottom:8px; display:block;">To</label>
                    <input class="form-control pos-input" type="date" name="to" value="{{ $to }}" onchange="document.getElementById('refund-filter-form').submit()">
                </div>
                @if($from !== now()->subDays(30)->toDateString() || $to !== now()->toDateString())
                <div>
                    <a href="{{ route('pos.reports.refunds') }}" class="crancy-btn text-danger border-danger" style="background:transparent; border: 1px solid #ef4444 !important; color:#ef4444 !important;"><i class="fas fa-times"></i> Clear</a>
                </div>
                @endif
            </form>
        </div>

        <div class="pos-kpi-card mt-3" style="background:#ffffff; border-radius:16px; padding:24px; border: 1px solid rgba(226, 232, 240, 0.8); box-shadow: 0 10px 20px -5px rgba(0,0,0,0.05);">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead>
                        <tr style="background:#f8fafc;">
                            <th style="padding:16px; font-weight:700; color:#64748b; font-size:12px; text-transform:uppercase; letter-spacing:0.05em; border-bottom:2px solid #e2e8f0;">Refund ID</th>
                            <th style="padding:16px; font-weight:700; color:#64748b; font-size:12px; text-transform:uppercase; letter-spacing:0.05em; border-bottom:2px solid #e2e8f0;">Order # / Receipt</th>
                            <th style="padding:16px; font-weight:700; color:#64748b; font-size:12px; text-transform:uppercase; letter-spacing:0.05em; border-bottom:2px solid #e2e8f0;" class="text-end">Refunded Amount</th>
                            <th style="padding:16px; font-weight:700; color:#64748b; font-size:12px; text-transform:uppercase; letter-spacing:0.05em; border-bottom:2px solid #e2e8f0;" class="text-end">Original Total</th>
                            <th style="padding:16px; font-weight:700; color:#64748b; font-size:12px; text-transform:uppercase; letter-spacing:0.05em; border-bottom:2px solid #e2e8f0;">Refund Method</th>
                            <th style="padding:16px; font-weight:700; color:#64748b; font-size:12px; text-transform:uppercase; letter-spacing:0.05em; border-bottom:2px solid #e2e8f0;">Reason</th>
                            <th style="padding:16px; font-weight:700; color:#64748b; font-size:12px; text-transform:uppercase; letter-spacing:0.05em; border-bottom:2px solid #e2e8f0;">Status</th>
                            <th style="padding:16px; font-weight:700; color:#64748b; font-size:12px; text-transform:uppercase; letter-spacing:0.05em; border-bottom:2px solid #e2e8f0;">Processed By</th>
                            <th style="padding:16px; font-weight:700; color:#64748b; font-size:12px; text-transform:uppercase; letter-spacing:0.05em; border-bottom:2px solid #e2e8f0;">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($refunds as $rf)
                            <tr>
                                <td style="padding:16px; font-weight:600; color:#1e293b;">#{{ $rf->id }}</td>
                                <td style="padding:16px;">
                                    <a href="{{ route('pos.orders.show', $rf->order_id) }}" class="fw-bold" style="color:var(--pos-primary, #ea580c); text-decoration:none;">#{{ $rf->order_id }}</a>
                                    @if($rf->order?->receipt_number)
                                        <div class="text-muted" style="font-size:12px;">{{ $rf->order->receipt_number }}</div>
                                    @endif
                                </td>
                                <td style="padding:16px;" class="text-end fw-bold text-danger">-{{ number_format((float)$rf->refund_amount, 2) }}</td>
                                <td style="padding:16px;" class="text-end text-muted">{{ number_format((float)($rf->order?->grand_total ?: 0), 2) }}</td>
                                <td style="padding:16px;">
                                    <span class="pos-badge badge bg-info" style="font-size:11px; padding:4px 8px;">
                                        {{ ucwords(str_replace('_', ' ', $rf->refund_method ?: 'cash')) }}
                                    </span>
                                </td>
                                <td style="padding:16px; max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                    {{ $rf->reason ?: '-' }}
                                </td>
                                <td style="padding:16px;">
                                    @if($rf->status === 'processed')
                                        <span class="pos-badge badge bg-success" style="font-size:11px; padding:4px 8px;">Success</span>
                                    @else
                                        <span class="pos-badge badge bg-danger" style="font-size:11px; padding:4px 8px;">{{ ucfirst($rf->status) }}</span>
                                    @endif
                                </td>
                                <td style="padding:16px;">
                                    {{ $rf->posShift?->user_name ?: ($rf->cashier?->name ?: 'Admin') }}
                                </td>
                                <td style="padding:16px; font-size:13px; color:#64748b;">
                                    {{ $rf->processed_at ? $rf->processed_at->format('M d, Y h:i A') : $rf->created_at->format('M d, Y h:i A') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-5" style="font-size:15px;">
                                    <div class="mb-2"><i class="fas fa-undo-alt fa-2x" style="color:#cbd5e1;"></i></div>
                                    No refunds processed during this period.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $refunds->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
@endsection
