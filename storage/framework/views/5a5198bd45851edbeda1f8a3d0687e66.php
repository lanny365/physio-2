<?php $__env->startSection('title', 'User Audit Trail - Physio Fit'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1><i class="fas fa-history"></i> User Audit Trail</h1>
        <p class="text-muted">Recent activity for <?php echo e($user->name); ?></p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?php echo e(route('users.show', $user)); ?>" class="btn btn-outline-primary">
            <i class="fas fa-user"></i> User Details
        </a>
        <a href="<?php echo e(route('audit-trails.index')); ?>" class="btn btn-secondary">
            <i class="fas fa-list"></i> All Audit Trails
        </a>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Date</th>
                    <th>Action</th>
                    <th>Model</th>
                    <th>Model ID</th>
                    <th>Changes</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $trails; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($trail->created_at?->format('M d, Y H:i') ?? '-'); ?></td>
                        <td><span class="badge bg-info"><?php echo e(ucfirst($trail->action)); ?></span></td>
                        <td><?php echo e($trail->model); ?></td>
                        <td><?php echo e($trail->model_id); ?></td>
                        <td>
                            <?php if(!empty($trail->changes)): ?>
                                <pre class="mb-0 small"><?php echo e(json_encode($trail->changes, JSON_PRETTY_PRINT)); ?></pre>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">No audit records found for this user.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if($trails->hasPages()): ?>
    <nav class="mt-4">
        <?php echo e($trails->links('pagination::bootstrap-5')); ?>

    </nav>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\physio-fit2\resources\views\users\audit-trail.blade.php ENDPATH**/ ?>