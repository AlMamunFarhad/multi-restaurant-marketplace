@extends('pos::layouts.master')

@section('pos_title', 'New Sale')
@section('pos_header_title', 'New Sale')
@section('pos_header_subtitle', 'POS >> Counter Sale')

@push('style_section')
    <style>
        /* Gorgeous layout optimization for POS sale page */
        .pos-split {
            display: grid;
            grid-template-columns: 1.25fr 0.75fr;
            gap: 20px;
            align-items: start;
        }

        /* Product List Card styling */
        .pos-product-list {
            height: 70vh;
            min-height: 400px;
            overflow-y: auto;
            padding: 10px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .pos-product-item {
            background: #ffffff;
            border: 1px solid #f1f5f9;
            border-radius: 12px;
            padding: 12px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            cursor: pointer;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02), 0 2px 4px -1px rgba(0, 0, 0, 0.01);
        }

        .pos-product-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 16px -3px rgba(99, 102, 241, 0.1), 0 4px 6px -2px rgba(99, 102, 241, 0.05);
            border-color: #cbd5e1;
            background: #faf5ff;
        }

        .pos-product-item:active {
            transform: translateY(0);
        }

        .pos-product-item.has-qty {
            border-color: #818cf8;
            background: #f5f3ff;
        }

        .pos-product-left {
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: 0;
        }

        .pos-product-thumb {
            width: 52px;
            height: 52px;
            border-radius: 10px;
            object-fit: cover;
            border: 1px solid #e2e8f0;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            transition: transform 0.2s ease;
        }

        .pos-product-item:hover .pos-product-thumb {
            transform: scale(1.05);
        }

        .pos-product-name {
            font-size: 14px;
            font-weight: 700;
            color: #1e293b;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .pos-product-meta {
            font-size: 11px;
            color: #94a3b8;
            margin-top: 3px;
        }

        /* Cart badge inside product list */
        .pos-cart-qty-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 2px 8px;
            background: #6366f1;
            color: #ffffff;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 800;
            box-shadow: 0 2px 4px rgba(99, 102, 241, 0.2);
        }

        /* Cart container styling */
        .pos-cart {
            background: #ffffff;
            border-radius: 16px;
            padding: 20px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }



        /* Beautiful Form Inputs */
        .form-control,
        .pos-input {
            border-radius: 10px !important;
            border: 1px solid #e2e8f0 !important;
            padding: 10px 14px !important;
            transition: border-color 0.2s ease-in-out, box-shadow 0.2s ease-in-out, background-color 0.2s ease-in-out !important;
            font-size: 13px !important;
        }

        /* Hide number input spinners */
        input[type=number]::-webkit-inner-spin-button, 
        input[type=number]::-webkit-outer-spin-button { 
            -webkit-appearance: none; 
            margin: 0; 
        }
        input[type=number] {
            -moz-appearance: textfield; /* Firefox */
        }

        .form-control:focus,
        .pos-input:focus {
            border-color: #6366f1 !important;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15) !important;
            outline: none !important;
        }

        /* Pricing Totals Box */
        .pos-total-box {
            background: #ffffff !important;
            border-radius: 14px !important;
            padding: 16px 20px !important;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03) !important;
            border: 1px solid #e2e8f0 !important;
            color: #1e293b !important;
        }

        .pos-total-line {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13px;
            font-weight: 600;
            margin: 8px 0;
            border-bottom: 1px dashed #e2e8f0;
            padding-bottom: 8px;
            color: #475569;
        }

        .pos-total-line:last-of-type {
            border-bottom: none;
        }

        .pos-total-line input {
            background: #f8fafc !important;
            border: 1px solid #cbd5e1 !important;
            color: #1e293b !important;
            text-align: right;
            width: 90px;
            padding: 4px 8px !important;
            border-radius: 6px !important;
            font-size: 12px !important;
            font-weight: 700;
        }

        .pos-total-line input:focus {
            background: #ffffff !important;
            border-color: var(--pos-primary) !important;
            box-shadow: 0 0 0 2px rgba(99, 102, 241, 0.15) !important;
        }

        .pos-total-grand {
            display: flex;
            justify-content: space-between;
            font-size: 18px;
            font-weight: 800;
            margin-top: 14px;
            color: #0f172a;
            border-top: 1px solid #cbd5e1;
            padding-top: 14px;
        }

        /* Cart table styling */
        .pos-cart-table-wrapper {
            max-height: 35vh;
            min-height: 80px;
            overflow-y: auto;
            scrollbar-width: thin;
            scrollbar-color: #cbd5e1 transparent;
        }
        
        .pos-cart-table-wrapper::-webkit-scrollbar {
            width: 6px;
        }
        .pos-cart-table-wrapper::-webkit-scrollbar-thumb {
            background-color: #cbd5e1;
            border-radius: 10px;
        }

        .pos-cart-table th {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 8px;
        }

        .pos-cart-table td {
            vertical-align: middle;
            padding: 10px 4px;
            border-bottom: 1px solid #f1f5f9;
        }

        /* Buttons styling */
        .crancy-btn {
            border-radius: 10px !important;
            font-weight: 600 !important;
            font-size: 13px !important;
            padding: 10px 16px !important;
            transition: all 0.2s ease-in-out !important;
        }

        .crancy-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.2);
        }

        /* Payments Box styling */
        #pos-payments .d-flex {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding-right: 8px;
            border-radius: 10px;
            margin-bottom: 8px;
            align-items: center;
        }

        #pos-payments select,
        #pos-payments input {
            border: none !important;
            background: transparent !important;
            padding: 4px 6px !important;
        }

        #pos-payments select:focus,
        #pos-payments input:focus {
            box-shadow: none !important;
        }

        /* Modern River Wave Shimmer Skeleton Loader */
        @keyframes shimmerWave {
            0% {
                background-position: 200% 0;
            }

            100% {
                background-position: -200% 0;
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(4px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .shimmer-card {
            background: #ffffff;
            border: 1px solid #f1f5f9;
            border-radius: 12px;
            padding: 12px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
        }

        .shimmer-placeholder {
            background: linear-gradient(90deg, #f8fafc 25%, #e2e8f0 50%, #f8fafc 75%);
            background-size: 200% 100%;
            animation: shimmerWave 1.6s infinite linear;
            border-radius: 6px;
        }

        .shimmer-cart-tr td {
            padding: 12px 4px;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
        }

        .pos-product-item {
            animation: fadeIn 0.35s cubic-bezier(0.4, 0, 0.2, 1) forwards;
        }
    </style>
@endpush

@section('pos_body')
    <div class="crancy-table crancy-table--v3 mg-top-30">
        <div class="crancy-customer-filter">
            <div
                class="crancy-customer-filter__single crancy-customer-filter__single--csearch d-flex items-center justify-between create_new_btn_box">
                <div class="crancy-header__form crancy-header__form--customer create_new_btn_inline_box">
                    <h4 class="crancy-product-card__title">Counter Sale</h4>
                    <div class="d-flex gap-2">
                        <a href="{{ route('pos.shift.index') }}" class="crancy-btn"><i class="fas fa-user-clock"></i> Shift</a>
                        <a href="{{ route('pos.dashboard') }}" class="crancy-btn"><i class="fas fa-home"></i> Dashboard</a>
                        <a href="{{ route('pos.reports.index') }}" class="crancy-btn"><i class="fas fa-chart-line"></i>
                            Reports</a>
                    </div>
                </div>
            </div>
        </div>

        @if (!$openShift)
            <div class="alert alert-warning mt-3">Open a shift first to create sales.</div>
        @endif

        <div class="pos-split mt-3">
            <div class="pos-kpi-card">
                <form method="get" action="{{ route('pos.sale.create') }}" class="w-100 position-relative">
                    <input name="q" id="pos-product-search" class="form-control w-100"
                        placeholder="Search products..." value="{{ $q }}" autocomplete="off"
                        style="padding-left: 40px !important;">
                    <i class="fas fa-search position-absolute"
                        style="left: 15px; top: 50%; transform: translateY(-50%); color: #94a3b8; pointer-events: none;"></i>
                </form>

                <div class="mt-3">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="fw-bold">Products</div>
                        <span class="pos-badge" id="pos-products-count">{{ $products->count() }} items</span>
                    </div>

                    <div class="pos-product-list" id="pos-product-list">
                        @for ($i = 0; $i < 4; $i++)
                            <div class="shimmer-card">
                                <div class="pos-product-left" style="width: 80%;">
                                    <div class="shimmer-placeholder"
                                        style="width: 52px; height: 52px; border-radius: 10px; flex-shrink: 0;"></div>
                                    <div
                                        style="flex-grow: 1; min-width: 0; display: flex; flex-direction: column; gap: 8px; margin-left: 14px;">
                                        <div class="shimmer-placeholder"
                                            style="width: 75%; height: 16px; border-radius: 4px;"></div>
                                        <div class="shimmer-placeholder"
                                            style="width: 35%; height: 12px; border-radius: 4px;"></div>
                                    </div>
                                </div>
                                <div class="shimmer-placeholder" style="width: 60px; height: 20px; border-radius: 4px;">
                                </div>
                            </div>
                        @endfor
                    </div>
                </div>
            </div>

            <div class="pos-sticky">
                <div class="pos-cart">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="fw-bold">Cart</div>
                        @if ($openShift)
                            <span class="pos-badge"><i class="fas fa-circle text-success"></i> Shift Open</span>
                        @else
                            <span class="pos-badge" style="background:#fef2f2;color:#991b1b;"><i
                                    class="fas fa-circle text-danger"></i> Shift Closed</span>
                        @endif
                    </div>

                    <form method="post" action="{{ route('pos.orders.store') }}" id="pos-checkout-form" onkeypress="return event.keyCode != 13;">
                        @csrf
                        <input type="hidden" name="pos_terminal_id" value="{{ $openShift?->pos_terminal_id }}">

                        <div class="table-responsive pos-cart-table-wrapper">
                            <table class="table table-sm pos-cart-table">
                                <thead>
                                    <tr>
                                        <th>Item</th>
                                        <th width="100">Qty</th>
                                        <th width="120" class="text-end">Total</th>
                                        <th width="50"></th>
                                    </tr>
                                </thead>
                                <tbody id="pos-cart-body">
                                    @for ($i = 0; $i < 2; $i++)
                                        <tr class="shimmer-cart-tr">
                                            <td>
                                                <div class="shimmer-placeholder"
                                                    style="width: 80%; height: 16px; border-radius: 4px; margin-bottom: 6px;">
                                                </div>
                                                <div class="shimmer-placeholder"
                                                    style="width: 40%; height: 10px; border-radius: 4px;"></div>
                                            </td>
                                            <td>
                                                <div class="shimmer-placeholder"
                                                    style="width: 50px; height: 24px; border-radius: 6px;"></div>
                                            </td>
                                            <td class="text-end">
                                                <div class="shimmer-placeholder"
                                                    style="width: 60px; height: 16px; border-radius: 4px; display: inline-block;">
                                                </div>
                                            </td>
                                            <td class="text-end">
                                                <div class="shimmer-placeholder"
                                                    style="width: 24px; height: 24px; border-radius: 50%; display: inline-block;">
                                                </div>
                                            </td>
                                        </tr>
                                    @endfor
                                </tbody>
                            </table>
                        </div>

                        <!-- Due Customer Modal -->
                        <div class="modal fade" id="posDueCustomerModal" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content" style="border-radius: 16px;">
                                    <div class="modal-header border-0 pb-0">
                                        <h5 class="modal-title fw-bold">Due Customer Information</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="alert alert-info" style="font-size: 13px;">If the order has a due
                                            amount, these fields are required.</div>
                                        <div class="mb-3">
                                            <label class="form-label">Customer Name <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control pos-input" id="pos-due-name"
                                                name="pos_customer_name" placeholder="John Doe">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Phone Number <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control pos-input" id="pos-due-phone"
                                                name="pos_customer_phone" placeholder="01XXX...">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Address <span class="text-danger">*</span></label>
                                            <textarea class="form-control pos-input" id="pos-due-address" name="pos_customer_address" rows="2"
                                                placeholder="Street..."></textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer border-0 pt-0">
                                        <button type="button" class="crancy-btn w-100 pos-action-btn--primary"
                                            data-bs-dismiss="modal" style="justify-content:center;">Save Info</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- End Modal -->

                        <div class="mt-3 pos-total-box">
                            <div class="pos-total-line"><span>Subtotal</span><span id="pos-subtotal-text">0.00</span>
                            </div>
                            <div class="pos-total-line">
                                <span>VAT (%) <small class="text-muted" id="pos-vat-amount-display">($0.00)</small></span>
                                <span class="d-flex align-items-center gap-1">
                                    <button type="button" class="d-flex align-items-center justify-content-center" style="width: 24px; height: 24px; padding: 0; font-size: 16px; border-radius: 4px; border: none; background: #f1f5f9; color: #64748b; font-weight: bold; cursor: pointer;" onclick="const el=document.getElementById('pos-vat-percentage'); el.value=Math.max(0, (Number(el.value)-1).toFixed(1)); el.dispatchEvent(new Event('input'))">-</button>
                                    <input class="form-control form-control-sm text-center" type="number" step="0.1"
                                        min="0" max="100" style="width:60px; padding: 4px;"
                                        id="pos-vat-percentage" value="0">
                                    <button type="button" class="d-flex align-items-center justify-content-center" style="width: 24px; height: 24px; padding: 0; font-size: 16px; border-radius: 4px; border: none; background: #f1f5f9; color: #64748b; font-weight: bold; cursor: pointer;" onclick="const el=document.getElementById('pos-vat-percentage'); el.value=Math.min(100, (Number(el.value)+1).toFixed(1)); el.dispatchEvent(new Event('input'))">+</button>
                                </span>
                            </div>
                            <div class="pos-total-line">
                                <span>Discount (%) <small class="text-muted"
                                        id="pos-discount-amount-display">(-$0.00)</small></span>
                                <span class="d-flex align-items-center gap-1">
                                    <button type="button" class="d-flex align-items-center justify-content-center" style="width: 24px; height: 24px; padding: 0; font-size: 16px; border-radius: 4px; border: none; background: #f1f5f9; color: #64748b; font-weight: bold; cursor: pointer;" onclick="const el=document.getElementById('pos-discount-percentage'); el.value=Math.max(0, (Number(el.value)-1).toFixed(1)); el.dispatchEvent(new Event('input'))">-</button>
                                    <input class="form-control form-control-sm text-center" type="number" step="0.1"
                                        min="0" max="100" style="width:60px; padding: 4px;"
                                        id="pos-discount-percentage" value="0">
                                    <button type="button" class="d-flex align-items-center justify-content-center" style="width: 24px; height: 24px; padding: 0; font-size: 16px; border-radius: 4px; border: none; background: #f1f5f9; color: #64748b; font-weight: bold; cursor: pointer;" onclick="const el=document.getElementById('pos-discount-percentage'); el.value=Math.min(100, (Number(el.value)+1).toFixed(1)); el.dispatchEvent(new Event('input'))">+</button>
                                </span>
                            </div>
                            <div class="pos-total-grand"><span>Grand Total</span><span
                                    id="pos-grand-total-text">0.00</span></div>

                            <!-- Dynamic Paid & Due Summary Display -->
                            <div class="pos-total-line mt-2 pt-2 border-top"
                                style="border-top: 1px dashed rgba(0,0,0,0.1) !important;">
                                <span>Total Paid</span>
                                <span id="pos-total-paid-text" style="font-weight: 700; color: #16a34a;">0.00</span>
                            </div>
                            <div class="pos-total-line" id="pos-due-line-wrapper" style="display: none;">
                                <span>Remaining Due</span>
                                <span id="pos-total-due-text" style="font-weight: 700; color: #ef4444;">0.00</span>
                            </div>

                            <!-- Real numeric dollar amounts submitted to backend -->
                            <input class="form-control d-none" name="totals[subtotal]" id="pos-subtotal" readonly>
                            <input class="form-control d-none" name="totals[vat]" id="pos-vat" readonly>
                            <input class="form-control d-none" name="totals[discount_amount]" id="pos-discount" readonly>
                            <input class="form-control d-none" name="totals[grand_total]" id="pos-grand-total" readonly>
                            <input class="form-control d-none" name="totals[paid_amount]" id="pos-paid-amount" readonly>
                            <input class="form-control d-none" name="totals[due_amount]" id="pos-due-amount" readonly>
                        </div>
                        <div class="mt-2">
                            <div class="fw-bold mb-2">Payments</div>
                            <div id="pos-payments"></div>
                            <div class="d-flex gap-2">
                                <button type="button" class="crancy-btn" id="pos-add-payment"><i
                                        class="fas fa-plus"></i> Add
                                    payment</button>
                                <button type="button" class="crancy-btn" data-bs-toggle="modal"
                                    data-bs-target="#posDueCustomerModal" style="background: #f1f5f9;"><i
                                        class="fas fa-user-tag"></i> Due Customer Info</button>
                            </div>
                        </div>


                        <div class="mt-3 d-flex gap-2">
                            <button type="button" class="crancy-btn delete_danger_btn" id="pos-clear-cart"><i
                                    class="fas fa-trash"></i> Clear</button>
                            <button type="button" class="crancy-btn flex-grow-1 pos-action-btn--primary"
                                style="justify-content:center; border: none !important;" id="pos-submit-sale"
                                {{ $openShift ? '' : 'disabled' }}>
                                <i class="fas fa-check"></i> Complete Sale
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('js_section')
        <script>
            (function() {
                const form = document.getElementById('pos-checkout-form');
                const cartBody = document.getElementById('pos-cart-body');
                const paymentsBox = document.getElementById('pos-payments');
                const addPaymentBtn = document.getElementById('pos-add-payment');
                const subtotalEl = document.getElementById('pos-subtotal');
                const vatEl = document.getElementById('pos-vat');
                const discountEl = document.getElementById('pos-discount');
                const grandTotalEl = document.getElementById('pos-grand-total');
                const subtotalText = document.getElementById('pos-subtotal-text');
                const grandTotalText = document.getElementById('pos-grand-total-text');
                const clearBtn = document.getElementById('pos-clear-cart');
                const submitBtn = document.getElementById('pos-submit-sale');
                const dueNameEl = document.getElementById('pos-due-name');
                const duePhoneEl = document.getElementById('pos-due-phone');
                const dueAddressEl = document.getElementById('pos-due-address');
                const paidAmountEl = document.getElementById('pos-paid-amount');
                const dueAmountEl = document.getElementById('pos-due-amount');
                const productListEl = document.getElementById('pos-product-list');
                const productCountEl = document.getElementById('pos-products-count');
                const productSearchEl = document.getElementById('pos-product-search');
                const placeholderImage = @json(asset($general_setting->placeholder_image));
                const productsSearchUrl = @json(route('pos.products.search'));

                // Cache keys
                const STORAGE_KEY_CART = 'pos_cart_cache';
                const STORAGE_KEY_PAYMENTS = 'pos_payments_cache';
                const STORAGE_KEY_VAT = 'pos_vat_cache';
                const STORAGE_KEY_DISCOUNT = 'pos_discount_cache';

                // Check if coming from a different page, if so clear the POS cart cache
                try {
                    const currentUrl = window.location.href.split('?')[0];
                    const referrer = document.referrer ? document.referrer.split('?')[0] : '';
                    
                    const navEntries = performance.getEntriesByType("navigation");
                    const isReload = navEntries.length > 0 && navEntries[0].type === "reload";
                    const isReloadOld = window.performance && window.performance.navigation && window.performance.navigation.type === 1;
                    const isReloading = isReload || isReloadOld;
                    
                    const hasValidationErrors = @json($errors->any() || session('error') || (session('message') && session('alert-type') === 'error') ? true : false);
                    
                    // Clear if we came from a completely different page outside the POS module
                    if (!isReloading && !hasValidationErrors && referrer !== '' && !referrer.includes('/pos/')) {
                        localStorage.removeItem(STORAGE_KEY_CART);
                        localStorage.removeItem(STORAGE_KEY_PAYMENTS);
                        localStorage.removeItem(STORAGE_KEY_VAT);
                        localStorage.removeItem(STORAGE_KEY_DISCOUNT);
                    }
                } catch (e) {}

                let cart = [];
                let payments = [];

                function renderProductSkeletons(count = 4, append = false) {
                    if (!productListEl) return;
                    if (!append) {
                        productListEl.innerHTML = '';
                    }
                    for (let i = 0; i < count; i++) {
                        const card = document.createElement('div');
                        card.className = 'shimmer-card pos-skeleton-item';
                        card.innerHTML = `
                            <div class="pos-product-left" style="width: 80%;">
                                <div class="shimmer-placeholder" style="width: 52px; height: 52px; border-radius: 10px; flex-shrink: 0;"></div>
                                <div style="flex-grow: 1; min-width: 0; display: flex; flex-direction: column; gap: 8px; margin-left: 14px;">
                                    <div class="shimmer-placeholder" style="width: 75%; height: 16px; border-radius: 4px;"></div>
                                    <div class="shimmer-placeholder" style="width: 35%; height: 12px; border-radius: 4px;"></div>
                                </div>
                            </div>
                            <div class="shimmer-placeholder" style="width: 60px; height: 20px; border-radius: 4px;"></div>
                        `;
                        productListEl.appendChild(card);
                    }
                }

                function renderCartSkeletons(count = 2) {
                    if (!cartBody) return;
                    cartBody.innerHTML = '';
                    for (let i = 0; i < count; i++) {
                        const tr = document.createElement('tr');
                        tr.className = 'shimmer-cart-tr';
                        tr.innerHTML = `
                            <td>
                                <div class="shimmer-placeholder" style="width: 80%; height: 16px; border-radius: 4px; margin-bottom: 6px;"></div>
                                <div class="shimmer-placeholder" style="width: 40%; height: 10px; border-radius: 4px;"></div>
                            </td>
                            <td>
                                <div class="shimmer-placeholder" style="width: 50px; height: 24px; border-radius: 6px;"></div>
                            </td>
                            <td class="text-end">
                                <div class="shimmer-placeholder" style="width: 60px; height: 16px; border-radius: 4px; display: inline-block;"></div>
                            </td>
                            <td class="text-end">
                                <div class="shimmer-placeholder" style="width: 24px; height: 24px; border-radius: 50%; display: inline-block;"></div>
                            </td>
                        `;
                        cartBody.appendChild(tr);
                    }
                }

                // Load from LocalStorage
                try {
                    const cachedCart = localStorage.getItem(STORAGE_KEY_CART);
                    if (cachedCart) {
                        cart = JSON.parse(cachedCart);
                    }
                } catch (e) {
                    console.error('Failed to load cached cart', e);
                }

                try {
                    const cachedPayments = localStorage.getItem(STORAGE_KEY_PAYMENTS);
                    if (cachedPayments) {
                        payments = JSON.parse(cachedPayments);
                    }
                } catch (e) {
                    console.error('Failed to load cached payments', e);
                }

                try {
                    const cachedVat = localStorage.getItem(STORAGE_KEY_VAT);
                    if (cachedVat !== null) {
                        document.getElementById('pos-vat-percentage').value = cachedVat;
                    }
                    const cachedDiscount = localStorage.getItem(STORAGE_KEY_DISCOUNT);
                    if (cachedDiscount !== null) {
                        document.getElementById('pos-discount-percentage').value = cachedDiscount;
                    }
                } catch (e) {
                    console.error('Failed to load cached VAT/discount', e);
                }

                function saveCartToStorage() {
                    try {
                        localStorage.setItem(STORAGE_KEY_CART, JSON.stringify(cart));
                    } catch (e) {}
                }

                function savePaymentsToStorage() {
                    try {
                        localStorage.setItem(STORAGE_KEY_PAYMENTS, JSON.stringify(payments));
                    } catch (e) {}
                }

                function money(n) {
                    return (Math.round((Number(n) || 0) * 100) / 100).toFixed(2);
                }

                function updateProductQtyBadges() {
                    if (!productListEl) return;

                    const qtyByProductId = cart.reduce((acc, item) => {
                        acc[item.product_id] = (acc[item.product_id] || 0) + (Number(item.qty || 0) || 0);
                        return acc;
                    }, {});

                    productListEl.querySelectorAll('[data-qty-badge]').forEach(el => {
                        const productId = Number(el.getAttribute('data-qty-badge') || 0);
                        const qty = qtyByProductId[productId] || 0;
                        const itemEl = el.closest('.pos-product-item');
                        if (qty > 0) {
                            el.textContent = `x${qty}`;
                            el.style.display = 'inline-flex';
                            if (itemEl) itemEl.classList.add('has-qty');
                        } else {
                            el.textContent = '';
                            el.style.display = 'none';
                            if (itemEl) itemEl.classList.remove('has-qty');
                        }
                    });
                }

                function recalc() {
                    const subtotal = cart.reduce((s, i) => s + (i.total || 0), 0);
                    const vatPercent = Number(document.getElementById('pos-vat-percentage').value || 0);
                    const discountPercent = Number(document.getElementById('pos-discount-percentage').value || 0);

                    const vatAmount = subtotal * (vatPercent / 100);
                    const discountAmount = subtotal * (discountPercent / 100);

                    const grand = Math.max(0, subtotal + vatAmount - discountAmount);

                    subtotalEl.value = money(subtotal);
                    vatEl.value = money(vatAmount);
                    discountEl.value = money(discountAmount);
                    grandTotalEl.value = money(grand);

                    subtotalText.textContent = money(subtotal);
                    grandTotalText.textContent = money(grand);

                    document.getElementById('pos-vat-amount-display').textContent = '($' + money(vatAmount) + ')';
                    document.getElementById('pos-discount-amount-display').textContent = '(-$' + money(discountAmount) +
                        ')';

                    // Auto-adjust payments to fit within the new Grand Total
                    let totalPaid = 0;
                    payments.forEach((p, idx) => {
                        if (totalPaid + p.amount > grand) {
                            p.amount = Math.max(0, grand - totalPaid);
                        }
                        totalPaid += p.amount;

                        // Dynamically update the input element in the DOM if rendered
                        const inputEl = paymentsBox.querySelector(`input[name="payments[${idx}][amount]"]`);
                        if (inputEl && document.activeElement !== inputEl) {
                            inputEl.value = money(p.amount);
                        }
                    });

                    // Save the adjusted payments
                    savePaymentsToStorage();

                    // Calculate and render remaining due
                    const remainingDue = Math.max(0, grand - totalPaid);
                    document.getElementById('pos-total-paid-text').textContent = money(totalPaid);
                    document.getElementById('pos-total-due-text').textContent = money(remainingDue);

                    const dueWrapper = document.getElementById('pos-due-line-wrapper');
                    if (remainingDue > 0) {
                        dueWrapper.style.display = 'flex';
                    } else {
                        dueWrapper.style.display = 'none';
                    }
                }

                function renderCart() {
                    cartBody.innerHTML = '';
                    cart.forEach((item, idx) => {
                        const tr = document.createElement('tr');
                        tr.innerHTML = `
                            <td>
                                <div class="fw-bold">${item.name}</div>
                                <input type="hidden" name="items[${idx}][product_id]" value="${item.product_id}">
                            </td>
                            <td>
                                <div class="d-flex align-items-center justify-content-center gap-1">
                                    <button type="button" class="d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; padding: 0; font-size: 20px; border-radius: 6px; border: none; background: transparent; color: #64748b; font-weight: bold; cursor: pointer; transition: color 0.2s;" onmouseover="this.style.color='#ef4444'" onmouseout="this.style.color='#64748b'" data-qty-dec="${idx}">-</button>
                                    <span class="fw-bold px-2" style="min-width: 28px; text-align: center; font-size: 15px;">${item.qty}</span>
                                    <input type="hidden" name="items[${idx}][qty]" value="${item.qty}">
                                    <button type="button" class="d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; padding: 0; font-size: 20px; border-radius: 6px; border: none; background: transparent; color: #64748b; font-weight: bold; cursor: pointer; transition: color 0.2s;" onmouseover="this.style.color='#22c55e'" onmouseout="this.style.color='#64748b'" data-qty-inc="${idx}">+</button>
                                </div>
                            </td>
                            <td class="text-end">
                                <span class="fw-bold">${money(item.total)}</span>
                                <input type="hidden" name="items[${idx}][total]" value="${money(item.total)}">
                            </td>
                            <td class="text-end">
                                <button type="button" class="btn btn-sm btn-outline-danger d-flex align-items-center justify-content-center" style="border-radius: 50%; width: 24px; height: 24px; padding: 0;" data-remove="${idx}">
                                    <i class="fas fa-times"></i>
                                </button>
                            </td>
                        `;
                        cartBody.appendChild(tr);
                    });
                    recalc();
                    updateProductQtyBadges();
                    saveCartToStorage();
                }

                function renderPayments() {
                    paymentsBox.innerHTML = '';
                    payments.forEach((p, idx) => {
                        const row = document.createElement('div');
                        row.className = 'd-flex gap-2 mb-2 align-items-center p-2 rounded border bg-light';
                        row.innerHTML = `
                            <select class="form-select form-select-sm" style="flex: 1; border-radius: 8px !important;" name="payments[${idx}][tender_type]" data-pay-idx="${idx}">
                                <option value="cash" ${p.tender_type === 'cash' ? 'selected' : ''}>Cash</option>
                                <option value="card_external" ${p.tender_type === 'card_external' ? 'selected' : ''}>Card (External)</option>
                                <option value="bank_transfer" ${p.tender_type === 'bank_transfer' ? 'selected' : ''}>Bank Transfer</option>
                                <option value="other" ${p.tender_type === 'other' ? 'selected' : ''}>Other</option>
                            </select>
                            <input class="form-control form-control-sm text-end" style="width: 100px; border-radius: 8px !important;" type="number" step="0.01" min="0.01" 
                                   name="payments[${idx}][amount]" value="${money(p.amount)}" data-pay-idx="${idx}">
                            <button type="button" class="btn btn-sm d-flex align-items-center justify-content-center" style="border-radius: 8px; width: 34px; height: 34px; padding: 0; border: 1px solid #fee2e2; background: #fef2f2; color: #ef4444; flex-shrink: 0; transition: all 0.2s ease;" onmouseover="this.style.background='#fee2e2'" onmouseout="this.style.background='#fef2f2'" data-pay-remove="${idx}">
                                <i class="fas fa-trash-alt" style="font-size: 12px;"></i>
                            </button>
                        `;
                        paymentsBox.appendChild(row);
                    });
                    savePaymentsToStorage();
                    recalc(); // Sync Paid & Due visual indicators instantly!
                }

                if (productListEl) {
                    productListEl.addEventListener('click', (e) => {
                        const btn = e.target.closest('.pos-add-product');
                        if (!btn) return;
                        const productId = Number(btn.dataset.productId);
                        const name = btn.dataset.productName;
                        const price = Number(btn.dataset.productPrice || 0);
                        const existing = cart.find(i => i.product_id === productId);
                        if (existing) {
                            existing.qty += 1;
                            existing.total = existing.qty * existing.unit_price;
                        } else {
                            cart.push({
                                product_id: productId,
                                name,
                                qty: 1,
                                unit_price: price,
                                total: price
                            });
                        }
                        renderCart();
                    });
                }

                function renderProducts(products, append = false) {
                    if (!productListEl) return;

                    if (!append) {
                        productListEl.innerHTML = '';
                    }

                    if (!append && (!products || products.length < 1)) {
                        productListEl.innerHTML = `
                            <div class="p-3 text-center">
                                <div class="text-muted mb-2">No products found for your restaurant.</div>
                                <a class="crancy-btn" href="{{ route('restaurant.product.create') }}"><i class="fas fa-plus"></i> Create Product</a>
                            </div>
                        `;
                        if (productCountEl) productCountEl.textContent = '0 items';
                        updateProductQtyBadges();
                        return;
                    }

                    products.forEach(p => {
                        const item = document.createElement('div');
                        item.className = 'pos-product-item pos-add-product';
                        item.dataset.productId = p.id;
                        item.dataset.productName = p.name;
                        item.dataset.productPrice = p.price;
                        const img = p.image_url || placeholderImage;

                        item.innerHTML = `
                            <div class="pos-product-left">
                                <img class="pos-product-thumb" src="${img}" onerror="this.src='${placeholderImage}'" alt="${String(p.name || '').replaceAll('\"','&quot;')}">
                                <div style="min-width:0;">
                                    <div class="pos-product-name">
                                        ${p.name}
                                        <span class="pos-cart-qty-badge" data-qty-badge="${p.id}"></span>
                                    </div>
                                    <div class="pos-product-meta">#${p.id}</div>
                                </div>
                            </div>
                            <div class="fw-bold text-primary">${money(p.price)}</div>
                        `;
                        productListEl.appendChild(item);
                    });

                    if (productCountEl) {
                        const currentCount = productListEl.querySelectorAll('.pos-product-item').length;
                        productCountEl.textContent = `${currentCount} items`;
                    }
                    updateProductQtyBadges();
                }

                function debounce(fn, wait) {
                    let t;
                    return function(...args) {
                        clearTimeout(t);
                        t = setTimeout(() => fn.apply(this, args), wait);
                    };
                }

                let currentProductPage = 1;
                let isFetchingProducts = false;
                let hasMoreProducts = true;

                function doLiveSearch(reset = true) {
                    if (!productSearchEl || !window.jQuery) return;
                    
                    if (reset) {
                        currentProductPage = 1;
                        hasMoreProducts = true;
                    }
                    
                    if (!hasMoreProducts || isFetchingProducts) return;

                    const q = String(productSearchEl.value || '').trim();
                    if (reset && window.__posProductSearchXhr && window.__posProductSearchXhr.readyState !== 4) {
                        window.__posProductSearchXhr.abort();
                    }

                    isFetchingProducts = true;
                    if (reset) {
                        renderProductSkeletons(3);
                    } else {
                        renderProductSkeletons(2, true);
                        productListEl.scrollTop = productListEl.scrollHeight;
                    }

                    setTimeout(() => {
                        window.__posProductSearchXhr = window.jQuery.ajax({
                            url: productsSearchUrl,
                            method: 'GET',
                            dataType: 'json',
                            data: {
                                q,
                                limit: 15,
                                page: currentProductPage
                            },
                            success: function(res) {
                                isFetchingProducts = false;
                                const items = res && res.data ? res.data : [];
                                if (items.length < 15) {
                                    hasMoreProducts = false;
                                }
                                
                                if (!reset) {
                                    productListEl.querySelectorAll('.pos-skeleton-item').forEach(e => e.remove());
                                }
                                
                                renderProducts(items, !reset);
                            },
                            error: function() {
                                isFetchingProducts = false;
                                if (!reset) {
                                    productListEl.querySelectorAll('.pos-skeleton-item').forEach(e => e.remove());
                                }
                            }
                        });
                    }, 500);
                }
                
                const doLiveSearchDebounced = debounce(() => doLiveSearch(true), 400);

                if (productSearchEl && window.jQuery) {
                    window.jQuery(productSearchEl).on('input', doLiveSearchDebounced);
                    window.jQuery(productSearchEl).closest('form').on('submit', function(e) {
                        e.preventDefault();
                        doLiveSearchDebounced();
                    });
                }

                if (productListEl) {
                    productListEl.addEventListener('scroll', function() {
                        if (productListEl.scrollTop + productListEl.clientHeight >= productListEl.scrollHeight - 50) {
                            if (!isFetchingProducts && hasMoreProducts) {
                                currentProductPage++;
                                doLiveSearch(false);
                            }
                        }
                    });
                }

                cartBody.addEventListener('click', (e) => {
                    const btnDec = e.target.closest('[data-qty-dec]');
                    if (btnDec) {
                        const idx = Number(btnDec.dataset.qtyDec);
                        if (cart[idx].qty > 1) {
                            cart[idx].qty -= 1;
                            cart[idx].total = cart[idx].qty * cart[idx].unit_price;
                            renderCart();
                        }
                        return;
                    }

                    const btnInc = e.target.closest('[data-qty-inc]');
                    if (btnInc) {
                        const idx = Number(btnInc.dataset.qtyInc);
                        cart[idx].qty += 1;
                        cart[idx].total = cart[idx].qty * cart[idx].unit_price;
                        renderCart();
                        return;
                    }

                    const btn = e.target.closest('[data-remove]');
                    if (btn) {
                        const idx = Number(btn.dataset.remove);
                        cart.splice(idx, 1);
                        renderCart();
                    }
                });

                addPaymentBtn.addEventListener('click', () => {
                    const grand = Number(grandTotalEl.value || 0);
                    const paid = payments.reduce((sum, p) => sum + Number(p.amount || 0), 0);
                    const remaining = Math.max(0, grand - paid);

                    payments.push({
                        tender_type: 'cash',
                        amount: remaining
                    });
                    renderPayments();
                });

                paymentsBox.addEventListener('click', (e) => {
                    const btn = e.target.closest('[data-pay-remove]');
                    if (btn) {
                        const idx = Number(btn.dataset.payRemove);
                        payments.splice(idx, 1);
                        renderPayments();
                    }
                });

                paymentsBox.addEventListener('input', (e) => {
                    const el = e.target;
                    const idx = Number(el.dataset.payIdx);
                    if (isNaN(idx)) return;

                    if (el.name.includes('[amount]')) {
                        const amt = Number(el.value || 0);
                        payments[idx].amount = amt;
                    }
                    savePaymentsToStorage();
                    recalc();
                });

                paymentsBox.addEventListener('change', (e) => {
                    const el = e.target;
                    const idx = Number(el.dataset.payIdx);
                    if (isNaN(idx)) return;

                    if (el.name.includes('[tender_type]')) {
                        payments[idx].tender_type = el.value;
                    } else if (el.name.includes('[amount]')) {
                        const amt = Number(el.value || 0);
                        const grand = Number(grandTotalEl.value || 0);
                        const otherSum = payments.reduce((sum, p, i) => i === idx ? sum : sum + Number(p.amount ||
                            0), 0);

                         if (grand > 0 && otherSum + amt > grand) {
                            const allowed = Math.max(0, grand - otherSum);
                            alert("Total paid amount cannot exceed Grand Total (" + grand.toFixed(2) +
                                "). Adjusting payment to allowed maximum (" + allowed.toFixed(2) + ").");
                            payments[idx].amount = allowed;
                            el.value = money(allowed);
                        } else {
                            payments[idx].amount = amt;
                            el.value = money(amt);
                        }
                    }
                    savePaymentsToStorage();
                    recalc();
                });

                const vatPercentInput = document.getElementById('pos-vat-percentage');
                const discountPercentInput = document.getElementById('pos-discount-percentage');

                vatPercentInput.addEventListener('input', () => {
                    localStorage.setItem(STORAGE_KEY_VAT, vatPercentInput.value);
                    recalc();
                });
                discountPercentInput.addEventListener('input', () => {
                    localStorage.setItem(STORAGE_KEY_DISCOUNT, discountPercentInput.value);
                    recalc();
                });

                clearBtn.addEventListener('click', () => {
                    cart = [];
                    payments = [{
                        tender_type: 'cash',
                        amount: 0
                    }];
                    vatPercentInput.value = '0';
                    discountPercentInput.value = '0';
                    localStorage.removeItem(STORAGE_KEY_CART);
                    localStorage.removeItem(STORAGE_KEY_PAYMENTS);
                    localStorage.removeItem(STORAGE_KEY_VAT);
                    localStorage.removeItem(STORAGE_KEY_DISCOUNT);
                    renderCart();
                    renderPayments();
                });

                submitBtn.addEventListener('click', () => {
                    if (cart.length < 1) {
                        alert('Cart is empty. Please add at least one product.');
                        return;
                    }
                    const grand = Number(grandTotalEl.value || 0);
                    if (grand <= 0) {
                        alert('Grand total must be greater than 0.');
                        return;
                    }

                    const paid = payments.reduce((sum, p) => sum + Number(p.amount || 0), 0);
                    if (paid > grand) {
                        alert("Total paid amount cannot exceed Grand Total (" + grand.toFixed(2) + ").");
                        return;
                    }
                    const due = Math.max(0, grand - paid);

                    paidAmountEl.value = paid;
                    dueAmountEl.value = due;

                    if (due > 0) {
                        if (!dueNameEl.value.trim() || !duePhoneEl.value.trim() || !dueAddressEl.value.trim()) {
                            // Needs due info
                            if (window.bootstrap && window.bootstrap.Modal) {
                                const myModal = new window.bootstrap.Modal(document.getElementById(
                                    'posDueCustomerModal'));
                                myModal.show();
                            } else {
                                alert("Due customer information is required! Please click 'Due Customer Info'.");
                            }
                            return;
                        }
                    }

                    form.submit();
                });

                // Render initial skeletons for both products and cart to show the beautiful "nodir dhew" wave on page load
                renderProductSkeletons(4);
                renderCartSkeletons(2);

                @php
                    $formattedProducts = $products->map(function ($p) use ($general_setting) {
                        return [
                            'id' => $p->id,
                            'name' => $p->name,
                            'price' => (float) $p->price,
                            'image_url' => asset($p->image ?: $general_setting->placeholder_image),
                        ];
                    });
                @endphp

                setTimeout(() => {
                    renderCart();
                    if (payments.length === 0) {
                        payments.push({
                            tender_type: 'cash',
                            amount: 0
                        });
                    }
                    renderPayments();

                    // Load initial products list that came from server
                    const originalProducts = @json($formattedProducts);
                    renderProducts(originalProducts);
                }, 800); // 800ms for a highly satisfying, premium, smooth transition
            })();
        </script>
    @endpush
@endsection
