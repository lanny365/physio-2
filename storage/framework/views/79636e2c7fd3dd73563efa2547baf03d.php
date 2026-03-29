<?php $__env->startSection('title', 'Patient Details'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1><i class="fas fa-user-injured"></i> <?php echo e($patient->patient_name); ?></h1>
        <p class="text-muted mb-0"><?php echo e($patient->card_number ?: 'No card number'); ?></p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?php echo e(route('care.patients.edit', $patient)); ?>" class="btn btn-warning">Edit</a>
        <a href="<?php echo e(route('care.patients.index')); ?>" class="btn btn-secondary">Back</a>
    </div>
</div>
<div class="card mb-4">
    <div class="card-body row g-3">
        <div class="col-md-6"><strong>Branch:</strong> <?php echo e($patient->branch->branch_name ?? 'Not assigned'); ?></div>
        <div class="col-md-6"><strong>Patient Type:</strong> <?php echo e(strtoupper(str_replace('_', '-', $patient->patient_type))); ?></div>
        <div class="col-md-6"><strong>Age / Sex:</strong> <?php echo e($patient->age); ?> / <?php echo e($patient->sex); ?></div>
        <div class="col-md-6"><strong>Phone:</strong> <?php echo e($patient->phone_number); ?></div>
        <div class="col-md-6"><strong>Email:</strong> <?php echo e($patient->email ?: '-'); ?></div>
        <div class="col-md-6"><strong>Birthday:</strong> <?php echo e(optional($patient->birthday)->format('M d, Y')); ?></div>
        <div class="col-12"><strong>Address:</strong> <?php echo e($patient->address); ?></div>
        <div class="col-12"><strong>Diagnosis:</strong> <?php echo e($patient->diagnosis); ?></div>
        <div class="col-md-6"><strong>Referrer:</strong> <?php echo e($patient->referrer_name ?: '-'); ?></div>
        <div class="col-md-6"><strong>Referrer Phone:</strong> <?php echo e($patient->referrer_phone ?: '-'); ?></div>
        <div class="col-md-6"><strong>Next of Kin:</strong> <?php echo e($patient->next_of_kin_name); ?></div>
        <div class="col-md-6"><strong>NOK Phone:</strong> <?php echo e($patient->next_of_kin_phone); ?></div>
        <div class="col-12"><strong>NOK Address:</strong> <?php echo e($patient->next_of_kin_address); ?></div>
        <div class="col-md-6"><strong>SMS Alert:</strong> <?php echo e($patient->receive_sms ? 'Yes' : 'No'); ?></div>
        <div class="col-md-6"><strong>Email Alert:</strong> <?php echo e($patient->receive_email ? 'Yes' : 'No'); ?></div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\physio-fit2\resources\views\care\patients\show.blade.php ENDPATH**/ ?>