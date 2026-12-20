@extends('vendor_panel.layouts.app')

@section('title', 'طلب #' . $order->id)

@section('content')
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('vendor.orders.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-right"></i></a>
    <h4 class="mb-0 fw-bold">طلب رقم #{{ $order->id }}</h4>
    @include('vendor_panel.orders._status', ['status' => $order->status])
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-transparent fw-bold"><i class="bi bi-person-circle me-2"></i>معلومات العميل</div>
            <div class="card-body row g-3">
                <div class="col-sm-6"><div class="text-muted small">الاسم</div><div class="fw-semibold">{{ $order->user?->name ?? '—' }}</div></div>
                <div class="col-sm-6"><div class="text-muted small">الهاتف</div><div class="fw-semibold">{{ $order->user?->phone ?? '—' }}</div></div>
                <div class="col-sm-6"><div class="text-muted small">منطقة التوصيل</div><div class="fw-semibold">{{ $order->deliveryZone?->name ?? '—' }}</div></div>
                <div class="col-12">
                    <div class="text-muted small">العنوان</div>
                    <div class="fw-semibold">
                        @if($order->address)
                            {{ $order->address->label }} — {{ $order->address->address }}, {{ $order->address->city }}
                        @else — @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-transparent fw-bold"><i class="bi bi-cart me-2"></i>المنتجات</div>
            <div class="card-body p-0">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr><th>المنتج</th><th class="text-center">الكمية</th><th class="text-end">السعر</th><th class="text-end">المجموع</th></tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                        <tr>
                            <td class="fw-semibold">{{ $item->product?->name ?? $item->product_name }}</td>
                            <td class="text-center">{{ $item->quantity }}</td>
                            <td class="text-end">{{ number_format($item->unit_price, 2) }} JD</td>
                            <td class="text-end fw-semibold">{{ number_format($item->total, 2) }} JD</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="table-light">
                        <tr><td colspan="3" class="text-end">المجموع الفرعي:</td><td class="text-end">{{ number_format($order->subtotal, 2) }} JD</td></tr>
                        <tr><td colspan="3" class="text-end">رسوم التوصيل:</td><td class="text-end">{{ number_format($order->delivery_fee, 2) }} JD</td></tr>
                        <tr><td colspan="3" class="text-end fw-bold">الإجمالي:</td><td class="text-end fw-bold text-primary">{{ number_format($order->total, 2) }} JD</td></tr>
                    </tfoot>
                </table>
            </div>
        </div>

        @if($order->notes)
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent fw-bold"><i class="bi bi-chat-text me-2"></i>ملاحظات</div>
            <div class="card-body"><p class="mb-0">{{ $order->notes }}</p></div>
        </div>
        @endif
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent fw-bold"><i class="bi bi-arrow-repeat me-2"></i>تحديث الحالة</div>
            <div class="card-body">
                <form action="{{ route('vendor.orders.status', $order) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <select name="status" class="form-select mb-3">
                        @foreach(['pending' => 'بانتظار التأكيد', 'confirmed' => 'مؤكد', 'processing' => 'قيد التجهيز', 'shipped' => 'تم الشحن', 'delivered' => 'تم التوصيل', 'cancelled' => 'ملغي'] as $k => $v)
                            <option value="{{ $k }}" @selected($order->status === $k)>{{ $v }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-check-lg me-1"></i> تحديث</button>
                </form>
                <hr>
                <div class="small text-muted">تاريخ الطلب: {{ $order->created_at->format('Y/m/d H:i') }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
