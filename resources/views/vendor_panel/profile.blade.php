@extends('vendor_panel.layouts.app')

@section('title', 'معلومات المتجر')

@section('content')
<h4 class="fw-bold mb-4">معلومات المتجر</h4>

<div class="card border-0 shadow-sm mx-auto" style="max-width:850px;">
    <div class="card-body p-4">
        <form action="{{ route('vendor.profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PATCH')

            @include('admin.vendors._fields')

            <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i> حفظ</button>
        </form>
    </div>
</div>
@endsection
