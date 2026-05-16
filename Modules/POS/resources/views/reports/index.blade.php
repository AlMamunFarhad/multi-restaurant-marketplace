@extends('pos::layouts.master')

@section('pos_title', 'Reports')
@section('pos_header_title', 'Reports')
@section('pos_header_subtitle', 'POS >> Analytics')

@section('pos_body')
    <div class="crancy-table crancy-table--v3 mg-top-30">
        <div class="crancy-customer-filter">
            <div class="crancy-customer-filter__single crancy-customer-filter__single--csearch d-flex items-center justify-between create_new_btn_box">
                <div class="crancy-header__form crancy-header__form--customer create_new_btn_inline_box">
                    <h4 class="crancy-product-card__title">Reports</h4>
                    <div class="d-flex gap-2">
                        <a href="{{ route('pos.sale.create') }}" class="crancy-btn"><i class="fas fa-cash-register"></i> New Sale</a>
                        <a href="{{ route('pos.dashboard') }}" class="crancy-btn"><i class="fas fa-home"></i> Dashboard</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="pos-kpi mt-3">
            <a class="pos-kpi-card" href="{{ route('pos.reports.shift') }}" style="text-decoration:none;color:inherit;">
                <div class="pos-kpi-label">Shift Report</div>
                <div class="pos-kpi-value"><i class="fas fa-user-clock"></i></div>
                <div class="pos-product-meta">Open/close, expected cash, variance</div>
            </a>
            <a class="pos-kpi-card" href="{{ route('pos.reports.daily') }}" style="text-decoration:none;color:inherit;">
                <div class="pos-kpi-label">Daily Sales</div>
                <div class="pos-kpi-value"><i class="fas fa-calendar-day"></i></div>
                <div class="pos-product-meta">Orders & gross sales by day</div>
            </a>
            <a class="pos-kpi-card" href="{{ route('pos.reports.cashiers') }}" style="text-decoration:none;color:inherit;">
                <div class="pos-kpi-label">Cashier Performance</div>
                <div class="pos-kpi-value"><i class="fas fa-user"></i></div>
                <div class="pos-product-meta">Sales by cashier</div>
            </a>
            <a class="pos-kpi-card" href="{{ route('pos.reports.payments') }}" style="text-decoration:none;color:inherit;">
                <div class="pos-kpi-label">Payment Breakdown</div>
                <div class="pos-kpi-value"><i class="fas fa-coins"></i></div>
                <div class="pos-product-meta">Totals by tender type</div>
            </a>
        </div>
    </div>
@endsection
