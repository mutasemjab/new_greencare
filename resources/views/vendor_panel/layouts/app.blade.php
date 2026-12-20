@php $dir = app()->getLocale() === 'ar' ? 'rtl' : 'ltr'; $me = auth('vendor')->user(); @endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ $dir }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'لوحة المتجر') — {{ $me->name }}</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @if($dir === 'rtl')
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    @else
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    @endif
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body { font-family: 'Inter', -apple-system, sans-serif; background: #f1f5f9; }
        .vendor-navbar { background: linear-gradient(90deg, #0f172a 0%, #14532d 100%); }
        .vendor-navbar .navbar-brand { color: #fff; font-weight: 800; }
        .vendor-navbar .nav-link { color: rgba(255,255,255,.75); }
        .vendor-navbar .nav-link.active, .vendor-navbar .nav-link:hover { color: #86efac; }
    </style>
    @stack('styles')
</head>
<body>

    <nav class="navbar navbar-expand navbar-dark vendor-navbar px-3">
        <a class="navbar-brand" href="{{ route('vendor.dashboard') }}">
            @if($me->logo)
                <img src="{{ Storage::disk('public')->url($me->logo) }}" class="rounded me-1" style="height:28px;width:28px;object-fit:cover;">
            @else
                <i class="bi bi-shop me-1"></i>
            @endif
            {{ $me->name }}
        </a>
        <ul class="navbar-nav me-auto">
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('vendor.dashboard') ? 'active' : '' }}" href="{{ route('vendor.dashboard') }}"><i class="bi bi-speedometer2 me-1"></i>الرئيسية</a></li>
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('vendor.products.*') ? 'active' : '' }}" href="{{ route('vendor.products.index') }}"><i class="bi bi-box-seam me-1"></i>المنتجات</a></li>
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('vendor.orders.*') ? 'active' : '' }}" href="{{ route('vendor.orders.index') }}"><i class="bi bi-bag-check me-1"></i>الطلبات</a></li>
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('vendor.profile') ? 'active' : '' }}" href="{{ route('vendor.profile') }}"><i class="bi bi-gear me-1"></i>معلومات المتجر</a></li>
        </ul>
        <form action="{{ route('vendor.logout') }}" method="POST" class="mb-0">
            @csrf
            <button type="submit" class="btn btn-sm btn-outline-light"><i class="bi bi-box-arrow-right me-1"></i> تسجيل الخروج</button>
        </form>
    </nav>

    <main class="container-fluid py-4">
        @include('admin.includes.alerts.success')
        @include('admin.includes.alerts.error')
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
