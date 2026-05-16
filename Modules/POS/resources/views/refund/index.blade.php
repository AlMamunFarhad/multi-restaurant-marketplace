@extends('pos::layouts.master')

@section('pos_title', 'Refunds')
@section('pos_header_title', 'Refunds')
@section('pos_header_subtitle', 'POS >> Refunds')

@section('pos_body')
    <div class="crancy-table crancy-table--v3 mg-top-30">
        <div class="crancy-customer-filter">
            <div class="crancy-customer-filter__single crancy-customer-filter__single--csearch d-flex items-center justify-between create_new_btn_box">
                <div class="crancy-header__form crancy-header__form--customer create_new_btn_inline_box">
                    <h4 class="crancy-product-card__title">Refunds</h4>
                    <div class="d-flex gap-2">
                        <a href="{{ route('pos.sale.create') }}" class="crancy-btn"><i class="fas fa-cash-register"></i> New Sale</a>
                        <a href="{{ route('pos.reports.index') }}" class="crancy-btn"><i class="fas fa-chart-line"></i> Reports</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="alert alert-info mt-3 mb-0">Open an order and use the refund form from the order page.</div>
    </div>
@endsection
