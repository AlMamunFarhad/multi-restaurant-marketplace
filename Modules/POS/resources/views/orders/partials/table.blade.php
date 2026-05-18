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
                <td>
                    @if($o->payment_status === 'success')
                        <span class="badge" style="background:#dcfce7; color:#16a34a; font-size:11px;">Paid</span>
                    @elseif($o->payment_status === 'partial')
                        <span class="badge" style="background:#fef3c7; color:#d97706; font-size:11px;">Partial</span>
                        @if((float)$o->due_amount > 0)
                            <div style="font-size:10px; color:#dc2626;">Due: {{ number_format((float)$o->due_amount, 2) }}</div>
                        @endif
                    @else
                        <span class="badge" style="background:#fee2e2; color:#dc2626; font-size:11px;">{{ ucfirst($o->payment_status) }}</span>
                    @endif
                </td>
                <td>
                    @php
                        $paymentDate = $o->paid_at ?? ($o->paid_amount > 0 ? $o->created_at : null);
                    @endphp
                    @if($paymentDate)
                        <div style="font-size:12px;">{{ \Carbon\Carbon::parse($paymentDate)->format('M d, Y') }}</div>
                        <div style="font-size:11px; color:#94a3b8;">{{ \Carbon\Carbon::parse($paymentDate)->format('h:i A') }}</div>
                    @else
                        <span style="color:#94a3b8;">-</span>
                    @endif
                </td>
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

