<?php $__env->startSection('title', 'Admissions Report'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1><i class="fas fa-bed"></i> Admissions Report</h1>
        <p class="text-muted">Admission activity, status summary, and ward usage</p>
    </div>
    <button onclick="window.print()" class="btn btn-outline-secondary">
        <i class="fas fa-print"></i> Print
    </button>
</div>

<div class="row mb-3">
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <h6 class="text-muted mb-1">Total Admissions</h6>
                <div class="h3"><?php echo e($totalAdmissions); ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <h6 class="text-muted mb-1">Active</h6>
                <div class="h3"><?php echo e($activeAdmissions); ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <h6 class="text-muted mb-1">Discharged</h6>
                <div class="h3"><?php echo e($dischargedAdmissions); ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <h6 class="text-muted mb-1">Charges On Page</h6>
                <div class="h3"><?php echo e(number_format($totalCharges, 2)); ?></div>
            </div>
        </div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Start Date</label>
                <input type="date" name="start_date" value="<?php echo e(request('start_date')); ?>" class="form-control">
            </div>
            <div class="col-md-3">
                <label class="form-label">End Date</label>
                <input type="date" name="end_date" value="<?php echo e(request('end_date')); ?>" class="form-control">
            </div>
            <div class="col-md-2">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">All</option>
                    <option value="active" <?php if(request('status') === 'active'): echo 'selected'; endif; ?>>Active</option>
                    <option value="discharged" <?php if(request('status') === 'discharged'): echo 'selected'; endif; ?>>Discharged</option>
                    <option value="cancelled" <?php if(request('status') === 'cancelled'): echo 'selected'; endif; ?>>Cancelled</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Ward</label>
                <select name="ward_id" class="form-select">
                    <option value="">All</option>
                    <?php $__currentLoopData = $wards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ward): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($ward->id); ?>" <?php if((string) request('ward_id') === (string) $ward->id): echo 'selected'; endif; ?>><?php echo e($ward->ward_name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end">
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
                    <th>Patient</th>
                    <th>Ward</th>
                    <th>Type</th>
                    <th>Status</th>
                    <th>Admission Date</th>
                    <th>Discharge Date</th>
                    <th>Charge</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $admissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $admission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($admission->patient->patient_name ?? 'N/A'); ?></td>
                        <td><?php echo e($admission->ward->ward_name ?? 'N/A'); ?></td>
                        <td><?php echo e(ucfirst($admission->admission_type)); ?></td>
                        <td><?php echo e(ucfirst($admission->status)); ?></td>
                        <td><?php echo e(optional($admission->admission_date)->format('Y-m-d')); ?></td>
                        <td><?php echo e(optional($admission->discharge_date)->format('Y-m-d') ?? '-'); ?></td>
                        <td><?php echo e(number_format($admission->charge, 2)); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" class="text-center py-4">No admissions found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    <?php echo e($admissions->withQueryString()->links()); ?>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\physio-fit2\resources\views/reports/admissions.blade.php ENDPATH**/ ?>