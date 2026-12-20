@extends('vendor_panel.layouts.app')

@section('title', 'الطلبات')

@section('content')
<h4 class="fw-bold mb-4">الطلبات</h4>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('vendor.orders.index') }}" class="row g-3">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control" placeholder="رقم الطلب أو اسم/هاتف العميل..." value="{{ request('search') }}">
            </div>
            <div class="col-md-4">
                <select name="status" class="form-select">
                    <option value="">-- جميع الحالات --</option>
                    @foreach(['pending' => 'بانتظار التأكيد', 'confirmed' => 'مؤكد', 'processing' => 'قيد التجهيز', 'shipped' => 'تم الشحن', 'delivered' => 'تم التوصيل', 'cancelled' => 'ملغي'] as $k => $v)
                        <option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-outline-primary w-100"><i class="bi bi-search me-1"></i> بحث</button>
                <a href="{{ route('vendor.orders.index') }}" class="btn btn-outline-secondary w-100"><i class="bi bi-x-lg"></i></a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        @include('vendor_panel.orders._table')
    </div>
    @if($orders->hasPages())
    <div class="card-footer bg-transparent d-flex justify-content-center">{{ $orders->links() }}</div>
    @endif
</div>
@endsection
