<?php $__env->startSection('title', 'Ward Management'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1><i class="fas fa-hospital"></i> Ward Management</h1>
        <p class="text-muted mb-0">Configure branch wards, pricing, and shared/private capacity.</p>
    </div>
    <a href="<?php echo e(route('wards.create')); ?>" class="btn btn-primary">Add Ward</a>
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Branch</th>
                    <th>Ward</th>
                    <th>Type</th>
                    <th>Capacity</th>
                    <th>In-Patient Price</th>
                    <th>Out-Patient Price</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $wards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ward): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($ward->branch->branch_name ?? 'Central Office'); ?></td>
                        <td><?php echo e($ward->ward_name); ?></td>
                        <td><?php echo e(ucfirst($ward->ward_type)); ?></td>
                        <td><?php echo e($ward->capacity); ?></td>
                        <td>N<?php echo e(number_format($ward->inward_charge, 2)); ?></td>
                        <td>N<?php echo e(number_format($ward->outward_charge, 2)); ?></td>
                        <td><?php echo e($ward->is_active ? 'Active' : 'Inactive'); ?></td>
                        <td class="text-end d-flex gap-2 justify-content-end">
                            <a href="<?php echo e(route('wards.show', $ward)); ?>" class="btn btn-sm btn-outline-info">View</a>
                            <a href="<?php echo e(route('wards.edit', $ward)); ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="8" class="text-muted text-center py-4">No wards created yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\physio-fit2\resources\views\wards\index.blade.php ENDPATH**/ ?>