<?php $__env->startSection('title', 'Cash Flow'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1><i class="fas fa-money-bill-wave"></i> Cash Flow</h1>
        <p class="text-muted mb-0">From <?php echo e(\Carbon\Carbon::parse($startDate)->format('M d, Y')); ?> to <?php echo e(\Carbon\Carbon::parse($endDate)->format('M d, Y')); ?></p>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card"><div class="card-body"><h6 class="text-muted mb-1">Cash Inflows</h6><div class="h4">N<?php echo e(number_format($cashInflows, 2)); ?></div></div></div>
    </div>
    <div class="col-md-4">
        <div class="card"><div class="card-body"><h6 class="text-muted mb-1">Cash Outflows</h6><div class="h4">N<?php echo e(number_format($cashOutflows, 2)); ?></div></div></div>
    </div>
    <div class="col-md-4">
        <div class="card"><div class="card-body"><h6 class="text-muted mb-1">Net Cash Flow</h6><div class="h4 <?php echo e($netCashFlow >= 0 ? 'text-success' : 'text-danger'); ?>">N<?php echo e(number_format($netCashFlow, 2)); ?></div></div></div>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Date</th>
                    <th>Inflow</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $dailyFlow; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $flow): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e(\Carbon\Carbon::parse($flow->date)->format('M d, Y')); ?></td>
                        <td>N<?php echo e(number_format($flow->inflow, 2)); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="2" class="text-center text-muted py-4">No cash flow records found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\physio-fit2\resources\views\account\reports\cash-flow.blade.php ENDPATH**/ ?>