<?php $__env->startSection('title', 'Physiotherapy Assessments'); ?>

<?php
    $patientCollection = $patients->getCollection();
    $completedCount = $patientCollection->filter(fn ($patient) => !is_null($patient->physiotherapyAssessment))->count();
    $pendingCount = $patientCollection->count() - $completedCount;
?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1><i class="fas fa-notes-medical"></i> Physiotherapy Assessments</h1>
        <p class="text-muted mb-0">Review patients and create or update their physiotherapy assessment records.</p>
    </div>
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
                <div class="small text-muted text-uppercase">Completed</div>
                <div class="h3 mb-0 text-success"><?php echo e($completedCount); ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <div class="small text-muted text-uppercase">Pending</div>
                <div class="h3 mb-0 text-warning"><?php echo e($pendingCount); ?></div>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-10">
                <label class="form-label">Search Patient</label>
                <input type="text" name="search" class="form-control" value="<?php echo e($search); ?>" placeholder="Search by patient name or card number">
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">Search</button>
            </div>
        </form>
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
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $patients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $patient): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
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
                        <td>
                            <?php if($patient->physiotherapyAssessment): ?>
                                <span class="badge bg-success">Completed</span>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark">Pending</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm" role="group">
                                <?php if($patient->physiotherapyAssessment): ?>
                                    <a href="<?php echo e(route('physiotherapy.assessments.edit', $patient)); ?>" class="btn btn-outline-primary" title="Edit Assessment">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                <?php else: ?>
                                    <a href="<?php echo e(route('physiotherapy.assessments.create', $patient)); ?>" class="btn btn-primary" title="New Assessment">
                                        <i class="fas fa-plus"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">
                            <i class="fas fa-inbox"></i> No patients found.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if($patients->hasPages()): ?>
    <nav aria-label="Physiotherapy assessment pagination" class="mt-4">
        <?php echo e($patients->links('pagination::bootstrap-5')); ?>

    </nav>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\physio-fit2\resources\views\physiotherapy\assessments\index.blade.php ENDPATH**/ ?>