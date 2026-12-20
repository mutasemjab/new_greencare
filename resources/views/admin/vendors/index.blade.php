@extends('admin.layouts.app')

@section('title', 'المتاجر')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <h4 class="mb-0 fw-bold">المتاجر</h4>
        @can('vendor-add')
        <a href="{{ route('admin.vendors.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> إضافة متجر
        </a>
        @endcan
    </div>

    @include('admin.includes.alerts.success')
    @include('admin.includes.alerts.error')

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.vendors.index') }}" class="row g-3">
                <div class="col-md-9">
                    <input type="text" name="search" class="form-control" placeholder="بحث بالاسم أو الهاتف..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-outline-primary w-100"><i class="bi bi-search me-1"></i> بحث</button>
                    <a href="{{ route('admin.vendors.index') }}" class="btn btn-outline-secondary w-100"><i class="bi bi-x-lg"></i></a>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>الشعار</th>
                            <th>الاسم</th>
                            <th>الهاتف</th>
                            <th>المنتجات</th>
                            <th>الطلبات</th>
                            <th>الحالة</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($vendors as $vendor)
                        <tr>
                            <td class="text-muted small">{{ $vendor->id }}</td>
                            <td>
                                @if($vendor->logo)
                                    <img src="{{ Storage::disk('public')->url($vendor->logo) }}" class="rounded" style="width:48px;height:48px;object-fit:cover;">
                                @else
                                    <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width:48px;height:48px;"><i class="bi bi-shop text-secondary"></i></div>
                                @endif
                            </td>
                            <td class="fw-semibold">{{ $vendor->name }}</td>
                            <td>{{ $vendor->phone }}</td>
                            <td><a href="{{ route('admin.store.products.index', ['vendor_id' => $vendor->id]) }}">{{ $vendor->products_count }}</a></td>
                            <td><a href="{{ route('admin.orders.index', ['vendor_id' => $vendor->id]) }}">{{ $vendor->orders_count }}</a></td>
                            <td>
                                @if($vendor->is_active)
                                    <span class="badge bg-success-subtle text-success">مفعّل</span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger">معطّل</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    @can('vendor-edit')
                                    <a href="{{ route('admin.vendors.edit', $vendor) }}" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                                    @endcan
                                    @can('vendor-delete')
                                    <form action="{{ route('admin.vendors.destroy', $vendor) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من الحذف؟')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-5"><i class="bi bi-inbox fs-3 d-block mb-2"></i>لا توجد متاجر بعد</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($vendors->hasPages())
        <div class="card-footer bg-transparent d-flex justify-content-center">{{ $vendors->links() }}</div>
        @endif
    </div>

</div>
@endsection
