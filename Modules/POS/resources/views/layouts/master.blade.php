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
        /* POS GLOBAL PREMIUM DESIGN SYSTEM */
        :root {
            --pos-primary: #ea580c;
            --pos-primary-hover: #c2410c;
            --pos-secondary: #10b981;
            --pos-bg-card: #ffffff;
            --pos-border: rgba(226, 232, 240, 0.8);
            --pos-text-main: #1e293b;
            --pos-text-muted: #64748b;
        }

        body, .crancy-body {
            background-color: #f8fafc !important; /* Soft, clean app background */
        }

        /* Modern Dashboard KPI Cards */
        .pos-kpi {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
        }

        .pos-kpi .pos-kpi-card, .pos-filter-card, .pos-cart {
            background: var(--pos-bg-card);
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 10px 20px -5px rgba(0,0,0,0.05), 0 4px 6px -2px rgba(0,0,0,0.025);
            border: 1px solid var(--pos-border);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .pos-kpi .pos-kpi-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 14px 28px rgba(234, 88, 12, 0.1), 0 10px 10px rgba(234, 88, 12, 0.05);
        }

        .pos-kpi .pos-kpi-label {
            font-size: 13px;
            font-weight: 700;
            color: var(--pos-text-muted);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .pos-kpi .pos-kpi-value {
            font-size: 28px;
            font-weight: 800;
            color: var(--pos-text-main);
            margin: 8px 0;
        }

        .pos-product-meta {
            font-size: 13px;
            color: var(--pos-text-muted);
        }

        /* Split Layouts */
        .pos-split {
            display: grid;
            grid-template-columns: 1.2fr 0.8fr;
            gap: 24px;
        }
        @media (max-width: 992px) {
            .pos-split { grid-template-columns: 1fr; }
        }

        /* Beautiful Form Inputs */
        .pos-input, .form-control, .form-select {
            border-radius: 10px !important;
            border: 1px solid #e2e8f0 !important;
            padding: 10px 14px !important;
            transition: border-color 0.2s ease-in-out, box-shadow 0.2s ease-in-out, background-color 0.2s ease-in-out !important;
            font-size: 14px !important;
            background-color: #f8fafc !important;
            color: #1e293b !important;
        }
        
        .pos-input:focus, .form-control:focus, .form-select:focus {
            outline: none !important;
            border-color: var(--pos-primary) !important;
            box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.15) !important;
            background-color: #ffffff !important;
        }

        .pos-filter-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 16px;
            align-items: end;
        }

        .pos-filter-label {
            font-size: 13px;
            font-weight: 600;
            color: #475569;
            margin-bottom: 8px;
            display: block;
        }

        /* Buttons Styling (Global) */
        .crancy-btn, .pos-action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border-radius: 10px !important;
            font-weight: 600 !important;
            font-size: 14px !important;
            padding: 12px 20px !important;
            border: none;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1) !important;
            text-decoration: none;
            cursor: pointer;
        }

        .crancy-btn i, .pos-action-btn i { font-size: 15px; }

        .crancy-btn {
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            border: 1px solid #e2e8f0 !important;
            color: #475569 !important;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
        }

        .crancy-btn:hover {
            transform: translateY(-2px);
            background: #ffffff;
            border-color: #cbd5e1 !important;
            box-shadow: 0 8px 16px rgba(0,0,0,0.06);
            color: #1e293b !important;
        }

        .pos-action-btn--primary {
            background: linear-gradient(135deg, var(--pos-primary) 0%, var(--pos-primary-hover) 100%);
            color: #ffffff !important;
            box-shadow: 0 4px 12px rgba(234, 88, 12, 0.3);
        }

        .pos-action-btn--primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(234, 88, 12, 0.4);
        }

        .pos-action-btn--secondary {
            background: linear-gradient(135deg, var(--pos-secondary) 0%, #047857 100%);
            color: #ffffff !important;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }

        .pos-action-btn--secondary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.4);
        }

        /* Modern Data Tables Overrides */
        .crancy-table {
            background: #ffffff;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 10px 20px -5px rgba(0,0,0,0.05);
            border: 1px solid var(--pos-border);
            margin-top: 24px;
        }

        table.table {
            margin-bottom: 0;
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        table.table th {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
            background: #f8fafc;
            padding: 16px;
            border-bottom: 2px solid #e2e8f0;
            border-top: none;
        }
        
        table.table th:first-child { border-top-left-radius: 10px; }
        table.table th:last-child { border-top-right-radius: 10px; }

        table.table td {
            vertical-align: middle;
            padding: 16px;
            font-size: 14px;
            color: #334155;
            border-bottom: 1px solid #f1f5f9;
        }

        table.table tr:last-child td { border-bottom: none; }
        
        table.table tbody tr:hover td {
            background-color: #f8fafc;
        }

        /* Global Badges */
        .pos-badge, .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px !important;
            border-radius: 999px !important;
            font-size: 12px !important;
            font-weight: 600 !important;
            letter-spacing: 0.02em;
        }
        
        .badge.bg-success { background: #d1fae5 !important; color: #065f46 !important; border: 1px solid #a7f3d0; }
        .badge.bg-danger { background: #fee2e2 !important; color: #991b1b !important; border: 1px solid #fecaca; }
        .badge.bg-warning { background: #fef3c7 !important; color: #92400e !important; border: 1px solid #fde68a; }
        .badge.bg-info { background: #e0f2fe !important; color: #075985 !important; border: 1px solid #bae6fd; }

        /* Typography & Spacing */
        .crancy-product-card__title {
            font-size: 20px;
            font-weight: 800;
            color: #0f172a;
            margin: 0;
        }
        
        .crancy-header__form--customer {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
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

    <script>
        // Global POS Invalidation backup
        (function() {
            try {
                if (!window.location.pathname.includes('/pos/sale')) {
                    localStorage.removeItem('pos_cart_cache');
                    localStorage.removeItem('pos_payments_cache');
                    localStorage.removeItem('pos_vat_cache');
                    localStorage.removeItem('pos_discount_cache');
                }
            } catch (e) {}
        })();
    </script>
@endsection
