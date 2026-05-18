@extends('pos::layouts.master')

@section('pos_title', 'Due Customers Report')
@section('pos_header_title', 'Due Customers Report')
@section('pos_header_subtitle', 'POS >> Reports >> Due Customers')

@section('pos_body')
    <div class="crancy-table crancy-table--v3 mg-top-30">
        <div class="crancy-customer-filter">
            <div class="crancy-customer-filter__single crancy-customer-filter__single--csearch d-flex items-center justify-between create_new_btn_box">
                <div class="crancy-header__form crancy-header__form--customer create_new_btn_inline_box">
                    <h4 class="crancy-product-card__title">Due Customers</h4>
                    <div class="d-flex gap-2">
                        <a href="{{ route('pos.reports.index') }}" class="crancy-btn"><i class="fas fa-arrow-left"></i> Back</a>
                        <a href="{{ route('pos.sale.create') }}" class="crancy-btn"><i class="fas fa-cash-register"></i> New Sale</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="pos-kpi-card mt-3">
            <form id="due-filter-form" method="get" action="{{ route('pos.reports.due_customers') }}" class="d-flex gap-2 flex-wrap">
                <div>
                    <label class="form-label">Search</label>
                    <input id="due-search-q" class="form-control" type="text" name="q" value="{{ $q }}" placeholder="Name, Phone, Receipt, Order #" style="min-width: 220px;" autocomplete="off">
                </div>
                <div>
                    <label class="form-label">From</label>
                    <input class="form-control" type="date" name="from" value="{{ $from }}" onchange="document.getElementById('due-filter-form').submit()">
                </div>
                <div>
                    <label class="form-label">To</label>
                    <input class="form-control" type="date" name="to" value="{{ $to }}" onchange="document.getElementById('due-filter-form').submit()">
                </div>
                @if($q || $from || $to)
                <div style="align-self:end;">
                    <a href="{{ route('pos.reports.due_customers') }}" class="crancy-btn delete_danger_btn"><i class="fas fa-times"></i> Clear</a>
                </div>
                @endif
            </form>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const form = document.getElementById('due-filter-form');
                const qInput = document.getElementById('due-search-q');
                let timer;

                if (qInput && form) {
                    qInput.addEventListener('input', function() {
                        clearTimeout(timer);
                        timer = setTimeout(function() {
                            form.submit();
                        }, 700); // 700ms debounce
                    });

                    // Ensure pressing Enter submits natively immediately
                    qInput.addEventListener('keydown', function(e) {
                        if (e.key === 'Enter') {
                            e.preventDefault();
                            clearTimeout(timer);
                            form.submit();
                        }
                    });

                    // Focus back on search input and restore cursor position
                    if (qInput.value) {
                        qInput.focus();
                        const len = qInput.value.length;
                        qInput.setSelectionRange(len, len);
                    }
                }
            });
        </script>

        <div class="pos-kpi-card mt-3">
            <div class="table-responsive">
                <table class="table table-sm table-striped">
                    <thead>
                    <tr>
                        <th>Customer Name</th>
                        <th>Phone</th>
                        <th>Address</th>
                        <th>Order # / Receipt</th>
                        <th class="text-end">Total Amount</th>
                        <th class="text-end text-success">Paid Amount</th>
                        <th class="text-end text-danger">Due Amount</th>
                        <th>Cashier / User</th>
                        <th>Date</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($dueOrders as $o)
                        <tr>
                            <td>{{ $o->pos_customer_name ?? 'N/A' }}</td>
                            <td>{{ $o->pos_customer_phone ?? '-' }}</td>
                            <td>{{ $o->pos_customer_address ?? '-' }}</td>
                            <td><a href="{{ route('pos.orders.show', $o->id) }}">#{{ $o->id }}</a> / {{ $o->receipt_number ?? '-' }}</td>
                            <td class="text-end">{{ number_format((float)$o->grand_total, 2) }}</td>
                            <td class="text-end text-success">{{ number_format((float)$o->paid_amount, 2) }}</td>
                            <td class="text-end text-danger fw-bold">{{ number_format((float)$o->due_amount, 2) }}</td>
                            <td>{{ $o->posShift?->user_name ?? 'Cashier' }}</td>
                            <td>{{ $o->created_at->format('M d, Y h:i A') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">No due customers found.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $dueOrders->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
@endsection
