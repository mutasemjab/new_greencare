<?php $__env->startSection('title', 'الرئيسية'); ?>

<?php $__env->startSection('content'); ?>
<div class="row g-3 mb-4">
    <?php $__currentLoopData = [
        ['المنتجات', $stats['products'], 'bi-box-seam', 'primary'],
        ['طلبات بانتظار التأكيد', $stats['pending'], 'bi-hourglass-split', 'warning'],
        ['إجمالي الطلبات', $stats['orders'], 'bi-bag-check', 'info'],
        ['مبيعات تم توصيلها', number_format($stats['revenue'], 2) . ' JD', 'bi-cash-stack', 'success'],
    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label, $value, $icon, $color]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="col-sm-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 bg-<?php echo e($color); ?>-subtle text-<?php echo e($color); ?> d-flex align-items-center justify-content-center" style="width:48px;height:48px;font-size:1.4rem;">
                    <i class="bi <?php echo e($icon); ?>"></i>
                </div>
                <div>
                    <div class="text-muted small"><?php echo e($label); ?></div>
                    <div class="fs-4 fw-bold"><?php echo e($value); ?></div>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
        <span class="fw-bold">أحدث الطلبات</span>
        <a href="<?php echo e(route('vendor.orders.index')); ?>" class="btn btn-sm btn-outline-primary">عرض الكل</a>
    </div>
    <div class="card-body p-0">
        <?php echo $__env->make('vendor_panel.orders._table', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('vendor_panel.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\green\resources\views/vendor_panel/dashboard.blade.php ENDPATH**/ ?>