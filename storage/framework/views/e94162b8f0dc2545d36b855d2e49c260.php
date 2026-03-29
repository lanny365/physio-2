<?php $__env->startSection('title', 'Revenue Report'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1><i class="fas fa-money-bill-wave"></i> Revenue Report</h1>
        <p class="text-muted">Payment received and income analysis</p>
    </div>
    <button onclick="window.print()" class="btn btn-outline-secondary">
        <i class="fas fa-print"></i> Print
    </button>
</div>

<div class="row mb-3">
    <div class="col-lg-3">
        <div class="card stat-card">
            <div class="card-body">
                <i class="fas fa-money-bill text-lg"></i>
                <h6 class="text-muted mb-1">Total Revenue</h6>
                <div class="h3"><?php echo e(number_format($totalRevenue, 2)); ?></div>
            </div>
        </div>
    </div>
    <div class="col-lg-3">
        <div class="card stat-card">
            <div class="card-body">
                <i class="fas fa-coins text-lg"></i>
                <h6 class="text-muted mb-1">Cash Received</h6>
                <div class="h3"><?php echo e(number_format($cashRevenue, 2)); ?></div>
            </div>
        </div>
    </div>
    <div class="col-lg-3">
        <div class="card stat-card">
            <div class="card-body">
                <i class="fas fa-university text-lg"></i>
                <h6 class="text-muted mb-1">Bank Transfer</h6>
                <div class="h3"><?php echo e(number_format($bankRevenue, 2)); ?></div>
            </div>
        </div>
    </div>
    <div class="col-lg-3">
        <div class="card stat-card">
            <div class="card-body">
                <i class="fas fa-check-square text-lg"></i>
                <h6 class="text-muted mb-1">Cheque</h6>
                <div class="h3"><?php echo e(number_format($chequeRevenue, 2)); ?></div>
            </div>
        </div>
    </div>
</div>

<div class="row mb-3">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Revenue by Payment Method</div>
            <div class="card-body">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Method</th>
                            <th>Amount</th>
                            <th>Percentage</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><i class="fas fa-money-bill"></i> Cash</td>
                            <td><?php echo e(number_format($cashRevenue, 2)); ?></td>
                            <td><?php echo e($totalRevenue > 0 ? round(($cashRevenue / $totalRevenue) * 100) : 0); ?>%</td>
                        </tr>
                        <tr>
                            <td><i class="fas fa-university"></i> Bank Transfer</td>
                            <td><?php echo e(number_format($bankRevenue, 2)); ?></td>
                            <td><?php echo e($totalRevenue > 0 ? round(($bankRevenue / $totalRevenue) * 100) : 0); ?>%</td>
                        </tr>
                        <tr>
                            <td><i class="fas fa-check-square"></i> Cheque</td>
                            <td><?php echo e(number_format($chequeRevenue, 2)); ?></td>
                            <td><?php echo e($totalRevenue > 0 ? round(($chequeRevenue / $totalRevenue) * 100) : 0); ?>%</td>
                        </tr>
                        <tr class="table-active">
                            <td><strong>Total</strong></td>
                            <td><strong><?php echo e(number_format($totalRevenue, 2)); ?></strong></td>
                            <td><strong>100%</strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Daily Revenue Summary</div>
            <div class="card-body">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Transactions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $dailyRevenue; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $day => $amount): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><?php echo e($day); ?></td>
                                <td><?php echo e(number_format($amount['total'], 2)); ?></td>
                                <td><?php echo e($amount['count']); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="3" class="text-center">No payment activity in this period.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">Recent Payments</div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Date</th>
                    <th>Patient</th>
                    <th>Amount</th>
                    <th>Method</th>
                    <th>Received By</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $recentPayments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($payment->created_at->format('d M Y H:i')); ?></td>
                        <td><?php echo e($payment->patient->patient_name ?? 'N/A'); ?></td>
                        <td><?php echo e(number_format($payment->amount, 2)); ?></td>
                        <td>
                            <?php if($payment->payment_type === 'cash'): ?>
                                <span class="badge bg-success">Cash</span>
                            <?php elseif($payment->payment_type === 'bank_transfer'): ?>
                                <span class="badge bg-info">Bank</span>
                            <?php else: ?>
                                <span class="badge bg-warning">Cheque</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo e($payment->cashier->name ?? 'N/A'); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" class="text-center py-4">No payments found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    <?php echo e($payments->withQueryString()->links()); ?>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\physio-fit2\resources\views\reports\revenue.blade.php ENDPATH**/ ?>