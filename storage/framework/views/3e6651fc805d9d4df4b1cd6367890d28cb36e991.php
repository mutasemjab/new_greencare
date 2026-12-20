<?php $__env->startSection('title', 'المتاجر'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid py-4">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <h4 class="mb-0 fw-bold">المتاجر</h4>
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('vendor-add')): ?>
        <a href="<?php echo e(route('admin.vendors.create')); ?>" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> إضافة متجر
        </a>
        <?php endif; ?>
    </div>

    <?php echo $__env->make('admin.includes.alerts.success', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('admin.includes.alerts.error', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="<?php echo e(route('admin.vendors.index')); ?>" class="row g-3">
                <div class="col-md-9">
                    <input type="text" name="search" class="form-control" placeholder="بحث بالاسم أو الهاتف..." value="<?php echo e(request('search')); ?>">
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-outline-primary w-100"><i class="bi bi-search me-1"></i> بحث</button>
                    <a href="<?php echo e(route('admin.vendors.index')); ?>" class="btn btn-outline-secondary w-100"><i class="bi bi-x-lg"></i></a>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>الشعار</th>
                            <th>الاسم</th>
                            <th>الهاتف</th>
                            <th>المنتجات</th>
                            <th>الطلبات</th>
                            <th>الحالة</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $vendors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vendor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td class="text-muted small"><?php echo e($vendor->id); ?></td>
                            <td>
                                <?php if($vendor->logo): ?>
                                    <img src="<?php echo e(Storage::disk('public')->url($vendor->logo)); ?>" class="rounded" style="width:48px;height:48px;object-fit:cover;">
                                <?php else: ?>
                                    <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width:48px;height:48px;"><i class="bi bi-shop text-secondary"></i></div>
                                <?php endif; ?>
                            </td>
                            <td class="fw-semibold"><?php echo e($vendor->name); ?></td>
                            <td><?php echo e($vendor->phone); ?></td>
                            <td><a href="<?php echo e(route('admin.store.products.index', ['vendor_id' => $vendor->id])); ?>"><?php echo e($vendor->products_count); ?></a></td>
                            <td><a href="<?php echo e(route('admin.orders.index', ['vendor_id' => $vendor->id])); ?>"><?php echo e($vendor->orders_count); ?></a></td>
                            <td>
                                <?php if($vendor->is_active): ?>
                                    <span class="badge bg-success-subtle text-success">مفعّل</span>
                                <?php else: ?>
                                    <span class="badge bg-danger-subtle text-danger">معطّل</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('vendor-edit')): ?>
                                    <a href="<?php echo e(route('admin.vendors.edit', $vendor)); ?>" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                                    <?php endif; ?>
                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('vendor-delete')): ?>
                                    <form action="<?php echo e(route('admin.vendors.destroy', $vendor)); ?>" method="POST" onsubmit="return confirm('هل أنت متأكد من الحذف؟')">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-5"><i class="bi bi-inbox fs-3 d-block mb-2"></i>لا توجد متاجر بعد</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php if($vendors->hasPages()): ?>
        <div class="card-footer bg-transparent d-flex justify-content-center"><?php echo e($vendors->links()); ?></div>
        <?php endif; ?>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\green\resources\views/admin/vendors/index.blade.php ENDPATH**/ ?>