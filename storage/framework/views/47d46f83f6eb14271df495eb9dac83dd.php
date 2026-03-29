<?php $__env->startSection('title', 'Admissions'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1><i class="fas fa-clipboard-list"></i> Admissions</h1>
        <p class="text-muted mb-0">Track active and discharged patients.</p>
    </div>
    <a href="<?php echo e(route('admissions.create')); ?>" class="btn btn-primary">New Admission</a>
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Patient</th>
                    <th>Ward</th>
                    <th>Type</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $admissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $admission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($admission->patient->patient_name); ?></td>
                        <td><?php echo e($admission->ward->ward_name); ?></td>
                        <td><?php echo e(strtoupper(str_replace('_', '-', $admission->admission_type))); ?></td>
                        <td><?php echo e($admission->admission_date->format('M d, Y H:i')); ?></td>
                        <td><?php echo e(ucfirst($admission->status)); ?></td>
                        <td class="text-end d-flex gap-2 justify-content-end">
                            <a href="<?php echo e(route('admissions.show', $admission)); ?>" class="btn btn-sm btn-outline-info">View</a>
                            <?php if($admission->status === 'active'): ?>
                                <form action="<?php echo e(route('admissions.discharge', $admission)); ?>" method="POST"><?php echo csrf_field(); ?><button class="btn btn-sm btn-outline-success" type="submit">Discharge</button></form>
                                <form action="<?php echo e(route('admissions.cancel', $admission)); ?>" method="POST"><?php echo csrf_field(); ?><button class="btn btn-sm btn-outline-danger" type="submit">Cancel</button></form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="6" class="text-muted text-center py-4">No admissions yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\physio-fit2\resources\views\admissions\index.blade.php ENDPATH**/ ?>