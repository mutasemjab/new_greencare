<?php $__env->startSection('title', 'معلومات المتجر'); ?>

<?php $__env->startSection('content'); ?>
<h4 class="fw-bold mb-4">معلومات المتجر</h4>

<div class="card border-0 shadow-sm mx-auto" style="max-width:850px;">
    <div class="card-body p-4">
        <form action="<?php echo e(route('vendor.profile.update')); ?>" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PATCH'); ?>

            <?php echo $__env->make('admin.vendors._fields', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

            <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i> حفظ</button>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('vendor_panel.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\green\resources\views/vendor_panel/profile.blade.php ENDPATH**/ ?>