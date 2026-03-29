<?php $__env->startSection('title', 'Create Journal Entry'); ?>

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-primary text-white">Create Journal Entry</div>
            <div class="card-body">
                <form action="<?php echo e(route('account.journal.store')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label">Entry Date</label><input type="date" name="entry_date" class="form-control" value="<?php echo e(old('entry_date', now()->toDateString())); ?>" required></div>
                        <div class="col-md-6"><label class="form-label">Reference</label><input type="text" name="reference" class="form-control" value="<?php echo e(old('reference')); ?>" required></div>
                        <div class="col-md-6"><label class="form-label">GL Account</label><select name="gl_account_id" class="form-select" required><option value="">Select GL account</option><?php $__currentLoopData = $glAccounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $account): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($account->id); ?>"><?php echo e($account->account_code); ?> - <?php echo e($account->account_name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
                        <div class="col-md-6"><label class="form-label">Account Type</label><select name="account_type" class="form-select" required><option value="asset">Asset</option><option value="liability">Liability</option><option value="equity">Equity</option><option value="income">Income</option><option value="expense">Expense</option></select></div>
                        <div class="col-md-6"><label class="form-label">Debit</label><input type="number" step="0.01" min="0" name="debit" class="form-control" value="<?php echo e(old('debit', 0)); ?>"></div>
                        <div class="col-md-6"><label class="form-label">Credit</label><input type="number" step="0.01" min="0" name="credit" class="form-control" value="<?php echo e(old('credit', 0)); ?>"></div>
                        <div class="col-12"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="3" required><?php echo e(old('description')); ?></textarea></div>
                    </div>
                    <div class="d-flex gap-2 mt-4"><button class="btn btn-primary" type="submit">Post Entry</button><a href="<?php echo e(route('account.journal.index')); ?>" class="btn btn-secondary">Cancel</a></div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\physio-fit2\resources\views\accounting\journal-entries\create.blade.php ENDPATH**/ ?>