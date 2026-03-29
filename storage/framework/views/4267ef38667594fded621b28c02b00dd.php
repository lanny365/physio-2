<?php $__env->startSection('title', 'Patients Owing'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header mb-4">
    <h1><i class="fas fa-exclamation-circle"></i> Patients Owing</h1>
    <p class="text-muted">Active patients with outstanding balances</p>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Patient</th>
                    <th>Card Number</th>
                    <th>Phone</th>
                    <th>Amount Owed</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $patients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $patient): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($patient->patient_name); ?></td>
                        <td><?php echo e($patient->card_number); ?></td>
                        <td><?php echo e($patient->phone_number ?? '-'); ?></td>
                        <td><?php echo e(number_format($patient->owedAmount(), 2)); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="4" class="text-center py-4">No patients with outstanding balances.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\physio-fit2\resources\views\cashier\reports\patient-owing.blade.php ENDPATH**/ ?>