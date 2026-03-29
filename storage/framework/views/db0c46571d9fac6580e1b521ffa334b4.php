<?php $__env->startSection('title', 'Budgets'); ?>

<?php $__env->startSection('content'); ?>
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <div class="small text-uppercase text-muted">Budgeted Total</div>
                <div class="display-6 fw-bold">N<?php echo e(number_format($totals['budgeted'], 2)); ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <div class="small text-uppercase text-muted">Actual Spent</div>
                <div class="display-6 fw-bold text-danger">N<?php echo e(number_format($totals['spent'], 2)); ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <div class="small text-uppercase text-muted">Variance</div>
                <div class="display-6 fw-bold <?php echo e($totals['variance'] < 0 ? 'text-danger' : 'text-success'); ?>">
                    <?php echo e($totals['variance'] < 0 ? '-N' . number_format(abs($totals['variance']), 2) : 'N' . number_format($totals['variance'], 2)); ?>

                </div>
            </div>
        </div>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1><i class="fas fa-wallet"></i> Budget Management</h1>
        <p class="text-muted mb-0">Track planned spending against posted expenses by category and period.</p>
    </div>
    <a href="<?php echo e(route('account.budgets.create')); ?>" class="btn btn-primary">New Budget</a>
</div>

<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Budget</th>
                    <th>Period</th>
                    <th>Category</th>
                    <th class="text-end">Budgeted</th>
                    <th class="text-end">Actual</th>
                    <th class="text-end">Variance</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $budgets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $budget): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td>
                            <div class="fw-semibold"><?php echo e($budget->budget_name); ?></div>
                            <div class="text-muted small">
                                <?php echo e($budget->branch->branch_name ?? 'Central / Shared'); ?>

                                <?php if($budget->glAccount): ?>
                                    | <?php echo e($budget->glAccount->account_code); ?>

                                <?php endif; ?>
                            </div>
                        </td>
                        <td><?php echo e($budget->period_start?->format('M d, Y')); ?> - <?php echo e($budget->period_end?->format('M d, Y')); ?></td>
                        <td><?php echo e($budget->category); ?></td>
                        <td class="text-end fw-semibold">N<?php echo e(number_format($budget->amount, 2)); ?></td>
                        <td class="text-end text-danger fw-semibold">N<?php echo e(number_format($budget->actual_spent, 2)); ?></td>
                        <td class="text-end fw-bold <?php echo e($budget->variance < 0 ? 'text-danger' : 'text-success'); ?>">
                            <?php echo e($budget->variance < 0 ? '-N' . number_format(abs($budget->variance), 2) : 'N' . number_format($budget->variance, 2)); ?>

                        </td>
                        <td>
                            <span class="badge <?php echo e($budget->status === 'active' ? 'bg-success' : ($budget->status === 'draft' ? 'bg-secondary' : 'bg-dark')); ?>">
                                <?php echo e(ucfirst($budget->status)); ?>

                            </span>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-5">No budgets created yet.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    <?php echo e($budgets->links('pagination::bootstrap-5')); ?>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\physio-fit2\resources\views\accounting\budgets\index.blade.php ENDPATH**/ ?>