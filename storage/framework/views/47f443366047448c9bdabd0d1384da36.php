<?php $__env->startSection('title', 'User Details'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1><i class="fas fa-user"></i> User Details</h1>
        <p class="text-muted mb-0"><?php echo e($user->name); ?></p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?php echo e(route('users.edit', $user)); ?>" class="btn btn-warning">Edit User</a>
        <a href="<?php echo e(route('users.index')); ?>" class="btn btn-secondary">Back</a>
    </div>
</div>
<div class="card">
    <div class="card-body row g-3">
        <div class="col-md-6"><strong>Email:</strong> <?php echo e($user->email); ?></div>
        <div class="col-md-6"><strong>Phone:</strong> <?php echo e($user->phone_number ?: '-'); ?></div>
        <div class="col-md-6"><strong>Role:</strong> <?php echo e($user->role->name ?? '-'); ?></div>
        <div class="col-md-6"><strong>Branch:</strong> <?php echo e($user->branch->branch_name ?? 'Not assigned'); ?></div>
        <div class="col-md-6"><strong>Status:</strong> <?php echo e($user->is_active ? 'Active' : 'Inactive'); ?></div>
        <div class="col-md-6"><strong>Address:</strong> <?php echo e($user->address ?: '-'); ?></div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\physio-fit2\resources\views\users\show.blade.php ENDPATH**/ ?>