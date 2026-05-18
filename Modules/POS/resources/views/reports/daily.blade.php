@extends('pos::layouts.master')

@section('pos_title', 'Daily Sales')
@section('pos_header_title', 'Daily Sales')
@section('pos_header_subtitle', 'POS >> Reports')

@section('pos_body')
    <div class="crancy-table crancy-table--v3 mg-top-30">
        <div class="crancy-customer-filter">
            <div
                class="crancy-customer-filter__single crancy-customer-filter__single--csearch d-flex items-center justify-between create_new_btn_box">
                <div class="crancy-header__form crancy-header__form--customer create_new_btn_inline_box">
                    <h4 class="crancy-product-card__title">Daily Sales</h4>
                    <div class="d-flex gap-2">
                        <a href="{{ route('pos.reports.index') }}" class="crancy-btn"><i class="fas fa-arrow-left"></i>
                            Back</a>
                    </div>
                </div>
            </div>
        </div>

        <form id="daily-filter-form" class="d-flex gap-2 mt-3" method="get">
            <input class="form-control" type="date" name="from" value="{{ $from }}" onchange="document.getElementById('daily-filter-form').submit()">
            <input class="form-control" type="date" name="to" value="{{ $to }}" onchange="document.getElementById('daily-filter-form').submit()">
        </form>

        <div class="table-responsive mt-3">
            <table class="crancy-table__main crancy-table__main-v3 dataTable no-footer" id="dataTable">
                <thead class="crancy-table__head">
                    <tr>
                        <th class="crancy-table__column-2 crancy-table__h2 sorting">Date</th>
                        <th class="crancy-table__column-2 crancy-table__h2 sorting text-end">Orders</th>
                        <th class="crancy-table__column-2 crancy-table__h2 sorting text-end">Gross Sales</th>
                    </tr>
                </thead>
                <tbody class="crancy-table__body">
                    @foreach ($rows as $r)
                        <tr class="odd">
                            <td class="crancy-table__column-2 crancy-table__data-2">
                                <h4 class="crancy-table__product-title">{{ \Carbon\Carbon::parse($r->d)->format('M d, Y') }}
                                </h4>
                            </td>
                            <td class="crancy-table__column-2 crancy-table__data-2 text-end">
                                <h4 class="crancy-table__product-title">{{ $r->orders_count }}</h4>
                            </td>
                            <td class="crancy-table__column-2 crancy-table__data-2 text-end">
                                <h4 class="crancy-table__product-title">{{ number_format((float) $r->gross_sales, 2) }}</h4>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
