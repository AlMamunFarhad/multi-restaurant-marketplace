@extends('pos::layouts.master')

@section('pos_title', 'POS Dashboard')
@section('pos_header_title', 'POS Dashboard')
@section('pos_header_subtitle', 'Restaurant Panel >> POS')

@section('pos_body')
    <div class="crancy-table crancy-table--v3 mg-top-30">
        <div class="crancy-customer-filter">
            <div class="crancy-customer-filter__single crancy-customer-filter__single--csearch d-flex items-center justify-between create_new_btn_box">
                <div class="crancy-header__form crancy-header__form--customer create_new_btn_inline_box">
                    <h4 class="crancy-product-card__title">POS Overview</h4>
                    <div class="d-flex gap-2">
                        <a href="{{ route('pos.sale.create') }}" class="crancy-btn"><i class="fas fa-cash-register"></i> New Sale</a>
                        <a href="{{ route('pos.shift.index') }}" class="crancy-btn"><i class="fas fa-user-clock"></i> Shift</a>
                        <a href="{{ route('pos.reports.index') }}" class="crancy-btn"><i class="fas fa-chart-line"></i> Reports</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="pos-kpi mt-3">
            <div class="pos-kpi-card">
                <div class="pos-kpi-label">Shift Status</div>
                @if($openShift)
                    <div class="pos-kpi-value">Open</div>
                    <div class="pos-product-meta">Shift #{{ $openShift->id }} • Opened {{ $openShift->opened_at }}</div>
                @else
                    <div class="pos-kpi-value">Closed</div>
                    <div class="pos-product-meta">No open shift</div>
                @endif
            </div>

            <div class="pos-kpi-card">
                <div class="pos-kpi-label">Today Orders</div>
                <div class="pos-kpi-value">{{ $todayOrders }}</div>
                <div class="pos-product-meta">POS channel orders</div>
            </div>

            <div class="pos-kpi-card">
                <div class="pos-kpi-label">Today Sales</div>
                <div class="pos-kpi-value">{{ number_format((float)$todaySales, 2) }}</div>
                <div class="pos-product-meta">Gross sales (POS)</div>
            </div>
        </div>
    </div>
@endsection
