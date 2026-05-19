@extends('pos::layouts.master')

@section('pos_title', 'Cashier Performance')
@section('pos_header_title', 'Cashier Performance')
@section('pos_header_subtitle', 'POS >> Reports')

@section('pos_body')
    <div class="crancy-table crancy-table--v3 mg-top-30">
        <div class="crancy-customer-filter">
            <div
                class="crancy-customer-filter__single crancy-customer-filter__single--csearch d-flex items-center justify-between create_new_btn_box">
                <div class="crancy-header__form crancy-header__form--customer create_new_btn_inline_box">
                    <h4 class="crancy-product-card__title">Cashier Performance</h4>
                    <div class="d-flex gap-2">
                        <a href="{{ route('pos.reports.index') }}" class="crancy-btn"><i class="fas fa-arrow-left"></i>
                            Back</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="table-responsive mt-3">
            <table class="crancy-table__main crancy-table__main-v3 dataTable no-footer" id="dataTable">
                <thead class="crancy-table__head">
                    <tr>
                        <th class="crancy-table__column-2 crancy-table__h2 sorting">Cashier</th>
                        <th class="crancy-table__column-2 crancy-table__h2 sorting text-end">Orders</th>
                        <th class="crancy-table__column-2 crancy-table__h2 sorting text-end">Gross Sales</th>
                        <th class="crancy-table__column-2 crancy-table__h2 sorting text-center" style="width: 120px;">
                            Actions</th>
                    </tr>
                </thead>
                <tbody class="crancy-table__body">
                    @foreach ($rows as $r)
                        <tr class="odd">
                            <td class="crancy-table__column-2 crancy-table__data-2">
                                <h4 class="crancy-table__product-title">{{ $r->cashier_name }}</h4>
                            </td>
                            <td class="crancy-table__column-2 crancy-table__data-2 text-end">
                                <h4 class="crancy-table__product-title">{{ $r->orders_count }}</h4>
                            </td>
                            <td class="crancy-table__column-2 crancy-table__data-2 text-end">
                                <h4 class="crancy-table__product-title">{{ number_format((float) $r->gross_sales, 2) }}</h4>
                            </td>
                            <td class="crancy-table__column-2 crancy-table__data-2 text-center">
                                @if ($r->cashier_name !== 'Restaurant Admin')
                                    <form action="{{ route('pos.reports.cashiers.destroy', $r->cashier_name) }}"
                                        method="POST"
                                        onsubmit="confirmDelete(event, '{{ $r->cashier_name }}')"
                                        style="display: inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="crancy-btn delete_danger_btn"
                                            style="background: #fee2e2; color: #dc2626; border: 1px solid #fee2e2; padding: 6px; border-radius: 8px; cursor: pointer; transition: all 0.2s; font-size:12px; font-weight:700; height: 15px;">
                                            <i class="fas fa-trash-alt text-danger"></i> Delete
                                        </button>
                                    </form>
                                @else
                                    <span class="text-muted" style="font-size: 12px; font-style:italic;">Immutable</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Premium SweetAlert2 Dialog -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .swal2-premium-popup {
            border-radius: 16px !important;
            padding: 24px !important;
            border: 1px solid rgba(226, 232, 240, 0.8) !important;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04) !important;
        }
        .swal2-premium-title {
            font-family: 'Inter', sans-serif !important;
            font-size: 20px !important;
            font-weight: 800 !important;
            color: #1e293b !important;
            letter-spacing: -0.5px !important;
        }
        .swal2-premium-confirm {
            font-weight: 700 !important;
            border-radius: 8px !important;
            padding: 10px 20px !important;
            background: #dc2626 !important;
            border: none !important;
            box-shadow: 0 4px 6px -1px rgba(220, 38, 38, 0.2) !important;
        }
        .swal2-premium-cancel {
            font-weight: 700 !important;
            border-radius: 8px !important;
            padding: 10px 20px !important;
            background: #64748b !important;
            border: none !important;
        }
    </style>
    <script>
        function confirmDelete(event, cashierName) {
            event.preventDefault();
            const form = event.currentTarget;
            
            Swal.fire({
                title: 'Are you sure?',
                text: `This will clear all shift records for "${cashierName}". Associated orders will remain in system under "Restaurant Admin".`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Yes, clear performance!',
                cancelButtonText: 'Cancel',
                background: '#ffffff',
                color: '#1e293b',
                iconColor: '#ea580c',
                customClass: {
                    popup: 'swal2-premium-popup',
                    title: 'swal2-premium-title',
                    confirmButton: 'swal2-premium-confirm',
                    cancelButton: 'swal2-premium-cancel'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        }
    </script>
@endsection
