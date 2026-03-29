<?php $__env->startSection('title', 'Ward Details'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1><i class="fas fa-hospital"></i> <?php echo e($ward->ward_name); ?></h1>
        <p class="text-muted mb-0"><?php echo e($ward->branch->branch_name ?? 'Central'); ?> | <?php echo e(ucfirst($ward->ward_type)); ?> ward</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?php echo e(route('wards.edit', $ward)); ?>" class="btn btn-warning">Edit</a>
        <a href="<?php echo e(route('wards.index')); ?>" class="btn btn-secondary">Back</a>
    </div>
</div>
<div class="card">
    <div class="card-body row g-3">
        <div class="col-md-4"><strong>Branch:</strong> <?php echo e($ward->branch->branch_name ?? 'Central Office'); ?></div>
        <div class="col-md-4"><strong>Capacity:</strong> <?php echo e($ward->capacity); ?></div>
        <div class="col-md-4"><strong>Type:</strong> <?php echo e(ucfirst($ward->ward_type)); ?></div>
        <div class="col-md-4"><strong>In-Patient Price:</strong> N<?php echo e(number_format($ward->inward_charge, 2)); ?></div>
        <div class="col-md-4"><strong>Out-Patient Price:</strong> N<?php echo e(number_format($ward->outward_charge, 2)); ?></div>
        <div class="col-md-4"><strong>Discount Rate:</strong> <?php echo e(number_format($ward->discount_rate, 2)); ?>%</div>
        <div class="col-md-4"><strong>Active Admissions:</strong> <?php echo e($activeAdmissions); ?></div>
        <div class="col-md-4"><strong>Status:</strong> <?php echo e($ward->is_active ? 'Active' : 'Inactive'); ?></div>
        <div class="col-12"><strong>Description:</strong> <?php echo e($ward->description ?: '-'); ?></div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\physio-fit2\resources\views\wards\show.blade.php ENDPATH**/ ?>