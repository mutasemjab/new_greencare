@extends('vendor_panel.layouts.app')

@section('title', $product->exists ? 'تعديل المنتج' : 'إضافة منتج')

@section('content')
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('vendor.products.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-right"></i></a>
    <h4 class="mb-0 fw-bold">{{ $product->exists ? 'تعديل المنتج: ' . $product->name : 'إضافة منتج جديد' }}</h4>
</div>

<div class="card border-0 shadow-sm mx-auto" style="max-width:800px;">
    <div class="card-body p-4">
        <form action="{{ $product->exists ? route('vendor.products.update', $product) : route('vendor.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if($product->exists) @method('PATCH') @endif

            <div class="mb-3">
                <label class="form-label fw-semibold">التصنيف <span class="text-danger">*</span></label>
                <select name="store_category_id" class="form-select @error('store_category_id') is-invalid @enderror" required>
                    <option value="">-- اختر التصنيف --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" @selected(old('store_category_id', $product->store_category_id) == $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
                @error('store_category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">الاسم (عربي) <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $product->name) }}" required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">الاسم (إنجليزي)</label>
                    <input type="text" name="name_en" class="form-control" value="{{ old('name_en', $product->name_en) }}">
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">الوصف (عربي)</label>
                    <textarea name="description" rows="4" class="form-control">{{ old('description', $product->description) }}</textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">الوصف (إنجليزي)</label>
                    <textarea name="description_en" rows="4" class="form-control">{{ old('description_en', $product->description_en) }}</textarea>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">السعر (JD) <span class="text-danger">*</span></label>
                    <input type="number" name="price" step="0.01" min="0" class="form-control @error('price') is-invalid @enderror" value="{{ old('price', $product->price) }}" required>
                    @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">سعر التخفيض (JD)</label>
                    <input type="number" name="sale_price" step="0.01" min="0" class="form-control @error('sale_price') is-invalid @enderror" value="{{ old('sale_price', $product->sale_price) }}">
                    @error('sale_price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">المخزون <span class="text-danger">*</span></label>
                    <input type="number" name="stock" min="0" class="form-control @error('stock') is-invalid @enderror" value="{{ old('stock', $product->stock ?? 0) }}" required>
                    @error('stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            @if($product->images)
            <div class="mb-3">
                <label class="form-label fw-semibold">الصور الحالية</label>
                <div class="d-flex flex-wrap gap-3">
                    @foreach($product->images as $img)
                    <div class="text-center">
                        <img src="{{ Storage::disk('public')->url($img) }}" class="rounded border" style="width:80px;height:80px;object-fit:cover;">
                        <div class="form-check d-flex justify-content-center mt-1">
                            <input class="form-check-input" type="checkbox" name="deleted_images[]" value="{{ $img }}" id="del_img_{{ $loop->index }}">
                            <label class="form-check-label small text-danger ms-1" for="del_img_{{ $loop->index }}">حذف</label>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <div class="mb-3">
                <label class="form-label fw-semibold">{{ $product->exists ? 'إضافة صور جديدة' : 'الصور' }}</label>
                <input type="file" name="images[]" multiple accept="image/*" class="form-control @error('images.*') is-invalid @enderror">
                @error('images.*') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>

            <div class="mb-4 form-check form-switch">
                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
                <label class="form-check-label fw-semibold" for="is_active">مفعّل (يظهر في التطبيق)</label>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i> حفظ</button>
                <a href="{{ route('vendor.products.index') }}" class="btn btn-outline-secondary px-4">إلغاء</a>
            </div>
        </form>
    </div>
</div>
@endsection
