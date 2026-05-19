@extends('pos::layouts.master')

@section('pos_title', 'Reports Dashboard')
@section('pos_header_title', 'Reports Dashboard')
@section('pos_header_subtitle', 'POS >> Analytics')

@section('pos_body')
    <div class="crancy-table crancy-table--v3 mg-top-30"
        style="background:#ffffff; border: 1px solid rgba(226, 232, 240, 0.8); border-radius: 16px; padding: 24px;">
        <div class="crancy-customer-filter" style="margin-bottom: 24px;">
            <div
                class="crancy-customer-filter__single crancy-customer-filter__single--csearch d-flex align-items-center justify-between">
                <h4 class="crancy-product-card__title"
                    style="font-size: 22px; font-weight: 800; color: #1e293b; letter-spacing: -0.5px;">
                    <i class="fas fa-chart-pie me-2" style="color: var(--pos-primary, #ea580c) !important;"></i> Reports
                    &
                    Analytics
                </h4>
                <div class="d-flex gap-2" style="margin-left: 16px;">
                    <a href="{{ route('pos.sale.create') }}"
                        class="crancy-btn text-white d-flex align-items-center justify-content-center gap-2"
                        style="background: linear-gradient(135deg, #f97316 0%, #ea580c 100%) !important; border: none !important; color:#ffffff !important; font-weight: 700; border-radius: 10px; padding: 12px 20px; box-shadow: 0 4px 14px rgba(249, 115, 22, 0.3);">
                        <i class="fas fa-cash-register"></i> New Sale
                    </a>
                    <a href="{{ route('pos.dashboard') }}"
                        class="crancy-btn text-white d-flex align-items-center justify-content-center gap-2"
                        style="background: linear-gradient(135deg, #475569 0%, #334155 100%) !important; border: none !important; color:#ffffff !important; font-weight: 700; border-radius: 10px; padding: 12px 20px; box-shadow: 0 4px 14px rgba(71, 85, 105, 0.3);">
                        <i class="fas fa-home"></i> POS Dashboard
                    </a>
                </div>
            </div>
        </div>

        <div class="row g-4 mt-2">
            <!-- Shift Report -->
            <div class="col-md-6 col-lg-4">
                <a href="{{ route('pos.reports.shift') }}"
                    class="d-flex align-items-start gap-3 p-4 rounded-4 text-decoration-none transition-all"
                    style="background: #ffffff; border: 1px solid rgba(226, 232, 240, 0.8); border-top: 4px solid #0284c7; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02); transition: all 0.25s ease; border-radius: 14px; color: inherit; height: 100%;">
                    <div class="d-flex align-items-center justify-content-center rounded-3"
                        style="width: 48px; height: 48px; background: #e0f2fe; color: #0284c7; flex-shrink: 0;">
                        <i class="fas fa-user-clock" style="font-size: 20px;"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-2 text-slate-800" style="font-size: 16px; color: #1e293b;">Shift Report</h5>
                        <p class="text-muted m-0" style="font-size: 13px; line-height: 1.5; color: #64748b;">Analyze
                            open/close times, expected cash, and variance across operator shifts.</p>
                    </div>
                </a>
            </div>

            <!-- Daily Sales -->
            <div class="col-md-6 col-lg-4">
                <a href="{{ route('pos.reports.daily') }}"
                    class="d-flex align-items-start gap-3 p-4 rounded-4 text-decoration-none transition-all"
                    style="background: #ffffff; border: 1px solid rgba(226, 232, 240, 0.8); border-top: 4px solid #16a34a; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02); transition: all 0.25s ease; border-radius: 14px; color: inherit; height: 100%;">
                    <div class="d-flex align-items-center justify-content-center rounded-3"
                        style="width: 48px; height: 48px; background: #dcfce7; color: #16a34a; flex-shrink: 0;">
                        <i class="fas fa-calendar-day" style="font-size: 20px;"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-2 text-slate-800" style="font-size: 16px; color: #1e293b;">Daily Sales</h5>
                        <p class="text-muted m-0" style="font-size: 13px; line-height: 1.5; color: #64748b;">View gross
                            sales, discounts, taxes, and order counts grouped by day.</p>
                    </div>
                </a>
            </div>

            <!-- Cashier Performance -->
            <div class="col-md-6 col-lg-4">
                <a href="{{ route('pos.reports.cashiers') }}"
                    class="d-flex align-items-start gap-3 p-4 rounded-4 text-decoration-none transition-all"
                    style="background: #ffffff; border: 1px solid rgba(226, 232, 240, 0.8); border-top: 4px solid #dc2626; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02); transition: all 0.25s ease; border-radius: 14px; color: inherit; height: 100%;">
                    <div class="d-flex align-items-center justify-content-center rounded-3"
                        style="width: 48px; height: 48px; background: #fee2e2; color: #dc2626; flex-shrink: 0;">
                        <i class="fas fa-user-tie" style="font-size: 20px;"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-2 text-slate-800" style="font-size: 16px; color: #1e293b;">Cashier Performance
                        </h5>
                        <p class="text-muted m-0" style="font-size: 13px; line-height: 1.5; color: #64748b;">Track operator
                            efficiency, processed orders, and total generated revenue.</p>
                    </div>
                </a>
            </div>

            <!-- Payment Breakdown -->
            <div class="col-md-6 col-lg-4">
                <a href="{{ route('pos.reports.payments') }}"
                    class="d-flex align-items-start gap-3 p-4 rounded-4 text-decoration-none transition-all"
                    style="background: #ffffff; border: 1px solid rgba(226, 232, 240, 0.8); border-top: 4px solid #ea580c; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02); transition: all 0.25s ease; border-radius: 14px; color: inherit; height: 100%;">
                    <div class="d-flex align-items-center justify-content-center rounded-3"
                        style="width: 48px; height: 48px; background: #fef3c7; color: #ea580c; flex-shrink: 0;">
                        <i class="fas fa-coins" style="font-size: 20px;"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-2 text-slate-800" style="font-size: 16px; color: #1e293b;">Payment Breakdown
                        </h5>
                        <p class="text-muted m-0" style="font-size: 13px; line-height: 1.5; color: #64748b;">Detailed
                            accounting of total collected revenue by tender type (Cash, Card, etc).</p>
                    </div>
                </a>
            </div>

            <!-- Purchase History -->
            <div class="col-md-6 col-lg-4">
                <a href="{{ route('pos.reports.purchase_history') }}"
                    class="d-flex align-items-start gap-3 p-4 rounded-4 text-decoration-none transition-all"
                    style="background: #ffffff; border: 1px solid rgba(226, 232, 240, 0.8); border-top: 4px solid #9333ea; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02); transition: all 0.25s ease; border-radius: 14px; color: inherit; height: 100%;">
                    <div class="d-flex align-items-center justify-content-center rounded-3"
                        style="width: 48px; height: 48px; background: #f3e8ff; color: #9333ea; flex-shrink: 0;">
                        <i class="fas fa-receipt" style="font-size: 20px;"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-2 text-slate-800" style="font-size: 16px; color: #1e293b;">Purchase History
                        </h5>
                        <p class="text-muted m-0" style="font-size: 13px; line-height: 1.5; color: #64748b;">Filterable
                            transaction history, itemized receipts, and order statuses.</p>
                    </div>
                </a>
            </div>

            <!-- Due Customers -->
            <div class="col-md-6 col-lg-4">
                <a href="{{ route('pos.reports.due_customers') }}"
                    class="d-flex align-items-start gap-3 p-4 rounded-4 text-decoration-none transition-all"
                    style="background: #ffffff; border: 1px solid rgba(226, 232, 240, 0.8); border-top: 4px solid #ea580c; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02); transition: all 0.25s ease; border-radius: 14px; color: inherit; height: 100%;">
                    <div class="d-flex align-items-center justify-content-center rounded-3"
                        style="width: 48px; height: 48px; background: #ffedd5; color: #ea580c; flex-shrink: 0;">
                        <i class="fas fa-user-clock" style="font-size: 20px;"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-2 text-slate-800" style="font-size: 16px; color: #1e293b;">Due Customers</h5>
                        <p class="text-muted m-0" style="font-size: 13px; line-height: 1.5; color: #64748b;">Track and
                            filter customers with partial payments and remaining due balances.</p>
                    </div>
                </a>
            </div>

            <!-- Refunded Orders -->
            <div class="col-md-6 col-lg-4">
                <a href="{{ route('pos.reports.refunds') }}"
                    class="d-flex align-items-start gap-3 p-4 rounded-4 text-decoration-none transition-all"
                    style="background: #ffffff; border: 1px solid rgba(226, 232, 240, 0.8); border-top: 4px solid #db2777; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02); transition: all 0.25s ease; border-radius: 14px; color: inherit; height: 100%;">
                    <div class="d-flex align-items-center justify-content-center rounded-3"
                        style="width: 48px; height: 48px; background: #fce7f3; color: #db2777; flex-shrink: 0;">
                        <i class="fas fa-undo-alt" style="font-size: 20px;"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-2 text-slate-800" style="font-size: 16px; color: #1e293b;">Refunded Orders</h5>
                        <p class="text-muted m-0" style="font-size: 13px; line-height: 1.5; color: #64748b;">View list of processed refunds, payment channels, reasons, and return values.</p>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <!-- Extra dynamic styles for interactive feel -->
    <style>
        .transition-all:hover {
            transform: translateY(-5px) !important;
            box-shadow: 0 12px 20px -8px rgba(0, 0, 0, 0.15) !important;
            border-color: #cbd5e1 !important;
        }
    </style>
@endsection
