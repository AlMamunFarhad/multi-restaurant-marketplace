@extends('pos::layouts.master')

@section('pos_title', 'New Sale')
@section('pos_header_title', 'New Sale')
@section('pos_header_subtitle', 'POS >> Counter Sale')

@section('pos_body')
    <div class="crancy-table crancy-table--v3 mg-top-30">
        <div class="crancy-customer-filter">
            <div class="crancy-customer-filter__single crancy-customer-filter__single--csearch d-flex items-center justify-between create_new_btn_box">
                <div class="crancy-header__form crancy-header__form--customer create_new_btn_inline_box">
                    <h4 class="crancy-product-card__title">Counter Sale</h4>
                    <div class="d-flex gap-2">
                        <a href="{{ route('pos.shift.index') }}" class="crancy-btn"><i class="fas fa-user-clock"></i> Shift</a>
                        <a href="{{ route('pos.dashboard') }}" class="crancy-btn"><i class="fas fa-home"></i> Dashboard</a>
                        <a href="{{ route('pos.reports.index') }}" class="crancy-btn"><i class="fas fa-chart-line"></i> Reports</a>
                    </div>
                </div>
            </div>
        </div>

        @if(!$openShift)
            <div class="alert alert-warning mt-3">Open a shift first to create sales.</div>
        @endif

        <div class="pos-split mt-3">
            <div class="pos-kpi-card">
                <form method="get" action="{{ route('pos.sale.create') }}" class="d-flex gap-2">
                    <input name="q" class="form-control" placeholder="Search products..." value="{{ $q }}">
                    <button class="crancy-btn"><i class="fas fa-search"></i> Search</button>
                </form>

                <div class="mt-3">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="fw-bold">Products</div>
                        <span class="pos-badge">{{ $products->count() }} items</span>
                    </div>

                    <div class="pos-product-list">
                        @foreach($products as $p)
                            <div class="pos-product-item pos-add-product"
                                 data-product-id="{{ $p->id }}"
                                 data-product-name="{{ e($p->name) }}"
                                 data-product-price="{{ (float) $p->price }}">
                                <div>
                                    <div class="pos-product-name">{{ $p->name }}</div>
                                    <div class="pos-product-meta">#{{ $p->id }}</div>
                                </div>
                                <div class="fw-bold">{{ number_format((float)$p->price, 2) }}</div>
                            </div>
                        @endforeach
                        @if($products->count() === 0)
                            <div class="p-3">
                                <div class="text-muted mb-2">No products found for your restaurant.</div>
                                <a class="crancy-btn" href="{{ route('restaurant.product.create') }}"><i class="fas fa-plus"></i> Create Product</a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="pos-sticky">
                <div class="pos-cart">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="fw-bold">Cart</div>
                        @if($openShift)
                            <span class="pos-badge"><i class="fas fa-circle text-success"></i> Shift Open</span>
                        @else
                            <span class="pos-badge" style="background:#fef2f2;color:#991b1b;"><i class="fas fa-circle text-danger"></i> Shift Closed</span>
                        @endif
                    </div>

                    <form method="post" action="{{ route('pos.orders.store') }}" id="pos-checkout-form">
                        @csrf
                        <input type="hidden" name="pos_terminal_id" value="{{ $openShift?->pos_terminal_id }}">

                        <div class="table-responsive">
                            <table class="table table-sm pos-cart-table">
                                <thead>
                                <tr>
                                    <th>Item</th>
                                    <th width="100">Qty</th>
                                    <th width="120" class="text-end">Total</th>
                                    <th width="50"></th>
                                </tr>
                                </thead>
                                <tbody id="pos-cart-body"></tbody>
                            </table>
                        </div>

                        <div class="mt-2">
                            <div class="fw-bold mb-2">Payments</div>
                            <div id="pos-payments"></div>
                            <button type="button" class="crancy-btn" id="pos-add-payment"><i class="fas fa-plus"></i> Add payment</button>
                        </div>

                        <div class="mt-3 pos-total-box">
                            <div class="pos-total-line"><span>Subtotal</span><span id="pos-subtotal-text">0.00</span></div>
                            <div class="pos-total-line">
                                <span>VAT</span>
                                <span><input class="form-control form-control-sm" style="max-width:120px; display:inline-block;" name="totals[vat]" id="pos-vat" value="0"></span>
                            </div>
                            <div class="pos-total-line">
                                <span>Discount</span>
                                <span><input class="form-control form-control-sm" style="max-width:120px; display:inline-block;" name="totals[discount_amount]" id="pos-discount" value="0"></span>
                            </div>
                            <div class="pos-total-grand"><span>Grand Total</span><span id="pos-grand-total-text">0.00</span></div>

                            <input class="form-control d-none" name="totals[subtotal]" id="pos-subtotal" readonly>
                            <input class="form-control d-none" name="totals[grand_total]" id="pos-grand-total" readonly>
                        </div>

                        <div class="mt-3 d-flex gap-2">
                            <button type="button" class="crancy-btn delete_danger_btn" id="pos-clear-cart"><i class="fas fa-trash"></i> Clear</button>
                            <button class="crancy-btn flex-grow-1" style="justify-content:center; background:#16a34a;" {{ $openShift ? '' : 'disabled' }}>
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
            (function () {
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

                let cart = [];
                let payments = [];

                function money(n) { return (Math.round((Number(n) || 0) * 100) / 100).toFixed(2); }

                function recalc() {
                    const subtotal = cart.reduce((s, i) => s + (i.total || 0), 0);
                    const vat = Number(vatEl.value || 0);
                    const discount = Number(discountEl.value || 0);
                    const grand = Math.max(0, subtotal + vat - discount);
                    subtotalEl.value = money(subtotal);
                    grandTotalEl.value = money(grand);
                    subtotalText.textContent = money(subtotal);
                    grandTotalText.textContent = money(grand);
                }

                function renderCart() {
                    cartBody.innerHTML = '';
                    cart.forEach((item, idx) => {
                        const tr = document.createElement('tr');
                        tr.innerHTML = `
                            <td>${item.name}<input type="hidden" name="items[${idx}][product_id]" value="${item.product_id}"></td>
                            <td>
                                <input class="form-control form-control-sm" type="number" min="1" value="${item.qty}"
                                       name="items[${idx}][qty]" data-idx="${idx}">
                            </td>
                            <td class="text-end">
                                ${money(item.total)}
                                <input type="hidden" name="items[${idx}][total]" value="${money(item.total)}">
                            </td>
                            <td class="text-end"><button type="button" class="btn btn-sm btn-outline-danger" data-remove="${idx}">X</button></td>
                        `;
                        cartBody.appendChild(tr);
                    });
                    recalc();
                }

                function renderPayments() {
                    paymentsBox.innerHTML = '';
                    payments.forEach((p, idx) => {
                        const row = document.createElement('div');
                        row.className = 'd-flex gap-2 mb-2';
                        row.innerHTML = `
                            <select class="form-control" name="payments[${idx}][tender_type]">
                                <option value="cash" ${p.tender_type === 'cash' ? 'selected' : ''}>Cash</option>
                                <option value="card_external" ${p.tender_type === 'card_external' ? 'selected' : ''}>Card (External)</option>
                                <option value="bank_transfer" ${p.tender_type === 'bank_transfer' ? 'selected' : ''}>Bank Transfer</option>
                                <option value="other" ${p.tender_type === 'other' ? 'selected' : ''}>Other</option>
                            </select>
                            <input class="form-control" type="number" step="0.01" min="0.01" name="payments[${idx}][amount]" value="${money(p.amount)}">
                            <button type="button" class="btn btn-outline-danger" data-pay-remove="${idx}">X</button>
                        `;
                        paymentsBox.appendChild(row);
                    });
                }

                document.querySelectorAll('.pos-add-product').forEach(btn => {
                    btn.addEventListener('click', () => {
                        const productId = Number(btn.dataset.productId);
                        const name = btn.dataset.productName;
                        const price = Number(btn.dataset.productPrice || 0);
                        const existing = cart.find(i => i.product_id === productId);
                        if (existing) {
                            existing.qty += 1;
                            existing.total = existing.qty * existing.unit_price;
                        } else {
                            cart.push({ product_id: productId, name, qty: 1, unit_price: price, total: price });
                        }
                        renderCart();
                    });
                });

                cartBody.addEventListener('input', (e) => {
                    const input = e.target;
                    if (input && input.name && input.name.includes('[qty]')) {
                        const idx = Number(input.dataset.idx);
                        const qty = Math.max(1, Number(input.value || 1));
                        cart[idx].qty = qty;
                        cart[idx].total = qty * cart[idx].unit_price;
                        renderCart();
                    }
                });

                cartBody.addEventListener('click', (e) => {
                    const btn = e.target;
                    if (btn && btn.dataset && btn.dataset.remove) {
                        const idx = Number(btn.dataset.remove);
                        cart.splice(idx, 1);
                        renderCart();
                    }
                });

                addPaymentBtn.addEventListener('click', () => {
                    payments.push({ tender_type: 'cash', amount: Number(grandTotalEl.value || 0) || 0 });
                    renderPayments();
                });

                paymentsBox.addEventListener('click', (e) => {
                    const btn = e.target;
                    if (btn && btn.dataset && btn.dataset.payRemove) {
                        const idx = Number(btn.dataset.payRemove);
                        payments.splice(idx, 1);
                        renderPayments();
                    }
                });

                vatEl.addEventListener('input', recalc);
                discountEl.addEventListener('input', recalc);

                clearBtn.addEventListener('click', () => {
                    cart = [];
                    renderCart();
                });

                form.addEventListener('submit', (e) => {
                    if (cart.length < 1) {
                        e.preventDefault();
                        alert('Cart is empty. Please add at least one product.');
                        return;
                    }
                    const grand = Number(grandTotalEl.value || 0);
                    if (grand <= 0) {
                        e.preventDefault();
                        alert('Grand total must be greater than 0.');
                        return;
                    }
                });

                renderCart();
                payments.push({ tender_type: 'cash', amount: 0 });
                renderPayments();
            })();
        </script>
    @endpush
@endsection
