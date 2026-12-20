<div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
            <tr>
                <th>#</th>
                <th>العميل</th>
                <th>الإجمالي</th>
                <th>الحالة</th>
                <th>تاريخ الطلب</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
            <tr>
                <td class="text-muted small">{{ $order->id }}</td>
                <td>
                    <div class="fw-semibold">{{ $order->user?->name ?? '—' }}</div>
                    <div class="small text-muted">{{ $order->user?->phone }}</div>
                </td>
                <td class="fw-bold">{{ number_format($order->total, 2) }} JD</td>
                <td>@include('vendor_panel.orders._status', ['status' => $order->status])</td>
                <td class="small text-muted">{{ $order->created_at->format('Y/m/d H:i') }}</td>
                <td><a href="{{ route('vendor.orders.show', $order) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a></td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center text-muted py-5"><i class="bi bi-inbox fs-3 d-block mb-2"></i>لا توجد طلبات بعد</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
