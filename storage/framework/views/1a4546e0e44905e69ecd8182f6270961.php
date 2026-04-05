<?php $__env->startSection('title', 'Account Category Report'); ?>

<?php
    $pageTitle = 'Account Category Report';
    $pageSubtitle = 'Registered Account IDs and Account Categories from the live GL hierarchy setup.';
    $pageIcon = 'fas fa-id-card';
?>

<?php $__env->startPush('styles'); ?>
<style>
    .account-id-card,
    .account-id-table-card {
        border: 1px solid #e3ebf3;
        box-shadow: 0 14px 28px rgba(15, 23, 42, 0.05);
    }

    .account-id-code {
        font-family: "Consolas", "Courier New", monospace;
        font-size: 0.88rem;
        font-weight: 800;
        color: #1d405e;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="row g-3 mb-4">
    <?php $__currentLoopData = $accountClasses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $class): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-md-3">
                <div class="card border-0 account-id-card h-100">
                <div class="card-body">
                    <div class="text-muted small text-uppercase mb-2">Account ID <?php echo e($class['id']); ?></div>
                    <div class="h4 mb-1"><?php echo e($class['label']); ?></div>
                    <div class="small fw-semibold text-secondary mb-2"><?php echo e($class['code']); ?></div>
                    <div class="small text-muted mb-3"><?php echo e($class['description']); ?></div>
                    <div class="small">
                        <strong>Total:</strong> <?php echo e(number_format($class['total_count'])); ?>

                    </div>
                    <div class="small">
                        <strong>Categories:</strong> <?php echo e(number_format($class['category_count'])); ?>

                    </div>
                    <div class="small">
                        <strong>Lower Levels:</strong> <?php echo e(number_format($class['detail_count'])); ?>

                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<div class="card border-0 account-id-table-card">
    <div class="card-header bg-white border-0 pt-4">
        <h5 class="mb-1">Registered Account ID List</h5>
        <p class="text-muted mb-0">This table shows the live Account IDs currently created in GL Setup.</p>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Account ID</th>
                        <th>Account Code</th>
                        <th>Account Name</th>
                        <th>Account Type</th>
                        <th>Categories</th>
                        <th>Lower Levels</th>
                        <th>Total Accounts</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $accountClasses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $class): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><span class="account-id-code"><?php echo e($class['id']); ?></span></td>
                            <td><span class="account-id-code"><?php echo e($class['code']); ?></span></td>
                            <td class="fw-semibold"><?php echo e($class['label']); ?></td>
                            <td><?php echo e(ucfirst($class['account_type'])); ?></td>
                            <td><?php echo e(number_format($class['category_count'])); ?></td>
                            <td><?php echo e(number_format($class['detail_count'])); ?></td>
                            <td><?php echo e(number_format($class['total_count'])); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card border-0 account-id-table-card mt-4">
    <div class="card-header bg-white border-0 pt-4">
        <h5 class="mb-1">Registered Account Category List</h5>
        <p class="text-muted mb-0">This table shows the live Account Categories created under each Account ID.</p>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Control ID</th>
                        <th>Account Category</th>
                        <th>Account ID</th>
                        <th>Account ID Name</th>
                        <th>Sub Accounts</th>
                        <th>Account Details</th>
                        <th>Total Accounts</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $controlAccounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $controlAccount): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><span class="account-id-code"><?php echo e($controlAccount['id']); ?></span></td>
                            <td>
                                <div class="fw-semibold"><?php echo e($controlAccount['label']); ?></div>
                                <div class="small text-muted"><?php echo e($controlAccount['description']); ?></div>
                            </td>
                            <td><span class="account-id-code"><?php echo e($controlAccount['account_class_id']); ?></span></td>
                            <td><?php echo e($controlAccount['account_class_label']); ?></td>
                            <td><?php echo e(number_format($controlAccount['sub_count'])); ?></td>
                            <td><?php echo e(number_format($controlAccount['detail_count'])); ?></td>
                            <td><?php echo e(number_format($controlAccount['total_count'])); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\physio-fit2\resources\views\account\reports\account-id.blade.php ENDPATH**/ ?>