<?php $dir = app()->getLocale() === 'ar' ? 'rtl' : 'ltr'; $me = auth('vendor')->user(); ?>
<!DOCTYPE html>
<html lang="<?php echo e(app()->getLocale()); ?>" dir="<?php echo e($dir); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'لوحة المتجر'); ?> — <?php echo e($me->name); ?></title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <?php if($dir === 'rtl'): ?>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <?php else: ?>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <?php endif; ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body { font-family: 'Inter', -apple-system, sans-serif; background: #f1f5f9; }
        .vendor-navbar { background: linear-gradient(90deg, #0f172a 0%, #14532d 100%); }
        .vendor-navbar .navbar-brand { color: #fff; font-weight: 800; }
        .vendor-navbar .nav-link { color: rgba(255,255,255,.75); }
        .vendor-navbar .nav-link.active, .vendor-navbar .nav-link:hover { color: #86efac; }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>

    <nav class="navbar navbar-expand navbar-dark vendor-navbar px-3">
        <a class="navbar-brand" href="<?php echo e(route('vendor.dashboard')); ?>">
            <?php if($me->logo): ?>
                <img src="<?php echo e(Storage::disk('public')->url($me->logo)); ?>" class="rounded me-1" style="height:28px;width:28px;object-fit:cover;">
            <?php else: ?>
                <i class="bi bi-shop me-1"></i>
            <?php endif; ?>
            <?php echo e($me->name); ?>

        </a>
        <ul class="navbar-nav me-auto">
            <li class="nav-item"><a class="nav-link <?php echo e(request()->routeIs('vendor.dashboard') ? 'active' : ''); ?>" href="<?php echo e(route('vendor.dashboard')); ?>"><i class="bi bi-speedometer2 me-1"></i>الرئيسية</a></li>
            <li class="nav-item"><a class="nav-link <?php echo e(request()->routeIs('vendor.products.*') ? 'active' : ''); ?>" href="<?php echo e(route('vendor.products.index')); ?>"><i class="bi bi-box-seam me-1"></i>المنتجات</a></li>
            <li class="nav-item"><a class="nav-link <?php echo e(request()->routeIs('vendor.orders.*') ? 'active' : ''); ?>" href="<?php echo e(route('vendor.orders.index')); ?>"><i class="bi bi-bag-check me-1"></i>الطلبات</a></li>
            <li class="nav-item"><a class="nav-link <?php echo e(request()->routeIs('vendor.profile') ? 'active' : ''); ?>" href="<?php echo e(route('vendor.profile')); ?>"><i class="bi bi-gear me-1"></i>معلومات المتجر</a></li>
        </ul>
        <form action="<?php echo e(route('vendor.logout')); ?>" method="POST" class="mb-0">
            <?php echo csrf_field(); ?>
            <button type="submit" class="btn btn-sm btn-outline-light"><i class="bi bi-box-arrow-right me-1"></i> تسجيل الخروج</button>
        </form>
    </nav>

    <main class="container-fluid py-4">
        <?php echo $__env->make('admin.includes.alerts.success', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php echo $__env->make('admin.includes.alerts.error', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\green\resources\views/vendor_panel/layouts/app.blade.php ENDPATH**/ ?>