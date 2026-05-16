@extends('restaurant.layouts.master')

@section('title')
    <title>@yield('pos_title', 'POS')</title>
@endsection

@section('body-header')
    <h3 class="crancy-header__title m-0">@yield('pos_header_title', 'POS')</h3>
    <p class="crancy-header__text">@yield('pos_header_subtitle', 'Point of Sale')</p>
@endsection

@push('style_section')
    <style>
        .pos-kpi { display:flex; gap:16px; flex-wrap:wrap; }
        .pos-kpi .pos-kpi-card { flex: 1 1 220px; min-width: 220px; border-radius:12px; padding:16px; background:#fff; border:1px solid #e9eef5; }
        .pos-kpi .pos-kpi-label { font-size:12px; color:#6b7280; }
        .pos-kpi .pos-kpi-value { font-size:22px; font-weight:700; margin-top:6px; }
        .pos-split { display:grid; grid-template-columns: 1.1fr .9fr; gap:16px; }
        @media (max-width: 992px){ .pos-split{ grid-template-columns:1fr; } }

        .pos-product-list { max-height: 62vh; overflow:auto; border:1px solid #eef2f7; border-radius:12px; }
        .pos-product-item { display:flex; align-items:center; justify-content:space-between; padding:10px 12px; border-bottom:1px solid #f1f5f9; cursor:pointer; }
        .pos-product-item:hover { background:#f8fafc; }
        .pos-product-name { font-weight:600; }
        .pos-product-meta { font-size:12px; color:#6b7280; }

        .pos-cart { border:1px solid #eef2f7; border-radius:12px; padding:12px; background:#fff; }
        .pos-cart-table td, .pos-cart-table th { vertical-align: middle; }
        .pos-sticky { position: sticky; top: 16px; }
        .pos-total-box { border-radius:12px; background:#0b1220; color:#fff; padding:14px; }
        .pos-total-box .pos-total-line { display:flex; justify-content:space-between; margin:6px 0; font-size:13px; opacity:.95; }
        .pos-total-box .pos-total-grand { display:flex; justify-content:space-between; margin-top:10px; font-size:16px; font-weight:700; }
        .pos-badge { display:inline-flex; align-items:center; gap:6px; padding:4px 10px; border-radius:999px; background:#eef2ff; color:#3730a3; font-size:12px; }
    </style>
@endpush

@section('body-content')
    <section class="crancy-adashboard crancy-show">
        <div class="container container__bscreen">
            <div class="row">
                <div class="col-12">
                    <div class="crancy-body">
                        <div class="crancy-dsinner">
                            @yield('pos_body')
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

