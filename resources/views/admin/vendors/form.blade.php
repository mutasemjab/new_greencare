@extends('admin.layouts.app')

@section('title', $vendor->exists ? 'تعديل المتجر' : 'إضافة متجر')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('admin.vendors.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-right"></i>
        </a>
        <h4 class="mb-0 fw-bold">{{ $vendor->exists ? 'تعديل المتجر: ' . $vendor->name : 'إضافة متجر جديد' }}</h4>
    </div>

    <div class="card border-0 shadow-sm mx-auto" style="max-width:850px;">
        <div class="card-body p-4">
            <div class="alert alert-info small">
                <i class="bi bi-info-circle me-1"></i>
                يدخل المتجر إلى لوحته عبر <a href="{{ url('vendor/login') }}" target="_blank">{{ url('vendor/login') }}</a> برقم الهاتف وكلمة المرور.
            </div>

            <form action="{{ $vendor->exists ? route('admin.vendors.update', $vendor) : route('admin.vendors.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @if($vendor->exists) @method('PATCH') @endif

                @include('admin.vendors._fields')

                <div class="row g-3 mb-4 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">الترتيب</label>
                        <input type="number" name="sort_order" min="0" class="form-control" value="{{ old('sort_order', $vendor->sort_order ?? 0) }}">
                    </div>
                    <div class="col-md-4">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1"
                                {{ old('is_active', $vendor->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="is_active">مفعّل (يظهر في التطبيق ويمكنه الدخول)</label>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i> حفظ</button>
                    <a href="{{ route('admin.vendors.index') }}" class="btn btn-outline-secondary px-4">إلغاء</a>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
