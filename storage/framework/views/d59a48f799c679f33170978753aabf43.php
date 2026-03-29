<?php $__env->startSection('title', 'Balance Sheet'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1><i class="fas fa-balance-scale"></i> Balance Sheet</h1>
        <p class="text-muted mb-0">Snapshot as of <?php echo e(\Carbon\Carbon::parse($date)->format('M d, Y')); ?></p>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card"><div class="card-body"><h6 class="text-muted mb-1">Cash Payments</h6><div class="h4">N<?php echo e(number_format($cashPayments, 2)); ?></div></div></div>
    </div>
    <div class="col-md-4">
        <div class="card"><div class="card-body"><h6 class="text-muted mb-1">Bank Payments</h6><div class="h4">N<?php echo e(number_format($bankPayments, 2)); ?></div></div></div>
    </div>
    <div class="col-md-4">
        <div class="card"><div class="card-body"><h6 class="text-muted mb-1">Total Assets</h6><div class="h4">N<?php echo e(number_format($totalAssets, 2)); ?></div></div></div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="d-flex justify-content-between py-2 border-bottom">
            <span>Total Assets</span>
            <strong>N<?php echo e(number_format($totalAssets, 2)); ?></strong>
        </div>
        <div class="d-flex justify-content-between py-2">
            <span>Patient Deposit Liability</span>
            <strong>N<?php echo e(number_format($patientDepositLiability, 2)); ?></strong>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\physio-fit2\resources\views\account\reports\balance-sheet.blade.php ENDPATH**/ ?>