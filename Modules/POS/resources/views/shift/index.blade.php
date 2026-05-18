@extends('pos::layouts.master')

@section('pos_title', 'Shift Management')
@section('pos_header_title', 'Shift Management')
@section('pos_header_subtitle', 'POS >> Shift')

@section('pos_body')
    <div class="crancy-table crancy-table--v3 mg-top-30"
        style="background:#ffffff; border: 1px solid rgba(226, 232, 240, 0.8); border-radius: 16px; padding: 24px;">
        <div class="crancy-customer-filter" style="margin-bottom: 24px;">
            <div
                class="crancy-customer-filter__single crancy-customer-filter__single--csearch d-flex align-items-center justify-between">
                <h4 class="crancy-product-card__title"
                    style="font-size: 22px; font-weight: 800; color: #1e293b; letter-spacing: -0.5px;">
                    <i class="fas fa-user-clock me-2" style="color: var(--pos-primary, #ea580c) !important;"></i> Shift
                    Management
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

        <div class="pos-split mt-3">
            <!-- Current Shift Control -->
            <div class="pos-kpi-card"
                style="background:#ffffff; border: 1px solid rgba(226, 232, 240, 0.8); border-top: 4px solid #ef4444; border-radius: 14px; padding: 24px;">
                <div class="d-flex align-items-center justify-content-between mb-4 border-bottom pb-2">
                    <h5 class="fw-bold m-0 d-flex align-items-center gap-2" style="font-size: 16px; color: #1e293b;">
                        <i class="fas fa-door-closed text-danger"></i> Current Active Shift
                    </h5>
                    @if ($openShift)
                        <span class="badge rounded-pill px-3 py-2"
                            style="background:#dcfce7; color:#15803d; font-weight:700; font-size:12px;"><i
                                class="fas fa-circle text-success" style="font-size:8px; margin-right:4px;"></i> Open</span>
                    @else
                        <span class="badge rounded-pill px-3 py-2"
                            style="background:#fee2e2; color:#b91c1c; font-weight:700; font-size:12px;">Closed</span>
                    @endif
                </div>

                @if ($openShift)
                    <div class="p-3 mb-3 rounded-3"
                        style="background: #f8fafc; border: 1px solid #e2e8f0; font-size: 13px;">
                        <div class="mb-2"><strong>Shift ID:</strong> #{{ $openShift->id }}</div>
                        <div class="mb-2"><strong>Opened At:</strong> {{ $openShift->opened_at->format('M d, Y h:i A') }}
                        </div>
                        @if ($openShift->user_name)
                            <div class="mb-2">
                                <i class="fas fa-user-circle text-primary me-1"></i>
                                <strong>Cashier:</strong> {{ $openShift->user_name }}
                                @if (!empty($openShift->meta['cashier_user_id']))
                                    &bull; <strong>ID:</strong> {{ $openShift->meta['cashier_user_id'] }}
                                @endif
                            </div>
                        @endif
                    </div>

                    <div class="row g-3 mb-4" style="margin-left:-8px; margin-right:-8px;">
                        <div class="col-6" style="padding-left:8px; padding-right:8px;">
                            <div class="p-3 text-center rounded-3" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                                <div
                                    style="font-size: 10px; text-transform: uppercase; color: #64748b; font-weight: 700; letter-spacing: 0.5px;">
                                    Opening Cash</div>
                                <div class="fw-bold mt-1" style="font-size: 18px; color: #1e293b;">
                                    ${{ number_format((float) $openShift->opening_cash, 2) }}</div>
                            </div>
                        </div>
                        <div class="col-6" style="padding-left:8px; padding-right:8px;">
                            <div class="p-3 text-center rounded-3" style="background: #ecfdf5; border: 1px solid #a7f3d0;">
                                <div
                                    style="font-size: 10px; text-transform: uppercase; color: #047857; font-weight: 700; letter-spacing: 0.5px;">
                                    Expected Drawer</div>
                                <div class="fw-bold mt-1 text-success" style="font-size: 18px; color: #059669 !important;">
                                    {{ $openShift->expected_cash !== null ? '$' . number_format((float) $openShift->expected_cash, 2) : '-' }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <form method="post" action="{{ route('pos.shift.close') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-bold"
                                style="font-size: 12px; color: #475569; margin-bottom: 6px;">Closing Cash ($)</label>
                            <input name="closing_cash" class="form-control" type="number" step="0.01" min="0"
                                required placeholder="Enter final drawer cash"
                                style="background:#ffffff !important; border-radius: 10px !important;">
                        </div>
                        <button class="crancy-btn w-100 d-flex align-items-center justify-content-center gap-2 mt-3"
                            style="background: linear-gradient(135deg, #ef4444, #dc2626) !important; color: white !important; border: none !important; box-shadow: 0 4px 12px rgba(239,68,68,0.3); font-weight:700; padding:12px; border-radius:10px; cursor:pointer;">
                            <i class="fas fa-door-closed"></i> Close Shift
                        </button>
                    </form>
                @else
                    <div class="text-muted mt-3 p-4 rounded-3"
                        style="background: #f8fafc; border: 1px dashed #cbd5e1; text-align: center; font-size: 13px;">
                        <i class="fas fa-info-circle text-primary me-2" style="font-size: 18px;"></i> No active shift
                        currently open. Open a new shift to begin registration.
                    </div>
                @endif
            </div>

            <!-- Open New Shift Control -->
            <div class="pos-kpi-card"
                style="background:#ffffff; border: 1px solid rgba(226, 232, 240, 0.8); border-top: 4px solid #10b981; border-radius: 14px; padding: 24px;">
                <div class="d-flex align-items-center justify-content-between mb-4 border-bottom pb-2">
                    <h5 class="fw-bold m-0 d-flex align-items-center gap-2" style="font-size: 16px; color: #1e293b;">
                        <i class="fas fa-door-open text-success"></i> Open New Shift
                    </h5>
                </div>

                <form method="post" action="{{ route('pos.shift.open') }}">
                    @csrf
                    <div class="alert alert-secondary mb-4 border-0 shadow-sm"
                        style="background: #f8fafc; color: #475569; font-size:13px; border-radius: 12px; border: 1px solid #e2e8f0; line-height: 1.5;">
                        <i class="fas fa-info-circle text-primary me-2"></i> If you already have an open shift, launching a
                        new one will continue active drawers.
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold"
                            style="font-size: 12px; color: #475569; margin-bottom: 6px;">Terminal Selection</label>
                        <select name="pos_terminal_id" class="form-control form-select"
                            style="background:#ffffff !important;">
                            <option value="">(Auto Detect)</option>
                            @foreach ($terminals as $terminal)
                                <option value="{{ $terminal->id }}">{{ $terminal->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold"
                            style="font-size: 12px; color: #475569; margin-bottom: 6px;">Opening Cash ($)</label>
                        <input name="opening_cash" class="form-control" type="number" step="0.01" min="0"
                            value="0" style="background:#ffffff !important; border-radius: 10px !important;">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold"
                            style="font-size: 12px; color: #475569; margin-bottom: 6px;">Cashier Operator Name <span
                                class="text-danger">*</span></label>
                        <input name="cashier_name" class="form-control" type="text" placeholder="e.g. John Doe"
                            required style="background:#ffffff !important; border-radius: 10px !important;">
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold"
                            style="font-size: 12px; color: #475569; margin-bottom: 6px;">Employee / User ID</label>
                        <input name="cashier_user_id" class="form-control" type="text" placeholder="e.g. EMP-001"
                            style="background:#ffffff !important; border-radius: 10px !important;">
                    </div>
                    <button class="crancy-btn w-100 d-flex align-items-center justify-content-center gap-2 mt-3"
                        style="background: linear-gradient(135deg, #10b981, #059669) !important; color: white !important; border: none !important; box-shadow: 0 4px 12px rgba(16,185,129,0.3); font-weight:700; padding:12px; border-radius:10px; cursor:pointer;">
                        <i class="fas fa-door-open"></i> Start Shift Drawer
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
