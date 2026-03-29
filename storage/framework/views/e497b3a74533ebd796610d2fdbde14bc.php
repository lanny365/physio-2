<?php $__env->startSection('title', 'Admission Details'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="card-header bg-primary text-white">Admission Details</div>
    <div class="card-body row g-3">
        <div class="col-md-6"><strong>Patient:</strong> <?php echo e($admission->patient->patient_name); ?></div>
        <div class="col-md-6"><strong>Ward:</strong> <?php echo e($admission->ward->ward_name); ?></div>
        <div class="col-md-6"><strong>Admission Type:</strong> <?php echo e(strtoupper(str_replace('_', '-', $admission->admission_type))); ?></div>
        <div class="col-md-6"><strong>Status:</strong> <?php echo e(ucfirst($admission->status)); ?></div>
        <div class="col-md-6"><strong>Admission Date:</strong> <?php echo e($admission->admission_date->format('M d, Y H:i')); ?></div>
        <div class="col-md-6"><strong>Discharge Date:</strong> <?php echo e($admission->discharge_date ? $admission->discharge_date->format('M d, Y H:i') : '-'); ?></div>
        <div class="col-12"><strong>Notes:</strong> <?php echo e($admission->admission_notes ?: '-'); ?></div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\physio-fit2\resources\views\admissions\show.blade.php ENDPATH**/ ?>