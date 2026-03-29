<?php $__env->startSection('title', 'Edit Ward'); ?>

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-warning text-dark">Edit Ward</div>
            <div class="card-body">
                <form action="<?php echo e(route('wards.update', $ward)); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label">Branch</label><select name="branch_id" class="form-select"><?php $__currentLoopData = $branches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($branch->id); ?>" <?php if(old('branch_id', $ward->branch_id) == $branch->id): echo 'selected'; endif; ?>><?php echo e($branch->branch_name); ?> (<?php echo e($branch->branch_code); ?>)</option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
                        <div class="col-md-6"><label class="form-label">Ward Name</label><input type="text" name="ward_name" class="form-control" value="<?php echo e(old('ward_name', $ward->ward_name)); ?>" required></div>
                        <div class="col-md-6"><label class="form-label">Ward Type</label><select name="ward_type" class="form-select" required><option value="shared" <?php if(old('ward_type', $ward->ward_type) === 'shared'): echo 'selected'; endif; ?>>Shared Ward</option><option value="private" <?php if(old('ward_type', $ward->ward_type) === 'private'): echo 'selected'; endif; ?>>Private Ward</option></select></div>
                        <div class="col-md-6"><label class="form-label">Capacity</label><input type="number" name="capacity" class="form-control" min="1" max="2" value="<?php echo e(old('capacity', $ward->capacity)); ?>" required></div>
                        <div class="col-md-6"><label class="form-label">In-Patient Price</label><input type="number" step="0.01" min="0" name="inward_charge" class="form-control" value="<?php echo e(old('inward_charge', $ward->inward_charge)); ?>" required></div>
                        <div class="col-md-6"><label class="form-label">Out-Patient Price</label><input type="number" step="0.01" min="0" name="outward_charge" class="form-control" value="<?php echo e(old('outward_charge', $ward->outward_charge)); ?>" required></div>
                        <div class="col-md-6"><label class="form-label">Discount Rate (%)</label><input type="number" step="0.01" min="0" max="100" name="discount_rate" class="form-control" value="<?php echo e(old('discount_rate', $ward->discount_rate)); ?>"></div>
                        <div class="col-md-6 d-flex align-items-end"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_active" value="1" id="edit_ward_active" <?php if(old('is_active', $ward->is_active)): echo 'checked'; endif; ?>><label class="form-check-label" for="edit_ward_active">Active ward</label></div></div>
                        <div class="col-12"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="3"><?php echo e(old('description', $ward->description)); ?></textarea></div>
                    </div>
                    <div class="d-flex gap-2 mt-4"><button class="btn btn-primary" type="submit">Update Ward</button><a href="<?php echo e(route('wards.show', $ward)); ?>" class="btn btn-secondary">Cancel</a></div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\physio-fit2\resources\views\wards\edit.blade.php ENDPATH**/ ?>