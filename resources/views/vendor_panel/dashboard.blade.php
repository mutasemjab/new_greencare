@extends('vendor_panel.layouts.app')

@section('title', 'الرئيسية')

@section('content')
<div class="row g-3 mb-4">
    @foreach([
        ['المنتجات', $stats['products'], 'bi-box-seam', 'primary'],
        ['طلبات بانتظار التأكيد', $stats['pending'], 'bi-hourglass-split', 'warning'],
        ['إجمالي الطلبات', $stats['orders'], 'bi-bag-check', 'info'],
        ['مبيعات تم توصيلها', number_format($stats['revenue'], 2) . ' JD', 'bi-cash-stack', 'success'],
    ] as [$label, $value, $icon, $color])
    <div class="col-sm-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 bg-{{ $color }}-subtle text-{{ $color }} d-flex align-items-center justify-content-center" style="width:48px;height:48px;font-size:1.4rem;">
                    <i class="bi {{ $icon }}"></i>
                </div>
                <div>
                    <div class="text-muted small">{{ $label }}</div>
                    <div class="fs-4 fw-bold">{{ $value }}</div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
        <span class="fw-bold">أحدث الطلبات</span>
        <a href="{{ route('vendor.orders.index') }}" class="btn btn-sm btn-outline-primary">عرض الكل</a>
    </div>
    <div class="card-body p-0">
        @include('vendor_panel.orders._table')
    </div>
</div>
@endsection
