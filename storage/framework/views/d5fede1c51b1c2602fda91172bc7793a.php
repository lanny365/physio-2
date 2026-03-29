<?php $__env->startSection('title', 'Payment Report'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header mb-4">
    <h1><i class="fas fa-file-invoice-dollar"></i> Payment Report</h1>
    <p class="text-muted">Cashier payment history and totals</p>
</div>

<div class="card mb-3">
    <div class="card-body">
        <div class="h5 mb-0">Total Amount: <?php echo e(number_format($totalAmount, 2)); ?></div>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Date</th>
                    <th>Reference</th>
                    <th>Patient</th>
                    <th>Billing</th>
                    <th>Type</th>
                    <th>Amount</th>
                    <th>Cashier</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($payment->created_at?->format('M d, Y H:i')); ?></td>
                        <td>
                            <span class="fw-semibold"><?php echo e($payment->payment_reference ?: '-'); ?></span>
                        </td>
                        <td><?php echo e($payment->patient->patient_name ?? 'N/A'); ?></td>
                        <td><?php echo e(ucfirst(str_replace('_', ' ', $payment->billing_category))); ?></td>
                        <td><?php echo e(ucfirst(str_replace('_', ' ', $payment->payment_type))); ?></td>
                        <td><?php echo e(number_format($payment->amount, 2)); ?></td>
                        <td><?php echo e($payment->cashier->name ?? 'N/A'); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" class="text-center py-4">No payments found.</td>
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

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\physio-fit2\resources\views\cashier\reports\payment-report.blade.php ENDPATH**/ ?>