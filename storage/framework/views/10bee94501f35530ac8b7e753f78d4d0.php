<?php $__env->startSection('title', 'Password Manager'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $daysRemaining = auth()->user()->passwordDaysRemaining();
?>

<div class="row justify-content-center py-3">
    <div class="col-12 col-lg-7 col-xl-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-primary text-white py-3">
                <h4 class="mb-1"><i class="fas fa-key"></i> Password Manager</h4>
                <p class="mb-0 small opacity-75">Every user except the super admin must change their password every 60 days.</p>
            </div>
            <div class="card-body p-4">
                <div class="alert <?php echo e(auth()->user()->hasPasswordExpired() ? 'alert-danger' : 'alert-warning'); ?> mb-4" role="alert">
                    <?php if(auth()->user()->hasPasswordExpired()): ?>
                        <strong>Password expired.</strong> Change your password now to continue using the software.
                    <?php else: ?>
                        <strong>Password countdown:</strong> You have <?php echo e($daysRemaining); ?> day<?php echo e($daysRemaining === 1 ? '' : 's'); ?> left before password expiry.
                    <?php endif; ?>
                </div>

                <form method="POST" action="<?php echo e(route('password.update')); ?>" class="row g-3">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>

                    <div class="col-12">
                        <label for="current_password" class="form-label">Current Password</label>
                        <input type="password" id="current_password" name="current_password" class="form-control <?php $__errorArgs = ['current_password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                        <?php $__errorArgs = ['current_password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="invalid-feedback"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="col-12">
                        <label for="password" class="form-label">New Password</label>
                        <input type="password" id="password" name="password" class="form-control <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                        <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="invalid-feedback"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="col-12">
                        <label for="password_confirmation" class="form-label">Confirm New Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
                    </div>

                    <div class="col-12 d-flex flex-wrap gap-2 pt-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save New Password
                        </button>
                        <?php if(!auth()->user()->hasPasswordExpired()): ?>
                            <a href="<?php echo e(route('dashboard')); ?>" class="btn btn-outline-secondary">Back to Dashboard</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\physio-fit2\resources\views\auth\change-password.blade.php ENDPATH**/ ?>