@extends('pos::layouts.master')

@section('pos_title', 'Cashier Performance')
@section('pos_header_title', 'Cashier Performance')
@section('pos_header_subtitle', 'POS >> Reports')

@section('pos_body')
    <div class="crancy-table crancy-table--v3 mg-top-30">
        <div class="crancy-customer-filter">
            <div class="crancy-customer-filter__single crancy-customer-filter__single--csearch d-flex items-center justify-between create_new_btn_box">
                <div class="crancy-header__form crancy-header__form--customer create_new_btn_inline_box">
                    <h4 class="crancy-product-card__title">Cashier Performance</h4>
                    <div class="d-flex gap-2">
                        <a href="{{ route('pos.reports.index') }}" class="crancy-btn"><i class="fas fa-arrow-left"></i> Back</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="table-responsive mt-3">
            <table class="crancy-table__main crancy-table__main-v3 dataTable no-footer" id="dataTable">
                <thead class="crancy-table__head">
                <tr>
                    <th class="crancy-table__column-2 crancy-table__h2 sorting">Cashier</th>
                    <th class="crancy-table__column-2 crancy-table__h2 sorting text-end">Orders</th>
                    <th class="crancy-table__column-2 crancy-table__h2 sorting text-end">Gross Sales</th>
                </tr>
                </thead>
                <tbody class="crancy-table__body">
                @foreach($rows as $r)
                    <tr class="odd">
                        <td class="crancy-table__column-2 crancy-table__data-2"><h4 class="crancy-table__product-title">{{ $r->cashier_id }}</h4></td>
                        <td class="crancy-table__column-2 crancy-table__data-2 text-end"><h4 class="crancy-table__product-title">{{ $r->orders_count }}</h4></td>
                        <td class="crancy-table__column-2 crancy-table__data-2 text-end"><h4 class="crancy-table__product-title">{{ number_format((float)$r->gross_sales,2) }}</h4></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

