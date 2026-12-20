<?php $__env->startSection('title', 'طلب #' . $order->id); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="<?php echo e(route('vendor.orders.index')); ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-right"></i></a>
    <h4 class="mb-0 fw-bold">طلب رقم #<?php echo e($order->id); ?></h4>
    <?php echo $__env->make('vendor_panel.orders._status', ['status' => $order->status], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-transparent fw-bold"><i class="bi bi-person-circle me-2"></i>معلومات العميل</div>
            <div class="card-body row g-3">
                <div class="col-sm-6"><div class="text-muted small">الاسم</div><div class="fw-semibold"><?php echo e($order->user?->name ?? '—'); ?></div></div>
                <div class="col-sm-6"><div class="text-muted small">الهاتف</div><div class="fw-semibold"><?php echo e($order->user?->phone ?? '—'); ?></div></div>
                <div class="col-sm-6"><div class="text-muted small">منطقة التوصيل</div><div class="fw-semibold"><?php echo e($order->deliveryZone?->name ?? '—'); ?></div></div>
                <div class="col-12">
                    <div class="text-muted small">العنوان</div>
                    <div class="fw-semibold">
                        <?php if($order->address): ?>
                            <?php echo e($order->address->label); ?> — <?php echo e($order->address->address); ?>, <?php echo e($order->address->city); ?>

                        <?php else: ?> — <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-transparent fw-bold"><i class="bi bi-cart me-2"></i>المنتجات</div>
            <div class="card-body p-0">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr><th>المنتج</th><th class="text-center">الكمية</th><th class="text-end">السعر</th><th class="text-end">المجموع</th></tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td class="fw-semibold"><?php echo e($item->product?->name ?? $item->product_name); ?></td>
                            <td class="text-center"><?php echo e($item->quantity); ?></td>
                            <td class="text-end"><?php echo e(number_format($item->unit_price, 2)); ?> JD</td>
                            <td class="text-end fw-semibold"><?php echo e(number_format($item->total, 2)); ?> JD</td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                    <tfoot class="table-light">
                        <tr><td colspan="3" class="text-end">المجموع الفرعي:</td><td class="text-end"><?php echo e(number_format($order->subtotal, 2)); ?> JD</td></tr>
                        <tr><td colspan="3" class="text-end">رسوم التوصيل:</td><td class="text-end"><?php echo e(number_format($order->delivery_fee, 2)); ?> JD</td></tr>
                        <tr><td colspan="3" class="text-end fw-bold">الإجمالي:</td><td class="text-end fw-bold text-primary"><?php echo e(number_format($order->total, 2)); ?> JD</td></tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <?php if($order->notes): ?>
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent fw-bold"><i class="bi bi-chat-text me-2"></i>ملاحظات</div>
            <div class="card-body"><p class="mb-0"><?php echo e($order->notes); ?></p></div>
        </div>
        <?php endif; ?>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent fw-bold"><i class="bi bi-arrow-repeat me-2"></i>تحديث الحالة</div>
            <div class="card-body">
                <form action="<?php echo e(route('vendor.orders.status', $order)); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PATCH'); ?>
                    <select name="status" class="form-select mb-3">
                        <?php $__currentLoopData = ['pending' => 'بانتظار التأكيد', 'confirmed' => 'مؤكد', 'processing' => 'قيد التجهيز', 'shipped' => 'تم الشحن', 'delivered' => 'تم التوصيل', 'cancelled' => 'ملغي']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($k); ?>" <?php if($order->status === $k): echo 'selected'; endif; ?>><?php echo e($v); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-check-lg me-1"></i> تحديث</button>
                </form>
                <hr>
                <div class="small text-muted">تاريخ الطلب: <?php echo e($order->created_at->format('Y/m/d H:i')); ?></div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('vendor_panel.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\green\resources\views/vendor_panel/orders/show.blade.php ENDPATH**/ ?>