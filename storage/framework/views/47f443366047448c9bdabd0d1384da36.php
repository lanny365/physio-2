<?php $__env->startSection('title', 'User Details'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .user-profile-shell {
        background: #fff;
        border: 1px solid #dde6f0;
        border-radius: 1rem;
        overflow: hidden;
        box-shadow: 0 0.75rem 1.75rem rgba(15, 23, 42, 0.05);
    }

    .user-profile-head {
        padding: 1rem 1.1rem;
        border-bottom: 1px solid #e8eef5;
        background: linear-gradient(180deg, #fcfdff 0%, #f8fbff 100%);
    }

    .user-profile-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.3rem 0.65rem;
        border-radius: 999px;
        background: #eaf2fb;
        border: 1px solid #d2e0f1;
        color: #24507a;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }

    .user-profile-title {
        font-size: 1.15rem;
        font-weight: 700;
        line-height: 1.15;
        color: #17324d;
    }

    .user-profile-copy {
        max-width: 32rem;
        color: #66788c;
        font-size: 0.86rem;
    }

    .user-profile-body {
        padding: 1rem 1.1rem 1.1rem;
    }

    .user-summary-card {
        border: 1px solid #e4edf6;
        border-radius: 0.95rem;
        padding: 0.95rem 1rem;
        background: #fbfdff;
        margin-bottom: 1rem;
    }

    .user-status-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.35rem 0.75rem;
        border-radius: 999px;
        font-size: 0.78rem;
        font-weight: 700;
        border: 1px solid transparent;
    }

    .user-status-pill.is-active {
        background: #edfdf3;
        color: #137a45;
        border-color: #ccebd8;
    }

    .user-status-pill.is-inactive {
        background: #fff4f4;
        color: #b42318;
        border-color: #f2d2d2;
    }

    .user-card-label {
        font-size: 0.74rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #6b7e91;
        margin-bottom: 0.4rem;
    }

    .user-card-title {
        font-size: 1rem;
        font-weight: 700;
        color: #17324d;
    }

    .user-card-copy {
        color: #66788c;
        font-size: 0.84rem;
        margin-top: 0.25rem;
        line-height: 1.45;
    }

    .user-summary-layout {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .user-action-stack {
        display: flex;
        flex-direction: column;
        gap: 0.7rem;
        min-width: 18rem;
    }

    .user-detail-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.9rem;
    }

    .user-detail-item {
        border: 1px solid #e8eef5;
        border-radius: 0.9rem;
        padding: 0.85rem 0.95rem;
        background: #fff;
    }

    .user-detail-label {
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #6b7e91;
        margin-bottom: 0.3rem;
    }

    .user-detail-value {
        color: #18324b;
        font-weight: 600;
    }

    @media (max-width: 576px) {
        .user-profile-head,
        .user-profile-body {
            padding: 0.9rem;
        }

        .user-detail-grid {
            grid-template-columns: 1fr;
        }

        .user-summary-layout {
            align-items: stretch;
        }

        .user-action-stack {
            min-width: 0;
            width: 100%;
        }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1><i class="fas fa-user"></i> User Details</h1>
        <p class="text-muted mb-0"><?php echo e($user->name); ?></p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?php echo e(route('users.index')); ?>" class="btn btn-secondary">Back</a>
    </div>
</div>
<div class="user-profile-shell">
    <div class="user-profile-head">
        <span class="user-profile-badge"><i class="fas fa-user-shield"></i> Account Access</span>
        <div class="user-profile-title mt-2"><?php echo e($user->name); ?></div>
        <p class="user-profile-copy mb-0 mt-1">Review the user profile, open Password Manager, and start internal or branch communication from one card.</p>
    </div>
    <div class="user-profile-body">
        <div class="user-summary-card">
            <div class="user-summary-layout">
                <div>
                    <div class="user-card-label">Current Status</div>
                    <div class="user-card-title">Login Access</div>
                    <div class="user-card-copy">
                    <?php echo e($user->is_active ? 'This account is enabled and the user can sign in normally.' : 'This account is disabled and the user cannot sign in until it is activated again.'); ?>

                    </div>
                    <div class="mt-3">
                        <span class="user-status-pill <?php echo e($user->is_active ? 'is-active' : 'is-inactive'); ?>">
                            <i class="fas <?php echo e($user->is_active ? 'fa-circle-check' : 'fa-circle-minus'); ?>"></i>
                            <?php echo e($user->is_active ? 'Active Account' : 'Inactive Account'); ?>

                        </span>
                    </div>
                </div>

                <div class="user-action-stack">
                    <?php if(auth()->user()->id !== $user->id): ?>
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('deactivate', $user)): ?>
                            <?php if($user->is_active): ?>
                                <form action="<?php echo e(route('users.deactivate', $user)); ?>" method="POST">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="btn btn-outline-danger w-100" onclick="return confirm('Deactivate this user account?')">
                                        <i class="fas fa-user-slash"></i> Deactivate Account
                                    </button>
                                </form>
                            <?php endif; ?>
                        <?php endif; ?>

                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('activate', $user)): ?>
                            <?php if(!$user->is_active): ?>
                                <form action="<?php echo e(route('users.activate', $user)); ?>" method="POST">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="btn btn-success w-100">
                                        <i class="fas fa-user-check"></i> Activate Account
                                    </button>
                                </form>
                            <?php endif; ?>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="text-muted small">You cannot change the status of your own account here.</div>
                        <a href="<?php echo e(route('password.manager')); ?>" class="btn btn-primary w-100">
                            <i class="fas fa-key"></i> Open Password Manager
                        </a>
                        <a href="<?php echo e(route('messenger.index')); ?>" class="btn btn-outline-info w-100">
                            <i class="fas fa-comments"></i> Open Messenger
                        </a>
                    <?php endif; ?>

                    <?php if(auth()->id() !== $user->id): ?>
                        <a href="<?php echo e(route('messenger.index', ['type' => 'direct', 'user' => $user->id])); ?>" class="btn btn-outline-primary w-100">
                            <i class="fas fa-paper-plane"></i> Message <?php echo e(\Illuminate\Support\Str::before($user->name, ' ')); ?>

                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <form action="<?php echo e(route('users.update', $user)); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            <div class="user-detail-grid">
                <div class="user-detail-item">
                    <label class="user-detail-label" for="name">Full Name</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="form-control"
                        value="<?php echo e(old('name', $user->name)); ?>"
                        <?php if(!auth()->user()->can('update', $user)): echo 'disabled'; endif; ?>
                        required
                    >
                </div>
                <div class="user-detail-item">
                    <label class="user-detail-label" for="email">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control"
                        value="<?php echo e(old('email', $user->email)); ?>"
                        <?php if(!auth()->user()->can('update', $user)): echo 'disabled'; endif; ?>
                        required
                    >
                </div>
                <div class="user-detail-item">
                    <label class="user-detail-label" for="phone_number">Phone</label>
                    <input
                        type="text"
                        id="phone_number"
                        name="phone_number"
                        class="form-control"
                        value="<?php echo e(old('phone_number', $user->phone_number)); ?>"
                        <?php if(!auth()->user()->can('update', $user)): echo 'disabled'; endif; ?>
                    >
                </div>
                <div class="user-detail-item">
                    <label class="user-detail-label" for="role_id">Role</label>
                    <select
                        id="role_id"
                        name="role_id"
                        class="form-select"
                        <?php if(!auth()->user()->can('update', $user)): echo 'disabled'; endif; ?>
                        required
                    >
                        <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($role->id); ?>" <?php if(old('role_id', $user->role_id) == $role->id): echo 'selected'; endif; ?>>
                                <?php echo e(ucwords(str_replace('_', ' ', $role->name))); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="user-detail-item">
                    <label class="user-detail-label" for="branch_id">Branch</label>
                    <select
                        id="branch_id"
                        name="branch_id"
                        class="form-select"
                        <?php if(!auth()->user()->can('update', $user)): echo 'disabled'; endif; ?>
                    >
                        <option value="">No branch assigned</option>
                        <?php $__currentLoopData = $branches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($branch->id); ?>" <?php if(old('branch_id', $user->branch_id) == $branch->id): echo 'selected'; endif; ?>>
                                <?php echo e($branch->branch_name); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="user-detail-item">
                    <label class="user-detail-label" for="address">Address</label>
                    <input
                        type="text"
                        id="address"
                        name="address"
                        class="form-control"
                        value="<?php echo e(old('address', $user->address)); ?>"
                        <?php if(!auth()->user()->can('update', $user)): echo 'disabled'; endif; ?>
                    >
                </div>
                <div class="user-detail-item">
                    <label class="user-detail-label" for="password">New Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control"
                        <?php if(!auth()->user()->can('update', $user)): echo 'disabled'; endif; ?>
                    >
                </div>
                <div class="user-detail-item">
                    <label class="user-detail-label" for="password_confirmation">Confirm Password</label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        class="form-control"
                        <?php if(!auth()->user()->can('update', $user)): echo 'disabled'; endif; ?>
                    >
                </div>
            </div>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update', $user)): ?>
                <div class="d-flex justify-content-end gap-2 mt-3">
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            <?php endif; ?>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\physio-fit2\resources\views\users\show.blade.php ENDPATH**/ ?>