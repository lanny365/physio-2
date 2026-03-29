<?php $__env->startSection('title', 'Cash Retrieval'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1><i class="fas fa-cash-register"></i> Cash Retrieval</h1>
        <p class="text-muted mb-0">Cash payments received by cashier.</p>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <div class="h5 mb-0">Total Cash Received: N<?php echo e(number_format($totalCash, 2)); ?></div>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Date</th>
                    <th>Patient</th>
                    <th>Amount</th>
                    <th>Cashier</th>
                    <th>Reference</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($payment->created_at?->format('M d, Y H:i')); ?></td>
                        <td><?php echo e($payment->patient->patient_name ?? 'N/A'); ?></td>
                        <td>N<?php echo e(number_format($payment->amount, 2)); ?></td>
                        <td><?php echo e($payment->cashier->name ?? 'N/A'); ?></td>
                        <td><?php echo e($payment->payment_reference ?: '-'); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">No cash payments found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    <?php echo e($payments->withQueryString()->links('pagination::bootstrap-5')); ?>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\physio-fit2\resources\views\account\cash\index.blade.php ENDPATH**/ ?>