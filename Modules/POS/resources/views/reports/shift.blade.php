@extends('pos::layouts.master')

@section('pos_title', 'Shift Report')
@section('pos_header_title', 'Shift Report')
@section('pos_header_subtitle', 'POS >> Reports')

@section('pos_body')
    <div class="crancy-table crancy-table--v3 mg-top-30">
        <div class="crancy-customer-filter">
            <div class="crancy-customer-filter__single crancy-customer-filter__single--csearch d-flex items-center justify-between create_new_btn_box">
                <div class="crancy-header__form crancy-header__form--customer create_new_btn_inline_box">
                    <h4 class="crancy-product-card__title">Shift Report</h4>
                    <div class="d-flex gap-2">
                        <a href="{{ route('pos.reports.index') }}" class="crancy-btn"><i class="fas fa-arrow-left"></i> Back</a>
                        <a href="{{ route('pos.sale.create') }}" class="crancy-btn"><i class="fas fa-cash-register"></i> New Sale</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="table-responsive mt-3">
            <table class="crancy-table__main crancy-table__main-v3 dataTable no-footer" id="dataTable">
                <thead class="crancy-table__head">
                <tr>
                    <th class="crancy-table__column-2 crancy-table__h2 sorting">ID</th>
                    <th class="crancy-table__column-2 crancy-table__h2 sorting">Cashier</th>
                    <th class="crancy-table__column-2 crancy-table__h2 sorting">Opened</th>
                    <th class="crancy-table__column-2 crancy-table__h2 sorting">Closed</th>
                    <th class="crancy-table__column-2 crancy-table__h2 sorting">Status</th>
                    <th class="crancy-table__column-2 crancy-table__h2 sorting text-end">Opening</th>
                    <th class="crancy-table__column-2 crancy-table__h2 sorting text-end">Expected</th>
                    <th class="crancy-table__column-2 crancy-table__h2 sorting text-end">Closing</th>
                    <th class="crancy-table__column-2 crancy-table__h2 sorting text-end">Variance</th>
                    <th class="crancy-table__column-2 crancy-table__h2 sorting text-end">Orders</th>
                    <th class="crancy-table__column-2 crancy-table__h2 sorting text-end">Total Sold</th>
                    <th class="crancy-table__column-2 crancy-table__h2 sorting text-end">Action</th>
                </tr>
                </thead>
                <tbody class="crancy-table__body">
                @foreach($shifts as $s)
                    <tr class="odd">
                        <td class="crancy-table__column-2 crancy-table__data-2"><h4 class="crancy-table__product-title">#{{ $s->id }}</h4></td>
                        <td class="crancy-table__column-2 crancy-table__data-2">
                            <h4 class="crancy-table__product-title">{{ $s->user_name ?? ($s->cashier?->owner_name ?: ($s->cashier?->restaurant_name ?? 'N/A')) }}</h4>
                            @if(!empty($s->meta['cashier_user_id']))
                                <div style="font-size:11px; color:#94a3b8;">Emp ID: {{ $s->meta['cashier_user_id'] }}</div>
                            @endif
                        </td>
                        <td class="crancy-table__column-2 crancy-table__data-2"><h4 class="crancy-table__product-title">{{ $s->opened_at->format('M d, Y h:i A') }}</h4></td>
                        <td class="crancy-table__column-2 crancy-table__data-2"><h4 class="crancy-table__product-title">{{ $s->closed_at ? $s->closed_at->format('M d, Y h:i A') : '-' }}</h4></td>
                        <td class="crancy-table__column-2 crancy-table__data-2"><h4 class="crancy-table__product-title">{{ ucfirst($s->status) }}</h4></td>
                        <td class="crancy-table__column-2 crancy-table__data-2 text-end"><h4 class="crancy-table__product-title">{{ number_format((float)$s->opening_cash,2) }}</h4></td>
                        <td class="crancy-table__column-2 crancy-table__data-2 text-end"><h4 class="crancy-table__product-title">{{ $s->expected_cash !== null ? number_format((float)$s->expected_cash,2) : '-' }}</h4></td>
                        <td class="crancy-table__column-2 crancy-table__data-2 text-end"><h4 class="crancy-table__product-title">{{ $s->closing_cash !== null ? number_format((float)$s->closing_cash,2) : '-' }}</h4></td>
                        <td class="crancy-table__column-2 crancy-table__data-2 text-end"><h4 class="crancy-table__product-title">{{ $s->variance !== null ? number_format((float)$s->variance,2) : '-' }}</h4></td>
                        <td class="crancy-table__column-2 crancy-table__data-2 text-end"><h4 class="crancy-table__product-title">{{ $s->orders_count ?? 0 }}</h4></td>
                        <td class="crancy-table__column-2 crancy-table__data-2 text-end"><h4 class="crancy-table__product-title">{{ number_format((float)($s->total_sold ?? 0), 2) }}</h4></td>
                        <td class="crancy-table__column-2 crancy-table__data-2 text-end">
                            @if($s->status !== 'open')
                                <form action="{{ route('pos.shift.destroy', $s->id) }}" method="POST" onsubmit="confirmDeleteShift(event)" style="display: inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm d-inline-flex align-items-center justify-content-center" style="border-radius: 8px; width: 32px; height: 32px; border: 1px solid #fee2e2; background: #fef2f2; color: #ef4444; transition: all 0.2s ease; cursor: pointer;" onmouseover="this.style.background='#fee2e2'" onmouseout="this.style.background='#fef2f2'" title="Delete Shift Report">
                                        <i class="fas fa-trash-alt" style="font-size: 12px;"></i>
                                    </button>
                                </form>
                            @else
                                <span class="badge" style="background:#e0f2fe; color:#0369a1; font-size:10px; padding:3px 8px; border-radius:6px;">Active</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- SweetAlert2 CDN & Custom Confirmation Script --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmDeleteShift(event) {
            event.preventDefault();
            const form = event.currentTarget;

            Swal.fire({
                title: 'Are you sure?',
                text: "Do you really want to delete this shift report? This action cannot be undone.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#94a3b8',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel',
                background: '#ffffff',
                customClass: {
                    popup: 'rounded-4 shadow-lg border-0'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        }
    </script>
@endsection

