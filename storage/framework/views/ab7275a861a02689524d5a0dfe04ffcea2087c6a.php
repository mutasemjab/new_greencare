<?php $__env->startSection('title', 'الطلبات'); ?>

<?php $__env->startSection('content'); ?>
<h4 class="fw-bold mb-4">الطلبات</h4>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="<?php echo e(route('vendor.orders.index')); ?>" class="row g-3">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control" placeholder="رقم الطلب أو اسم/هاتف العميل..." value="<?php echo e(request('search')); ?>">
            </div>
            <div class="col-md-4">
                <select name="status" class="form-select">
                    <option value="">-- جميع الحالات --</option>
                    <?php $__currentLoopData = ['pending' => 'بانتظار التأكيد', 'confirmed' => 'مؤكد', 'processing' => 'قيد التجهيز', 'shipped' => 'تم الشحن', 'delivered' => 'تم التوصيل', 'cancelled' => 'ملغي']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($k); ?>" <?php if(request('status') === $k): echo 'selected'; endif; ?>><?php echo e($v); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-outline-primary w-100"><i class="bi bi-search me-1"></i> بحث</button>
                <a href="<?php echo e(route('vendor.orders.index')); ?>" class="btn btn-outline-secondary w-100"><i class="bi bi-x-lg"></i></a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <?php echo $__env->make('vendor_panel.orders._table', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
    <?php if($orders->hasPages()): ?>
    <div class="card-footer bg-transparent d-flex justify-content-center"><?php echo e($orders->links()); ?></div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('vendor_panel.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\green\resources\views/vendor_panel/orders/index.blade.php ENDPATH**/ ?>