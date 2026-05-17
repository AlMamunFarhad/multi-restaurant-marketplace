<div class="table-responsive">
    <table class="table table-sm">
        <thead>
        <tr>
            <th>#</th>
            <th>Receipt</th>
            <th>Payment</th>
            <th>Paid at</th>
            <th class="text-end">Total</th>
            <th class="text-end">Actions</th>
        </tr>
        </thead>
        <tbody>
        @forelse($orders as $o)
            <tr>
                <td>{{ $o->id }}</td>
                <td>{{ $o->receipt_number ?? '-' }}</td>
                <td>{{ $o->payment_status }}</td>
                <td>{{ $o->paid_at ? \Carbon\Carbon::parse($o->paid_at)->format('M d, Y h:i A') : '-' }}</td>
                <td class="text-end">{{ number_format((float)$o->grand_total, 2) }}</td>
                <td class="text-end">
                    <div class="d-inline-flex gap-2">
                        <a class="pos-action-btn pos-action-btn--primary" href="{{ route('pos.orders.show', $o->id) }}">
                            <i class="fas fa-eye"></i> Details
                        </a>
                        <a class="pos-action-btn pos-action-btn--secondary" href="{{ route('pos.orders.receipt', $o->id) }}">
                            <i class="fas fa-receipt"></i> Receipt
                        </a>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-muted">No orders found for this period.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

