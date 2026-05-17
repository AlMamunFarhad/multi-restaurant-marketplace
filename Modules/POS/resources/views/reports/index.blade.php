@extends('pos::layouts.master')

@section('pos_title', 'Reports Dashboard')
@section('pos_header_title', 'Reports Dashboard')
@section('pos_header_subtitle', 'POS >> Analytics')

@push('style_section')
    <style>
        .reports-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 24px;
            margin-top: 24px;
        }

        .report-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 10px 20px -5px rgba(0, 0, 0, 0.05), 0 4px 6px -2px rgba(0, 0, 0, 0.025);
            border: 1px solid rgba(226, 232, 240, 0.8);
            display: flex;
            align-items: flex-start;
            gap: 20px;
            text-decoration: none;
            color: inherit;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .report-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(99, 102, 241, 0.1), 0 10px 10px -5px rgba(99, 102, 241, 0.04);
            border-color: #cbd5e1;
            text-decoration: none;
            color: inherit;
        }

        /* Decorative hover background */
        .report-card::after {
            content: '';
            position: absolute;
            bottom: 0;
            right: 0;
            width: 150px;
            height: 150px;
            background: radial-gradient(circle, rgba(99, 102, 241, 0.06) 0%, rgba(255, 255, 255, 0) 70%);
            border-radius: 50%;
            transform: translate(30%, 30%);
            transition: transform 0.3s ease;
        }

        .report-card:hover::after {
            transform: translate(10%, 10%);
        }

        .report-icon-wrapper {
            width: 64px;
            height: 64px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            flex-shrink: 0;
            position: relative;
            z-index: 1;
            box-shadow: inset 0 2px 4px rgba(255, 255, 255, 0.5), 0 4px 6px rgba(0, 0, 0, 0.05);
        }

        .icon-shift {
            background: linear-gradient(135deg, #e0e7ff, #c7d2fe);
            color: #4f46e5;
        }

        .icon-daily {
            background: linear-gradient(135deg, #d1fae5, #a7f3d0);
            color: #059669;
        }

        .icon-cashier {
            background: linear-gradient(135deg, #fee2e2, #fecaca);
            color: #dc2626;
        }

        .icon-payment {
            background: linear-gradient(135deg, #fef3c7, #fde68a);
            color: #d97706;
        }

        .icon-history {
            background: linear-gradient(135deg, #f3e8ff, #e9d5ff);
            color: #9333ea;
        }

        .report-content {
            position: relative;
            z-index: 1;
        }

        .report-title {
            font-size: 17px;
            font-weight: 800;
            color: #1e293b;
            margin-bottom: 8px;
            transition: color 0.2s ease;
        }

        .report-desc {
            font-size: 13px;
            color: #64748b;
            line-height: 1.5;
        }

        .report-card:hover .report-title {
            color: #4f46e5;
        }
    </style>
@endpush

@section('pos_body')
    <div class="crancy-table crancy-table--v3 mg-top-30">
        <div class="crancy-customer-filter">
            <div
                class="crancy-customer-filter__single crancy-customer-filter__single--csearch d-flex items-center justify-between create_new_btn_box">
                <div class="crancy-header__form crancy-header__form--customer create_new_btn_inline_box">
                    <h4 class="crancy-product-card__title">Reports Dashboard</h4>
                    <div class="d-flex gap-2">
                        <a href="{{ route('pos.sale.create') }}" class="crancy-btn"
                            style="background: linear-gradient(135deg, #6366f1, #4f46e5); color: white; border: none; box-shadow: 0 4px 12px rgba(99,102,241,0.3);"><i
                                class="fas fa-cash-register"></i> New Sale</a>
                        <a href="{{ route('pos.dashboard') }}" class="crancy-btn bg-white border text-dark"><i
                                class="fas fa-home text-primary"></i> Dashboard</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="reports-grid">
            <!-- Shift Report -->
            <a href="{{ route('pos.reports.shift') }}" class="report-card">
                <div class="report-icon-wrapper icon-shift">
                    <i class="fas fa-user-clock"></i>
                </div>
                <div class="report-content">
                    <div class="report-title">Shift Report</div>
                    <div class="report-desc">Analyze open/close times, expected cash, and variance across operator shifts.
                    </div>
                </div>
            </a>

            <!-- Daily Sales -->
            <a href="{{ route('pos.reports.daily') }}" class="report-card">
                <div class="report-icon-wrapper icon-daily">
                    <i class="fas fa-calendar-day"></i>
                </div>
                <div class="report-content">
                    <div class="report-title">Daily Sales</div>
                    <div class="report-desc">View gross sales, discounts, taxes, and order counts grouped by day.</div>
                </div>
            </a>

            <!-- Cashier Performance -->
            <a href="{{ route('pos.reports.cashiers') }}" class="report-card">
                <div class="report-icon-wrapper icon-cashier">
                    <i class="fas fa-user-tie"></i>
                </div>
                <div class="report-content">
                    <div class="report-title">Cashier Performance</div>
                    <div class="report-desc">Track operator efficiency, processed orders, and total generated revenue.</div>
                </div>
            </a>

            <!-- Payment Breakdown -->
            <a href="{{ route('pos.reports.payments') }}" class="report-card">
                <div class="report-icon-wrapper icon-payment">
                    <i class="fas fa-coins"></i>
                </div>
                <div class="report-content">
                    <div class="report-title">Payment Breakdown</div>
                    <div class="report-desc">Detailed accounting of total collected revenue by tender type (Cash, Card,
                        etc).</div>
                </div>
            </a>

            <!-- Purchase History -->
            <a href="{{ route('pos.reports.purchase_history') }}" class="report-card">
                <div class="report-icon-wrapper icon-history">
                    <i class="fas fa-receipt"></i>
                </div>
                <div class="report-content">
                    <div class="report-title">My Purchase History</div>
                    <div class="report-desc">Filterable transaction history, itemized receipts, and order statuses.</div>
                </div>
            </a>
        </div>
    </div>
@endsection
