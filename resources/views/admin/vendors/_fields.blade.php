{{-- Shared by admin vendor form and vendor profile page. Expects $vendor. --}}
<div class="row g-3 mb-3">
    <div class="col-md-6">
        <label class="form-label fw-semibold">اسم المتجر (عربي) <span class="text-danger">*</span></label>
        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $vendor->name) }}" required>
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">اسم المتجر (إنجليزي)</label>
        <input type="text" name="name_en" class="form-control" value="{{ old('name_en', $vendor->name_en) }}">
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-6">
        <label class="form-label fw-semibold">الوصف (عربي)</label>
        <textarea name="description" rows="3" class="form-control">{{ old('description', $vendor->description) }}</textarea>
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">الوصف (إنجليزي)</label>
        <textarea name="description_en" rows="3" class="form-control">{{ old('description_en', $vendor->description_en) }}</textarea>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-4">
        <label class="form-label fw-semibold">رقم الهاتف (للدخول) <span class="text-danger">*</span></label>
        <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $vendor->phone) }}" required>
        @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold">البريد الإلكتروني</label>
        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $vendor->email) }}">
        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold">كلمة المرور @unless($vendor->exists)<span class="text-danger">*</span>@endunless</label>
        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" @unless($vendor->exists) required @endunless
            placeholder="{{ $vendor->exists ? 'اتركها فارغة لعدم التغيير' : '' }}">
        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mb-3">
    <label class="form-label fw-semibold">العنوان</label>
    <input type="text" name="address" class="form-control" value="{{ old('address', $vendor->address) }}">
</div>

<div class="row g-3 mb-3">
    @foreach(['logo' => 'الشعار', 'cover' => 'صورة الغلاف'] as $field => $label)
    <div class="col-md-6">
        <label class="form-label fw-semibold">{{ $label }}</label>
        @if($vendor->$field)
            <div class="mb-2"><img src="{{ Storage::disk('public')->url($vendor->$field) }}" class="rounded border" style="height:70px;object-fit:cover;"></div>
        @endif
        <input type="file" name="{{ $field }}" accept="image/*" class="form-control @error($field) is-invalid @enderror">
        @error($field) <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    @endforeach
</div>
