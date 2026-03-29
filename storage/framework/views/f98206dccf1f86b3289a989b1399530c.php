<?php $__env->startSection('title', 'Journal Entries'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1><i class="fas fa-book"></i> Journal Entries</h1>
        <p class="text-muted mb-0">Posted accounting entries with GL accounts.</p>
    </div>
    <a href="<?php echo e(route('account.journal.create')); ?>" class="btn btn-primary">New Entry</a>
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Reference</th>
                    <th>Description</th>
                    <th>Debit</th>
                    <th>Credit</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $entries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $entry): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($entry->entry_date->format('M d, Y')); ?></td>
                        <td><?php echo e($entry->reference); ?></td>
                        <td><?php echo e($entry->description); ?></td>
                        <td>N<?php echo e(number_format($entry->debit, 2)); ?></td>
                        <td>N<?php echo e(number_format($entry->credit, 2)); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="5" class="text-muted text-center py-4">No journal entries yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\physio-fit2\resources\views\accounting\journal-entries\index.blade.php ENDPATH**/ ?>