@extends('pos::layouts.master')

@section('pos_title', 'Shift Report')
@section('pos_header_title', 'Shift Report')
@section('pos_header_subtitle', 'POS >> Reports')

@section('pos_body')
    <div class="crancy-table crancy-table--v3 mg-top-30">
        <div class="crancy-customer-filter">
            <div class="crancy-customer-filter__single crancy-customer-filter__single--csearch d-flex items-center justify-between create_new_btn_box">
                <div class="crancy-header__form crancy-header__form--customer create_new_btn_inline_box">
                    <h4 class="crancy-product-card__title">Shift Report</h4>
                    <div class="d-flex gap-2">
                        <a href="{{ route('pos.reports.index') }}" class="crancy-btn"><i class="fas fa-arrow-left"></i> Back</a>
                        <a href="{{ route('pos.sale.create') }}" class="crancy-btn"><i class="fas fa-cash-register"></i> New Sale</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="table-responsive mt-3">
            <table class="crancy-table__main crancy-table__main-v3 dataTable no-footer" id="dataTable">
                <thead class="crancy-table__head">
                <tr>
                    <th class="crancy-table__column-2 crancy-table__h2 sorting">ID</th>
                    <th class="crancy-table__column-2 crancy-table__h2 sorting">Cashier</th>
                    <th class="crancy-table__column-2 crancy-table__h2 sorting">Opened</th>
                    <th class="crancy-table__column-2 crancy-table__h2 sorting">Closed</th>
                    <th class="crancy-table__column-2 crancy-table__h2 sorting">Status</th>
                    <th class="crancy-table__column-2 crancy-table__h2 sorting text-end">Opening</th>
                    <th class="crancy-table__column-2 crancy-table__h2 sorting text-end">Expected</th>
                    <th class="crancy-table__column-2 crancy-table__h2 sorting text-end">Closing</th>
                    <th class="crancy-table__column-2 crancy-table__h2 sorting text-end">Variance</th>
                    <th class="crancy-table__column-2 crancy-table__h2 sorting text-end">Orders</th>
                    <th class="crancy-table__column-2 crancy-table__h2 sorting text-end">Total Sold</th>
                </tr>
                </thead>
                <tbody class="crancy-table__body">
                @foreach($shifts as $s)
                    <tr class="odd">
                        <td class="crancy-table__column-2 crancy-table__data-2"><h4 class="crancy-table__product-title">#{{ $s->id }}</h4></td>
                        <td class="crancy-table__column-2 crancy-table__data-2"><h4 class="crancy-table__product-title">{{ $s->cashier?->owner_name ?: ($s->cashier?->restaurant_name ?? 'N/A') }}</h4></td>
                        <td class="crancy-table__column-2 crancy-table__data-2"><h4 class="crancy-table__product-title">{{ $s->opened_at->format('M d, Y h:i A') }}</h4></td>
                        <td class="crancy-table__column-2 crancy-table__data-2"><h4 class="crancy-table__product-title">{{ $s->closed_at ? $s->closed_at->format('M d, Y h:i A') : '-' }}</h4></td>
                        <td class="crancy-table__column-2 crancy-table__data-2"><h4 class="crancy-table__product-title">{{ ucfirst($s->status) }}</h4></td>
                        <td class="crancy-table__column-2 crancy-table__data-2 text-end"><h4 class="crancy-table__product-title">{{ number_format((float)$s->opening_cash,2) }}</h4></td>
                        <td class="crancy-table__column-2 crancy-table__data-2 text-end"><h4 class="crancy-table__product-title">{{ $s->expected_cash !== null ? number_format((float)$s->expected_cash,2) : '-' }}</h4></td>
                        <td class="crancy-table__column-2 crancy-table__data-2 text-end"><h4 class="crancy-table__product-title">{{ $s->closing_cash !== null ? number_format((float)$s->closing_cash,2) : '-' }}</h4></td>
                        <td class="crancy-table__column-2 crancy-table__data-2 text-end"><h4 class="crancy-table__product-title">{{ $s->variance !== null ? number_format((float)$s->variance,2) : '-' }}</h4></td>
                        <td class="crancy-table__column-2 crancy-table__data-2 text-end"><h4 class="crancy-table__product-title">{{ $s->orders_count ?? 0 }}</h4></td>
                        <td class="crancy-table__column-2 crancy-table__data-2 text-end"><h4 class="crancy-table__product-title">{{ number_format((float)($s->total_sold ?? 0), 2) }}</h4></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

