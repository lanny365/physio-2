<?php $__env->startSection('title', 'Expenses'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1><i class="fas fa-receipt"></i> Expenses</h1>
        <p class="text-muted mb-0">Recorded operational expenses.</p>
    </div>
    <a href="<?php echo e(route('account.expenses.create')); ?>" class="btn btn-primary">New Expense</a>
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Amount</th>
                    <th>Method</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $expenses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $expense): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($expense->expense_date->format('M d, Y')); ?></td>
                        <td><?php echo e($expense->expense_name); ?></td>
                        <td><?php echo e($expense->category); ?></td>
                        <td>N<?php echo e(number_format($expense->amount, 2)); ?></td>
                        <td><?php echo e(ucfirst($expense->payment_method)); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="5" class="text-muted text-center py-4">No expenses yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\physio-fit2\resources\views\accounting\expenses\index.blade.php ENDPATH**/ ?>