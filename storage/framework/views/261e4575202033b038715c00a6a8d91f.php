<?php $__env->startSection('title', 'Create Expense'); ?>

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-primary text-white">Record Expense</div>
            <div class="card-body">
                <form action="<?php echo e(route('account.expenses.store')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label">Expense Name</label><input type="text" name="expense_name" class="form-control" value="<?php echo e(old('expense_name')); ?>" required></div>
                        <div class="col-md-6"><label class="form-label">Category</label><input type="text" name="category" class="form-control" value="<?php echo e(old('category')); ?>" required></div>
                        <div class="col-md-6"><label class="form-label">Amount</label><input type="number" step="0.01" min="0.01" name="amount" class="form-control" value="<?php echo e(old('amount')); ?>" required></div>
                        <div class="col-md-6"><label class="form-label">Expense Date</label><input type="date" name="expense_date" class="form-control" value="<?php echo e(old('expense_date', now()->toDateString())); ?>" required></div>
                        <div class="col-md-6"><label class="form-label">Payment Method</label><select name="payment_method" class="form-select" required><option value="cash">Cash</option><option value="bank">Bank</option><option value="check">Check</option></select></div>
                        <div class="col-md-6"><label class="form-label">GL Account</label><select name="gl_account_id" class="form-select"><option value="">Select expense GL account</option><?php $__currentLoopData = $glAccounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $account): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($account->id); ?>"><?php echo e($account->account_code); ?> - <?php echo e($account->account_name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
                        <div class="col-md-6"><label class="form-label">Reference Number</label><input type="text" name="reference_number" class="form-control" value="<?php echo e(old('reference_number')); ?>"></div>
                        <div class="col-12"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="3"><?php echo e(old('description')); ?></textarea></div>
                    </div>
                    <div class="d-flex gap-2 mt-4"><button class="btn btn-primary" type="submit">Record Expense</button><a href="<?php echo e(route('account.expenses.index')); ?>" class="btn btn-secondary">Cancel</a></div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\physio-fit2\resources\views\accounting\expenses\create.blade.php ENDPATH**/ ?>