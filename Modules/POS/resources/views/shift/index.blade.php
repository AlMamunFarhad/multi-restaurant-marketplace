@extends('pos::layouts.master')

@section('pos_title', 'Shift Management')
@section('pos_header_title', 'Shift Management')
@section('pos_header_subtitle', 'POS >> Shift')

@section('pos_body')
    <div class="crancy-table crancy-table--v3 mg-top-30">
        <div class="crancy-customer-filter">
            <div
                class="crancy-customer-filter__single crancy-customer-filter__single--csearch d-flex items-center justify-between create_new_btn_box">
                <div class="crancy-header__form crancy-header__form--customer create_new_btn_inline_box">
                    <h4 class="crancy-product-card__title">Shift Control</h4>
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

        <div class="pos-split mt-3">
            <div class="pos-kpi-card">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="fw-bold" style="font-size: 16px;">Current Shift</div>
                    @if ($openShift)
                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2"><i
                                class="fas fa-circle text-success" style="font-size:8px; margin-right:4px;"></i> Open</span>
                    @else
                        <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 py-2">Closed</span>
                    @endif
                </div>

                @if ($openShift)
                    <div class="pos-product-meta" style="font-size:14px;">Shift #{{ $openShift->id }} • Opened
                        {{ $openShift->opened_at->format('M d, Y h:i A') }}</div>
                    <div class="mt-3 pos-product-meta" style="font-size:14px; color: #1e293b;">Opening cash: <strong
                            class="fs-5">${{ number_format((float) $openShift->opening_cash, 2) }}</strong></div>
                    <div class="pos-product-meta" style="font-size:14px; color: #1e293b;">Expected cash: <strong
                            class="fs-5">{{ $openShift->expected_cash !== null ? '$' . number_format((float) $openShift->expected_cash, 2) : '-' }}</strong>
                    </div>

                    <form class="mt-4" method="post" action="{{ route('pos.shift.close') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="pos-filter-label">Closing Cash</label>
                            <input name="closing_cash" class="form-control pos-input w-100" type="number" step="0.01"
                                min="0" required placeholder="Enter closing cash amount">
                        </div>
                        <button class="crancy-btn w-100"
                            style="background: linear-gradient(135deg, #ef4444, #dc2626); color: white; border: none; box-shadow: 0 4px 12px rgba(239,68,68,0.3); justify-content: center;"><i
                                class="fas fa-door-closed"></i> Close Shift</button>
                    </form>
                @else
                    <div class="text-muted mt-3 p-3 rounded"
                        style="background: #f8fafc; border: 1px dashed #cbd5e1; text-align: center;">No open shift found.
                        Start a new shift to begin.</div>
                @endif
            </div>

            <div class="pos-kpi-card">
                <div class="fw-bold mb-3" style="font-size: 16px;">Open New Shift</div>
                <form method="post" action="{{ route('pos.shift.open') }}">
                    @csrf
                    <div class="alert alert-secondary mb-4 border-0 shadow-sm"
                        style="background: #f1f5f9; color: #475569; font-size:13px; border-radius: 12px;">
                        <i class="fas fa-info-circle text-primary me-2"></i>If you already have an open shift, pressing
                        "Open Shift" will keep using the existing open shift.
                    </div>
                    <div class="mb-3">
                        <label class="pos-filter-label">Terminal</label>
                        <select name="pos_terminal_id" class="form-select pos-input w-100">
                            <option value="">(Auto Detect)</option>
                            @foreach ($terminals as $terminal)
                                <option value="{{ $terminal->id }}">{{ $terminal->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="pos-filter-label">Opening Cash</label>
                        <input name="opening_cash" class="form-control pos-input w-100" type="number" step="0.01"
                            min="0" value="0">
                    </div>
                    <button class="crancy-btn w-100"
                        style="background: linear-gradient(135deg, #10b981, #059669); color: white; border: none; box-shadow: 0 4px 12px rgba(16,185,129,0.3); justify-content: center;"><i
                            class="fas fa-door-open"></i> Open Shift</button>
                </form>
            </div>
        </div>
    </div>
@endsection
