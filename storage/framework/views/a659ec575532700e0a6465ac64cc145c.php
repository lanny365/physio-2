<?php $__env->startSection('title', 'Create Budget'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1><i class="fas fa-wallet"></i> Create Budget</h1>
        <p class="text-muted mb-0">Set a budget period and compare it later with posted expenses.</p>
    </div>
    <a href="<?php echo e(route('account.budgets.index')); ?>" class="btn btn-outline-secondary">Back to Budgets</a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <form action="<?php echo e(route('account.budgets.store')); ?>" method="POST" class="row g-3">
            <?php echo csrf_field(); ?>

            <?php if (! (auth()->user()->branch_id && !auth()->user()->isSuperAdmin() && !auth()->user()->isAdmin())): ?>
                <div class="col-md-6">
                    <label class="form-label">Branch</label>
                    <select name="branch_id" class="form-select">
                        <option value="">Central / Shared</option>
                        <?php $__currentLoopData = $branches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($branch->id); ?>" <?php if(old('branch_id') == $branch->id): echo 'selected'; endif; ?>><?php echo e($branch->branch_name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
            <?php endif; ?>

            <div class="col-md-6">
                <label class="form-label">GL Account</label>
                <select name="gl_account_id" class="form-select">
                    <option value="">Optional</option>
                    <?php $__currentLoopData = $glAccounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $account): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($account->id); ?>" <?php if(old('gl_account_id') == $account->id): echo 'selected'; endif; ?>><?php echo e($account->account_code); ?> - <?php echo e($account->account_name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label">Budget Name</label>
                <input type="text" name="budget_name" class="form-control" value="<?php echo e(old('budget_name')); ?>" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Category</label>
                <input list="budget-categories" name="category" class="form-control" value="<?php echo e(old('category')); ?>" required>
                <datalist id="budget-categories">
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($category); ?>"></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </datalist>
            </div>

            <div class="col-md-4">
                <label class="form-label">Budget Amount</label>
                <input type="number" step="0.01" min="0.01" name="amount" class="form-control" value="<?php echo e(old('amount')); ?>" required>
            </div>

            <div class="col-md-4">
                <label class="form-label">Period Start</label>
                <input type="date" name="period_start" class="form-control" value="<?php echo e(old('period_start', now()->startOfMonth()->toDateString())); ?>" required>
            </div>

            <div class="col-md-4">
                <label class="form-label">Period End</label>
                <input type="date" name="period_end" class="form-control" value="<?php echo e(old('period_end', now()->endOfMonth()->toDateString())); ?>" required>
            </div>

            <div class="col-md-4">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="active" <?php if(old('status', 'active') === 'active'): echo 'selected'; endif; ?>>Active</option>
                    <option value="draft" <?php if(old('status') === 'draft'): echo 'selected'; endif; ?>>Draft</option>
                    <option value="closed" <?php if(old('status') === 'closed'): echo 'selected'; endif; ?>>Closed</option>
                </select>
            </div>

            <div class="col-12">
                <label class="form-label">Notes</label>
                <textarea name="notes" class="form-control" rows="4"><?php echo e(old('notes')); ?></textarea>
            </div>

            <div class="col-12 d-flex gap-2 pt-2">
                <button type="submit" class="btn btn-primary">Save Budget</button>
                <a href="<?php echo e(route('account.budgets.index')); ?>" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\physio-fit2\resources\views\accounting\budgets\create.blade.php ENDPATH**/ ?>