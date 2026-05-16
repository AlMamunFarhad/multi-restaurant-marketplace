@extends('pos::layouts.master')

@section('pos_title', 'Shift Management')
@section('pos_header_title', 'Shift Management')
@section('pos_header_subtitle', 'POS >> Shift')

@section('pos_body')
    <div class="crancy-table crancy-table--v3 mg-top-30">
        <div class="crancy-customer-filter">
            <div class="crancy-customer-filter__single crancy-customer-filter__single--csearch d-flex items-center justify-between create_new_btn_box">
                <div class="crancy-header__form crancy-header__form--customer create_new_btn_inline_box">
                    <h4 class="crancy-product-card__title">Shift Control</h4>
                    <div class="d-flex gap-2">
                        <a href="{{ route('pos.sale.create') }}" class="crancy-btn"><i class="fas fa-cash-register"></i> New Sale</a>
                        <a href="{{ route('pos.dashboard') }}" class="crancy-btn"><i class="fas fa-home"></i> Dashboard</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="pos-split mt-3">
            <div class="pos-kpi-card">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div class="fw-bold">Current Shift</div>
                    @if($openShift)
                        <span class="pos-badge"><i class="fas fa-circle text-success"></i> Open</span>
                    @else
                        <span class="pos-badge" style="background:#fef2f2;color:#991b1b;"><i class="fas fa-circle text-danger"></i> Closed</span>
                    @endif
                </div>

                @if($openShift)
                    <div class="pos-product-meta">Shift #{{ $openShift->id }} • Opened {{ $openShift->opened_at }}</div>
                    <div class="mt-2 pos-product-meta">Opening cash: <strong>{{ number_format((float)$openShift->opening_cash,2) }}</strong></div>
                    <div class="pos-product-meta">Expected cash: <strong>{{ $openShift->expected_cash !== null ? number_format((float)$openShift->expected_cash,2) : '-' }}</strong></div>

                    <form class="mt-3" method="post" action="{{ route('pos.shift.close') }}">
                        @csrf
                        <div class="mb-2">
                            <label class="form-label">Closing cash</label>
                            <input name="closing_cash" class="form-control" type="number" step="0.01" min="0" required>
                        </div>
                        <button class="crancy-btn delete_danger_btn"><i class="fas fa-door-closed"></i> Close Shift</button>
                    </form>
                @else
                    <div class="text-muted">No open shift found.</div>
                @endif
            </div>

            <div class="pos-kpi-card">
                <div class="fw-bold mb-2">Open New Shift</div>
                <form method="post" action="{{ route('pos.shift.open') }}">
                    @csrf
                    <div class="alert alert-secondary mb-3">
                        If you already have an open shift, pressing “Open Shift” will keep using the existing open shift.
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Terminal</label>
                        <select name="pos_terminal_id" class="form-control">
                            <option value="">(Auto)</option>
                            @foreach($terminals as $terminal)
                                <option value="{{ $terminal->id }}">{{ $terminal->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Opening cash</label>
                        <input name="opening_cash" class="form-control" type="number" step="0.01" min="0" value="0">
                    </div>
                    <button class="crancy-btn"><i class="fas fa-door-open"></i> Open Shift</button>
                </form>
            </div>
        </div>
    </div>
@endsection
