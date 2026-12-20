<div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
            <tr>
                <th>#</th>
                <th>العميل</th>
                <th>الإجمالي</th>
                <th>الحالة</th>
                <th>تاريخ الطلب</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td class="text-muted small"><?php echo e($order->id); ?></td>
                <td>
                    <div class="fw-semibold"><?php echo e($order->user?->name ?? '—'); ?></div>
                    <div class="small text-muted"><?php echo e($order->user?->phone); ?></div>
                </td>
                <td class="fw-bold"><?php echo e(number_format($order->total, 2)); ?> JD</td>
                <td><?php echo $__env->make('vendor_panel.orders._status', ['status' => $order->status], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?></td>
                <td class="small text-muted"><?php echo e($order->created_at->format('Y/m/d H:i')); ?></td>
                <td><a href="<?php echo e(route('vendor.orders.show', $order)); ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="6" class="text-center text-muted py-5"><i class="bi bi-inbox fs-3 d-block mb-2"></i>لا توجد طلبات بعد</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php /**PATH C:\xampp\htdocs\green\resources\views/vendor_panel/orders/_table.blade.php ENDPATH**/ ?>