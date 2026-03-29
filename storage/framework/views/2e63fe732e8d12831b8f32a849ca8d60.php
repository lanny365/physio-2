<?php $__env->startSection('title', 'Patient Management - Physio Fit'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1><i class="fas fa-user-injured"></i> Patient Management</h1>
        <p class="text-muted mb-0">View and manage registered patients for your branch.</p>
    </div>
    <a href="<?php echo e(route('care.patients.create')); ?>" class="btn btn-primary">
        <i class="fas fa-user-plus"></i> Register Patient
    </a>
</div>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <div class="small text-muted text-uppercase">Patients Listed</div>
                <div class="h3 mb-0"><?php echo e($patients->total()); ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <div class="small text-muted text-uppercase">Current Page</div>
                <div class="h3 mb-0"><?php echo e($patients->currentPage()); ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <div class="small text-muted text-uppercase">Per Page</div>
                <div class="h3 mb-0"><?php echo e($patients->perPage()); ?></div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Patient</th>
                    <th>Branch</th>
                    <th>Type</th>
                    <th>Contact</th>
                    <th>Diagnosis</th>
                    <th>Wallet Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $patients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $patient): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php ($owedAmount = $patient->owedAmount()); ?>
                    <tr>
                        <td>
                            <div class="fw-semibold"><?php echo e($patient->patient_name); ?></div>
                            <div class="text-muted small"><?php echo e($patient->card_number ?: 'No card number'); ?></div>
                        </td>
                        <td><?php echo e($patient->branch->branch_name ?? 'Central Office'); ?></td>
                        <td>
                            <span class="badge bg-info">
                                <?php echo e(strtoupper(str_replace('_', '-', $patient->patient_type))); ?>

                            </span>
                        </td>
                        <td>
                            <div><?php echo e($patient->phone_number ?: '-'); ?></div>
                            <div class="text-muted small"><?php echo e($patient->email ?: 'No email'); ?></div>
                        </td>
                        <td><?php echo e($patient->diagnosis ?: '-'); ?></td>
                        <td>
                            <div class="fw-semibold <?php echo e($owedAmount > 0 ? 'text-danger' : 'text-success'); ?>">
                                N<?php echo e(number_format($owedAmount, 2)); ?>

                            </div>
                            <div class="small text-muted">
                                <?php echo e($owedAmount > 0 ? 'Outstanding balance' : 'No amount owed'); ?>

                            </div>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm" role="group">
                                <a href="<?php echo e(route('care.patients.show', $patient)); ?>" class="btn btn-outline-info" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="<?php echo e(route('care.patients.edit', $patient)); ?>" class="btn btn-outline-primary" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-5">
                            <i class="fas fa-inbox"></i> No patients found.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if($patients->hasPages()): ?>
    <nav aria-label="Patient pagination" class="mt-4">
        <?php echo e($patients->links('pagination::bootstrap-5')); ?>

    </nav>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\physio-fit2\resources\views/care/patients/index.blade.php ENDPATH**/ ?>