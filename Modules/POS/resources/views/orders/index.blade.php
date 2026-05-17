@extends('pos::layouts.master')

@section('pos_title', 'Orders')
@section('pos_header_title', 'Orders')
@section('pos_header_subtitle', 'POS >> Orders')

@section('pos_body')
    <div class="crancy-table crancy-table--v3 mg-top-30">
        <div class="crancy-customer-filter">
            <div
                class="crancy-customer-filter__single crancy-customer-filter__single--csearch d-flex items-center justify-between create_new_btn_box">
                <div class="crancy-header__form crancy-header__form--customer create_new_btn_inline_box">
                    <h4 class="crancy-product-card__title">Order History</h4>
                    <div class="d-flex gap-2">
                        <a href="{{ route('pos.sale.create') }}" class="crancy-btn"
                            style="background: linear-gradient(135deg, #6366f1, #4f46e5); color: white; border: none; box-shadow: 0 4px 12px rgba(99,102,241,0.3);"><i
                                class="fas fa-cash-register"></i> New Sale</a>
                        <a href="{{ route('pos.dashboard') }}" class="crancy-btn bg-white border text-dark"><i
                                class="fas fa-home text-primary"></i> Dashboard</a>
                        <a href="{{ route('pos.reports.index') }}" class="crancy-btn bg-white border text-dark"><i
                                class="fas fa-chart-line text-success"></i> Reports</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="pos-filter-card mt-3">
            <form method="get" action="{{ route('pos.orders.index') }}" id="pos-orders-filter">
                <div class="pos-filter-grid">
                    <div>
                        <div class="pos-filter-label">From Date</div>
                        <input class="pos-input w-100" type="date" name="from" id="pos-orders-from"
                            value="{{ $from }}">
                    </div>
                    <div>
                        <div class="pos-filter-label">To Date</div>
                        <input class="pos-input w-100" type="date" name="to" id="pos-orders-to"
                            value="{{ $to }}">
                    </div>
                    <div>
                        <div class="pos-filter-label">Search Orders</div>
                        <div class="position-relative w-100">
                            <input class="pos-input w-100" name="q" id="pos-orders-q" value="{{ $q }}"
                                placeholder="Order ID / Receipt..." autocomplete="off"
                                style="padding-left: 36px !important;">
                            <i class="fas fa-search position-absolute"
                                style="left: 14px; top: 50%; transform: translateY(-50%); color: #94a3b8; pointer-events: none;"></i>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <div class="mt-4">
            <div id="pos-orders-table">
                @include('pos::orders.partials.table', ['orders' => $orders])
            </div>

            <div class="mt-4 d-flex justify-content-end" id="pos-orders-pagination">{{ $orders->links() }}</div>
        </div>
    </div>

    @push('js_section')
        <script>
            (function() {
                const filterForm = document.getElementById('pos-orders-filter');
                const fromEl = document.getElementById('pos-orders-from');
                const toEl = document.getElementById('pos-orders-to');
                const qEl = document.getElementById('pos-orders-q');
                const tableWrap = document.getElementById('pos-orders-table');
                const paginationWrap = document.getElementById('pos-orders-pagination');
                const indexUrl = @json(route('pos.orders.index'));

                if (!filterForm || !window.jQuery) return;

                function debounce(fn, wait) {
                    let t;
                    return function(...args) {
                        clearTimeout(t);
                        t = setTimeout(() => fn.apply(this, args), wait);
                    };
                }



                function fetchOrders(url) {
                    const data = {
                        from: fromEl ? fromEl.value : '',
                        to: toEl ? toEl.value : '',
                        q: qEl ? qEl.value : '',
                    };

                    if (window.__posOrdersXhr && window.__posOrdersXhr.readyState !== 4) {
                        window.__posOrdersXhr.abort();
                    }

                    window.__posOrdersXhr = window.jQuery.ajax({
                        url: url || indexUrl,
                        method: 'GET',
                        dataType: 'json',
                        data: data,
                        success: function(res) {
                            if (tableWrap && res && typeof res.table === 'string') tableWrap.innerHTML = res
                                .table;
                            if (paginationWrap && res && typeof res.pagination === 'string') paginationWrap
                                .innerHTML = res.pagination;
                        }
                    });
                }

                const autoSearch = debounce(() => fetchOrders(indexUrl), 400);

                window.jQuery(qEl).on('input', autoSearch);
                window.jQuery(fromEl).on('change', autoSearch);
                window.jQuery(toEl).on('change', autoSearch);

                window.jQuery(filterForm).on('submit', function(e) {
                    e.preventDefault();
                    fetchOrders(indexUrl);
                });

                window.jQuery(document).on('click', '#pos-orders-pagination a', function(e) {
                    e.preventDefault();
                    const url = window.jQuery(this).attr('href');
                    if (url) fetchOrders(url);
                });
            })();
        </script>
    @endpush
@endsection
