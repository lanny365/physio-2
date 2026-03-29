<?php $__env->startSection('title', 'Discounted Wards'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header mb-4">
    <h1><i class="fas fa-percent"></i> Discounted Wards Report</h1>
    <p class="text-muted">Admissions in wards with discounts applied</p>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Patient</th>
                    <th>Ward</th>
                    <th>Discount Rate</th>
                    <th>Admission Type</th>
                    <th>Admission Date</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $admissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $admission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($admission->patient->patient_name ?? 'N/A'); ?></td>
                        <td><?php echo e($admission->ward->ward_name ?? 'N/A'); ?></td>
                        <td><?php echo e(number_format($admission->ward->discount_rate ?? 0, 2)); ?>%</td>
                        <td><?php echo e(ucfirst($admission->admission_type)); ?></td>
                        <td><?php echo e($admission->admission_date?->format('M d, Y')); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" class="text-center py-4">No discounted ward admissions found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    <?php echo e($admissions->links('pagination::bootstrap-5')); ?>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\physio-fit2\resources\views\cashier\reports\discounted-wards.blade.php ENDPATH**/ ?>