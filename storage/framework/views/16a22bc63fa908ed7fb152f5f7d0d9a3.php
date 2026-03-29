<?php $__env->startSection('title', 'Patient Demographics'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1><i class="fas fa-users"></i> Patient Demographics</h1>
        <p class="text-muted">Age and gender breakdown of registered patients</p>
    </div>
    <button onclick="window.print()" class="btn btn-outline-secondary">
        <i class="fas fa-print"></i> Print
    </button>
</div>

<div class="row mb-3">
    <div class="col-md-3">
        <div class="card"><div class="card-body"><h6 class="text-muted mb-1">Total Patients</h6><div class="h3"><?php echo e($totalPatients); ?></div></div></div>
    </div>
    <div class="col-md-3">
        <div class="card"><div class="card-body"><h6 class="text-muted mb-1">Male</h6><div class="h3"><?php echo e($malePatients); ?></div></div></div>
    </div>
    <div class="col-md-2">
        <div class="card"><div class="card-body"><h6 class="text-muted mb-1">Female</h6><div class="h3"><?php echo e($femalePatients); ?></div></div></div>
    </div>
    <div class="col-md-2">
        <div class="card"><div class="card-body"><h6 class="text-muted mb-1">Other</h6><div class="h3"><?php echo e($otherPatients); ?></div></div></div>
    </div>
    <div class="col-md-2">
        <div class="card"><div class="card-body"><h6 class="text-muted mb-1">Average Age</h6><div class="h3"><?php echo e(number_format((float) $averageAge, 1)); ?></div></div></div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Sex</label>
                <select name="sex" class="form-select">
                    <option value="">All</option>
                    <option value="M" <?php if(request('sex') === 'M'): echo 'selected'; endif; ?>>Male</option>
                    <option value="F" <?php if(request('sex') === 'F'): echo 'selected'; endif; ?>>Female</option>
                    <option value="Other" <?php if(request('sex') === 'Other'): echo 'selected'; endif; ?>>Other</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Age From</label>
                <input type="number" name="age_from" value="<?php echo e(request('age_from')); ?>" class="form-control" min="0">
            </div>
            <div class="col-md-3">
                <label class="form-label">Age To</label>
                <input type="number" name="age_to" value="<?php echo e(request('age_to')); ?>" class="form-control" min="0">
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Card Number</th>
                    <th>Patient Name</th>
                    <th>Age</th>
                    <th>Sex</th>
                    <th>Phone</th>
                    <th>Date Opened</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $patients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $patient): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($patient->card_number); ?></td>
                        <td><?php echo e($patient->patient_name); ?></td>
                        <td><?php echo e($patient->age); ?></td>
                        <td><?php echo e($patient->sex); ?></td>
                        <td><?php echo e($patient->phone_number ?? '-'); ?></td>
                        <td><?php echo e(optional($patient->date_opened)->format('Y-m-d')); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="text-center py-4">No patients found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    <?php echo e($patients->links('pagination::bootstrap-5')); ?>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\physio-fit2\resources\views\reports\patient-demographics.blade.php ENDPATH**/ ?>