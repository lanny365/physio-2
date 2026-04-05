<?php $__env->startSection('title', 'User Management - Physio Fit'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .user-directory-card {
        background: linear-gradient(180deg, #fcfdff 0%, #f8fbff 100%);
        border: 1px solid #dde6f0;
        border-radius: 0.9rem;
        box-shadow: 0 0.65rem 1.4rem rgba(15, 23, 42, 0.05);
        overflow: hidden;
    }

    .user-directory-stack {
        display: grid;
        gap: 1rem;
    }

    .user-directory-head,
    .user-directory-body {
        padding: 0.85rem 0.95rem;
    }

    .user-directory-head {
        border-bottom: 1px solid #e8eef5;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .user-directory-title {
        font-size: 1.15rem;
        font-weight: 700;
        color: #17324d;
    }

    .user-directory-copy {
        color: #66788c;
        margin: 0;
        font-size: 0.82rem;
    }

    .user-section {
        padding-bottom: 0.85rem;
        margin-bottom: 0.85rem;
        border-bottom: 1px solid #e8eef5;
    }

    .user-section:last-child {
        padding-bottom: 0;
        margin-bottom: 0;
        border-bottom: 0;
    }

    .user-section-title {
        font-size: 0.88rem;
        font-weight: 700;
        color: #17324d;
    }

    .user-section-copy {
        color: #66788c;
        font-size: 0.78rem;
        margin-top: 0.2rem;
    }

    .user-status-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.35rem 0.75rem;
        border-radius: 999px;
        font-size: 0.78rem;
        font-weight: 700;
        border: 1px solid transparent;
        white-space: nowrap;
    }

    .user-status-chip.is-active {
        background: #edfdf3;
        color: #137a45;
        border-color: #ccebd8;
    }

    .user-status-chip.is-inactive {
        background: #fff4f4;
        color: #b42318;
        border-color: #f2d2d2;
    }

    .user-role-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.3rem 0.68rem;
        border-radius: 999px;
        background: #ebf5ff;
        color: #1e5b93;
        font-size: 0.74rem;
        font-weight: 700;
    }

    .user-field-label {
        color: #6b7e91;
        font-size: 0.68rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        margin-bottom: 0.35rem;
        display: block;
    }

    .user-editor-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 1rem;
        flex-wrap: wrap;
        margin-bottom: 0.8rem;
    }

    .user-editor-name {
        font-size: 1rem;
        font-weight: 700;
        color: #17324d;
    }

    .user-editor-copy,
    .user-access-note {
        color: #66788c;
        font-size: 0.78rem;
        line-height: 1.45;
        margin-top: 0.25rem;
    }

    .user-access-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 1rem;
        flex-wrap: wrap;
        margin-bottom: 0.8rem;
    }

    .user-editor-actions {
        display: flex;
        gap: 0.45rem;
        flex-wrap: wrap;
    }

    .user-editor-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.7rem;
    }

    .user-editor-field {
        padding: 0.68rem 0.75rem;
        border: 1px solid #e8eef5;
        border-radius: 0.75rem;
        background: #fff;
    }

    .user-editor-footer {
        display: flex;
        justify-content: flex-end;
        gap: 0.6rem;
        margin-top: 0.8rem;
    }

    .user-access-panel {
        margin-top: 0.8rem;
        padding: 0.85rem;
        border: 1px solid #e8eef5;
        border-radius: 0.85rem;
        background: linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
    }

    .user-control-panel {
        margin-top: 0;
        margin-bottom: 0;
    }

    .user-control-name {
        font-size: 0.98rem;
        font-weight: 700;
        color: #17324d;
    }

    .permission-view-shell {
        display: grid;
        gap: 0.85rem;
    }

    .permission-view-summary {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 0.85rem;
        flex-wrap: wrap;
        padding: 0.9rem;
        border: 1px solid #e7edf5;
        border-radius: 0.8rem;
        background: linear-gradient(180deg, #ffffff 0%, #f7fbff 100%);
    }

    .permission-view-name {
        font-size: 0.98rem;
        font-weight: 700;
        color: #17324d;
    }

    .permission-view-copy {
        margin: 0.2rem 0 0;
        color: #66788c;
        font-size: 0.78rem;
    }

    .permission-view-meta {
        display: flex;
        gap: 0.45rem;
        flex-wrap: wrap;
        justify-content: flex-end;
    }

    .permission-view-section {
        padding: 0.85rem;
        border: 1px solid #e7edf5;
        border-radius: 0.8rem;
        background: #fff;
    }

    .permission-view-section-title {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 0.6rem;
        font-size: 0.82rem;
        font-weight: 700;
        color: #146c43;
    }

    .permission-view-section-copy {
        margin: -0.15rem 0 0.7rem;
        font-size: 0.76rem;
        color: #6c7d8f;
        line-height: 1.45;
    }

    .permission-checkbox-item {
        display: flex;
        align-items: flex-start;
        gap: 0.55rem;
        padding: 0.45rem 0;
        font-size: 0.82rem;
        color: #3d5368;
    }

    .permission-checkbox-item input[type="checkbox"] {
        width: 1rem;
        height: 1rem;
        margin-top: 0.1rem;
        accent-color: #16a34a;
        cursor: default;
    }

    .permission-checkbox-item.is-restricted input[type="checkbox"] {
        accent-color: #dc2626;
    }

    .permission-checkbox-item span {
        line-height: 1.4;
    }

    .user-access-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 0.75rem;
        flex-wrap: wrap;
        margin-bottom: 0.75rem;
    }

    .user-access-title {
        font-size: 0.92rem;
        font-weight: 700;
        color: #17324d;
    }

    .user-access-copy {
        margin: 0.15rem 0 0;
        color: #66788c;
        font-size: 0.78rem;
    }

    .user-access-role {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.38rem 0.72rem;
        border-radius: 999px;
        background: #eef5ff;
        color: #1f4f82;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
    }

    .user-access-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.7rem;
    }

    .user-access-column {
        padding: 0.78rem 0.82rem;
        border-radius: 0.78rem;
        border: 1px solid #e7edf5;
        background: #fff;
    }

    .user-access-column.is-allowed {
        background: #f6fff9;
        border-color: #d7eedf;
    }

    .user-access-column.is-restricted {
        background: #fff8f8;
        border-color: #f1dddd;
    }

    .user-access-column-title {
        display: flex;
        align-items: center;
        gap: 0.45rem;
        margin-bottom: 0.55rem;
        font-size: 0.78rem;
        font-weight: 700;
    }

    .user-access-column.is-allowed .user-access-column-title {
        color: #146c43;
    }

    .user-access-column.is-restricted .user-access-column-title {
        color: #b42318;
    }

    .user-access-list {
        display: grid;
        gap: 0.4rem;
    }

    .user-access-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.82rem;
        color: #3d5368;
    }

    .user-access-item i {
        width: 0.9rem;
        text-align: center;
        font-size: 0.78rem;
    }

    .user-access-column.is-allowed .user-access-item i {
        color: #16a34a;
    }

    .user-access-column.is-restricted .user-access-item i {
        color: #dc2626;
    }

    .user-access-empty {
        font-size: 0.8rem;
        color: #7a8a99;
        font-style: italic;
    }

    .user-directory-card .form-control,
    .user-directory-card .form-select {
        min-height: 2.5rem;
        font-size: 0.92rem;
        border-radius: 0.7rem;
    }

    .user-directory-card .btn {
        border-radius: 0.7rem;
    }

    .user-directory-card .btn-sm {
        padding: 0.42rem 0.72rem;
        font-size: 0.78rem;
    }

    .user-directory-create {
        padding-inline: 0.85rem;
    }

    .user-filter-actions {
        margin-top: 0.15rem;
    }

    @media (max-width: 576px) {
        .user-directory-head,
        .user-directory-body {
            padding: 0.8rem;
        }
    }

    @media (max-width: 991px) {
        .user-editor-grid {
            grid-template-columns: 1fr;
        }

        .user-access-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<?php
    $accessProfiles = \App\Models\User::permissionMatrix();
    $allAccessAreas = \App\Models\User::allPermissionLabels();

    $directoryUserPayload = $directoryUsers->mapWithKeys(function ($user) {
        return [
            (string) $user->id => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone_number' => $user->phone_number ?? '',
                'role_id' => $user->role_id,
                'role_name' => $user->role->name ?? '',
                'role_label' => ucwords(str_replace('_', ' ', $user->role->name ?? '')),
                'branch_id' => $user->branch_id,
                'address' => $user->address ?? '',
                'is_active' => (bool) $user->is_active,
                'permission_grants' => $user->permissionGrants(),
                'permission_restrictions' => $user->permissionRestrictions(),
                'effective_allowed_permissions' => $user->effectiveAllowedPermissions(),
                'effective_restricted_permissions' => $user->effectiveRestrictedPermissions(),
                'can_update' => auth()->user()->can('update', $user),
                'can_activate' => auth()->user()->can('activate', $user) && auth()->id() !== $user->id,
                'can_deactivate' => auth()->user()->can('deactivate', $user) && auth()->id() !== $user->id,
                'can_delete' => auth()->user()->isSuperAdmin() && auth()->user()->can('delete', $user) && auth()->id() !== $user->id,
                'update_url' => route('users.update', $user),
                'permission_update_url' => route('users.permissions.update', $user),
                'activate_url' => route('users.activate', $user),
                'deactivate_url' => route('users.deactivate', $user),
                'delete_url' => route('users.destroy', $user),
            ],
        ];
    });
?>

<div class="row justify-content-center">
    <div class="col-12 col-lg-9 col-xl-8">
        <?php if($selectedUser): ?>
            <?php
                $canUpdateSelected = auth()->user()->can('update', $selectedUser);
                $canActivateSelected = auth()->user()->can('activate', $selectedUser) && auth()->user()->id !== $selectedUser->id;
                $canDeactivateSelected = auth()->user()->can('deactivate', $selectedUser) && auth()->user()->id !== $selectedUser->id;
                $canDeleteSelected = auth()->user()->isSuperAdmin() && auth()->user()->can('delete', $selectedUser) && auth()->user()->id !== $selectedUser->id;
                $selectedAllowed = $selectedUser->effectiveAllowedPermissions();
                $selectedRestricted = $selectedUser->effectiveRestrictedPermissions();
            ?>
        <?php endif; ?>

        <div class="user-directory-stack">
        <div class="user-directory-card">
            <div class="user-directory-head">
                <div>
                    <div class="user-directory-title"><i class="fas fa-user-shield me-2"></i>User Access Control</div>
                    <p class="user-directory-copy">Choose a user, then activate, deactivate, or remove the account.</p>
                </div>
                <a href="<?php echo e(route('users.create')); ?>" class="btn btn-primary user-directory-create">
                    <i class="fas fa-user-plus"></i> Add User
                </a>
            </div>

            <div class="user-directory-body">
                <div class="user-section">
                    <div class="user-section-title">Select User</div>
                    <div class="user-section-copy">Choose role and branch, then pick the full name.</div>

                    <form method="GET" action="<?php echo e(route('users.index')); ?>" class="row g-2 mt-1">
                        <div class="col-md-4">
                            <label class="user-field-label" for="role_filter">Role</label>
                            <select id="role_filter" class="form-select" name="role">
                                <option value="">All Roles</option>
                                <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($role->id); ?>" <?php echo e(request('role') == $role->id ? 'selected' : ''); ?>>
                                        <?php echo e(ucwords(str_replace('_', ' ', $role->name))); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="user-field-label" for="branch_filter">Branch</label>
                            <select id="branch_filter" class="form-select" name="branch_id">
                                <option value="">All Branches</option>
                                <?php $__currentLoopData = $branches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($branch->id); ?>" <?php echo e(request('branch_id') == $branch->id ? 'selected' : ''); ?>>
                                        <?php echo e($branch->branch_name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="user-field-label" for="user_id">Full Name</label>
                            <select id="user_id" class="form-select" name="user_id">
                                <?php $__empty_1 = true; $__currentLoopData = $directoryUsers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <option value="<?php echo e($user->id); ?>" <?php if($selectedUser && (int) $selectedUser->id === (int) $user->id): echo 'selected'; endif; ?>>
                                        <?php echo e($user->name); ?> - <?php echo e($user->email); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <option value="">No users found</option>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="col-12 d-flex justify-content-end user-filter-actions">
                            <button type="submit" class="btn btn-outline-primary btn-sm">Apply</button>
                        </div>
                    </form>
                </div>

                <?php if($selectedUser): ?>
                    <div class="user-access-panel user-control-panel">
                        <div class="user-access-head">
                            <div>
                                <div class="user-access-title">Account Control</div>
                                <p class="user-access-copy">Control sign-in access for the selected user from this card.</p>
                            </div>
                            <div class="user-control-name" id="selectedControlUserName"><?php echo e($selectedUser->name); ?></div>
                        </div>
                        <div class="user-access-row mb-0">
                            <div>
                                <div class="user-field-label">Account Status</div>
                                <span class="user-status-chip <?php echo e($selectedUser->is_active ? 'is-active' : 'is-inactive'); ?>" id="selectedUserStatusChip">
                                    <i id="selectedUserStatusIcon" class="fas <?php echo e($selectedUser->is_active ? 'fa-circle-check' : 'fa-circle-minus'); ?>"></i>
                                    <span id="selectedUserStatusText"><?php echo e($selectedUser->is_active ? 'Active Account' : 'Inactive Account'); ?></span>
                                </span>
                                <div class="user-access-note" id="selectedUserStatusNote">
                                    <?php echo e($selectedUser->is_active ? 'This account can sign in normally.' : 'This account is currently blocked from sign in.'); ?>

                                </div>
                            </div>

                            <div class="user-editor-actions">
                                <div id="deactivateUserWrap" class="<?php echo e($selectedUser->is_active && $canDeactivateSelected ? '' : 'd-none'); ?>">
                                    <form action="<?php echo e(route('users.deactivate', $selectedUser)); ?>" method="POST" id="deactivateUserForm">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Deactivate this user account?')">
                                            <i class="fas fa-user-slash"></i> Deactivate
                                        </button>
                                    </form>
                                </div>

                                <div id="activateUserWrap" class="<?php echo e(!$selectedUser->is_active && $canActivateSelected ? '' : 'd-none'); ?>">
                                    <form action="<?php echo e(route('users.activate', $selectedUser)); ?>" method="POST" id="activateUserForm">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="btn btn-success btn-sm">
                                            <i class="fas fa-user-check"></i> Activate
                                        </button>
                                    </form>
                                </div>

                                <div id="deleteUserWrap" class="<?php echo e($canDeleteSelected ? '' : 'd-none'); ?>">
                                    <form action="<?php echo e(route('users.destroy', $selectedUser)); ?>" method="POST" id="deleteUserForm">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Delete this user permanently?')">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                <?php else: ?>
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-user-slash fa-lg mb-2"></i>
                        <div class="fw-semibold text-dark">No user selected</div>
                        <div class="small">Choose role, branch, and full name.</div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="user-directory-card">
            <div class="user-directory-head">
                <div>
                    <div class="user-directory-title"><i class="fas fa-shield-alt me-2"></i>User Permission</div>
                    <p class="user-directory-copy">Update role, branch, and profile details for the selected user.</p>
                </div>
            </div>

            <div class="user-directory-body">
                <?php if($selectedUser): ?>
                    <div class="user-section">
                        <div class="user-editor-head">
                            <div>
                                <div class="user-editor-name" id="selectedUserName"><?php echo e($selectedUser->name); ?></div>
                                <div class="user-editor-copy">Edit profile details and assign the right permission level.</div>
                            </div>
                            <span class="user-role-badge" id="selectedUserRoleBadge"><?php echo e(ucwords(str_replace('_', ' ', $selectedUser->role->name))); ?></span>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <?php if(auth()->id() === $selectedUser->id): ?>
                            <a href="<?php echo e(route('password.manager')); ?>" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-key"></i> Password Manager
                            </a>
                            <a href="<?php echo e(route('messenger.index')); ?>" class="btn btn-outline-info btn-sm">
                                <i class="fas fa-comments"></i> Open Messenger
                            </a>
                        <?php else: ?>
                            <a href="<?php echo e(route('messenger.index', ['type' => 'direct', 'user' => $selectedUser->id])); ?>" class="btn btn-outline-info btn-sm">
                                <i class="fas fa-paper-plane"></i> Message User
                            </a>
                        <?php endif; ?>
                    </div>

                    <form action="<?php echo e(route('users.update', $selectedUser)); ?>" method="POST" id="userDirectoryUpdateForm">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>
                        <input type="hidden" name="return_to_directory" value="1">
                        <input type="hidden" name="directory_role" value="<?php echo e(request('role')); ?>">
                        <input type="hidden" name="directory_branch_id" value="<?php echo e(request('branch_id')); ?>">
                        <div class="user-editor-grid">
                            <div class="user-editor-field">
                                <label class="user-field-label" for="name">Full Name</label>
                                <input type="text" id="name" name="name" class="form-control user-editable-field" value="<?php echo e(old('name', $selectedUser->name)); ?>" <?php if(!$canUpdateSelected): echo 'disabled'; endif; ?> required>
                            </div>

                            <div class="user-editor-field">
                                <label class="user-field-label" for="email">Email</label>
                                <input type="email" id="email" name="email" class="form-control user-editable-field" value="<?php echo e(old('email', $selectedUser->email)); ?>" <?php if(!$canUpdateSelected): echo 'disabled'; endif; ?> required>
                            </div>

                            <div class="user-editor-field">
                                <label class="user-field-label" for="phone_number">Phone</label>
                                <input type="text" id="phone_number" name="phone_number" class="form-control user-editable-field" value="<?php echo e(old('phone_number', $selectedUser->phone_number)); ?>" <?php if(!$canUpdateSelected): echo 'disabled'; endif; ?>>
                            </div>

                            <div class="user-editor-field">
                                <label class="user-field-label" for="role_id">Role</label>
                                <select id="role_id" name="role_id" class="form-select user-editable-field" <?php if(!$canUpdateSelected): echo 'disabled'; endif; ?> required>
                                    <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($role->id); ?>" <?php if(old('role_id', $selectedUser->role_id) == $role->id): echo 'selected'; endif; ?>>
                                            <?php echo e(ucwords(str_replace('_', ' ', $role->name))); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>

                            <div class="user-editor-field">
                                <label class="user-field-label" for="branch_id">Branch</label>
                                <select id="branch_id" name="branch_id" class="form-select user-editable-field" <?php if(!$canUpdateSelected): echo 'disabled'; endif; ?>>
                                    <option value="">No branch assigned</option>
                                    <?php $__currentLoopData = $branches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($branch->id); ?>" <?php if(old('branch_id', $selectedUser->branch_id) == $branch->id): echo 'selected'; endif; ?>>
                                            <?php echo e($branch->branch_name); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>

                            <div class="user-editor-field">
                                <label class="user-field-label" for="address">Address</label>
                                <input type="text" id="address" name="address" class="form-control user-editable-field" value="<?php echo e(old('address', $selectedUser->address)); ?>" <?php if(!$canUpdateSelected): echo 'disabled'; endif; ?>>
                            </div>

                            <div class="user-editor-field">
                                <label class="user-field-label" for="password">Password</label>
                                <input type="password" id="password" name="password" class="form-control user-editable-field" placeholder="########" <?php if(!$canUpdateSelected): echo 'disabled'; endif; ?>>
                            </div>

                            <div class="user-editor-field">
                                <label class="user-field-label" for="password_confirmation">Confirm Password</label>
                                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control user-editable-field" placeholder="########" <?php if(!$canUpdateSelected): echo 'disabled'; endif; ?>>
                            </div>
                        </div>

                        <div class="user-editor-footer <?php echo e($canUpdateSelected ? '' : 'd-none'); ?>" id="saveChangesWrap">
                            <button type="submit" class="btn btn-primary btn-sm">Save Changes</button>
                        </div>
                    </form>

                <?php else: ?>
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-shield-alt fa-lg mb-2"></i>
                        <div class="fw-semibold text-dark">No user permission selected</div>
                        <div class="small">Choose a user from the control card first.</div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="user-directory-card">
            <div class="user-directory-head">
                <div>
                    <div class="user-directory-title"><i class="fas fa-pen-to-square me-2"></i>Edit Permission</div>
                    <p class="user-directory-copy">Choose a user and see where permission is allowed or restricted for the selected role.</p>
                </div>
            </div>

            <div class="user-directory-body">
                <?php if($selectedUser): ?>
                    <form action="<?php echo e(route('users.permissions.update', $selectedUser)); ?>" method="POST" id="userPermissionOverrideForm">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>
                        <input type="hidden" name="directory_role" value="<?php echo e(request('role')); ?>">
                        <input type="hidden" name="directory_branch_id" value="<?php echo e(request('branch_id')); ?>">
                        <div class="permission-view-shell">
                        <div>
                            <label class="user-field-label" for="permission_preview_user_id">User Full Name</label>
                            <select id="permission_preview_user_id" class="form-select">
                                <?php $__currentLoopData = $directoryUsers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($user->id); ?>" <?php if($selectedUser && (int) $selectedUser->id === (int) $user->id): echo 'selected'; endif; ?>>
                                        <?php echo e($user->name); ?> - <?php echo e($user->email); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <div class="permission-view-summary">
                            <div>
                                <div class="permission-view-name" id="permissionPreviewUserName"><?php echo e($selectedUser->name); ?></div>
                                <p class="permission-view-copy" id="permissionPreviewUserCopy">
                                    <?php echo e($selectedUser->is_active ? 'Use the sections below to see which permissions are allowed and which ones are restricted.' : 'This user is inactive, but the allowed and restricted permission areas are shown below.'); ?>

                                </p>
                            </div>
                            <div class="permission-view-meta">
                                <span class="user-access-role" id="selectedAccessRole">
                                    <i class="fas fa-shield-alt"></i>
                                    <?php echo e($accessProfiles[$selectedUser->role->name]['label'] ?? ucwords(str_replace('_', ' ', $selectedUser->role->name))); ?>

                                </span>
                                <span class="user-status-chip <?php echo e($selectedUser->is_active ? 'is-active' : 'is-inactive'); ?>" id="permissionPreviewStatusChip">
                                    <i id="permissionPreviewStatusIcon" class="fas <?php echo e($selectedUser->is_active ? 'fa-circle-check' : 'fa-circle-minus'); ?>"></i>
                                    <span id="permissionPreviewStatusText"><?php echo e($selectedUser->is_active ? 'Active Account' : 'Inactive Account'); ?></span>
                                </span>
                            </div>
                        </div>

                        <div class="user-access-grid">
                            <div class="user-access-column is-allowed">
                                <div class="permission-view-section-title">
                                    <i class="fas fa-circle-check"></i>
                                    Allow Permission
                                </div>
                                <p class="permission-view-section-copy">Check any allowed permission you want to remove from this user.</p>
                                <div class="user-access-list" id="allowedAccessList">
                                    <?php $__currentLoopData = $selectedAllowed; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <label class="permission-checkbox-item">
                                            <input type="checkbox" name="permission_restrictions[]" value="<?php echo e($item); ?>" <?php if(!$canUpdateSelected): echo 'disabled'; endif; ?>>
                                            <span><?php echo e($item); ?></span>
                                        </label>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>

                            <div class="user-access-column is-restricted">
                                <div class="permission-view-section-title">
                                    <i class="fas fa-ban"></i>
                                    Restrict Permission
                                </div>
                                <p class="permission-view-section-copy">Check any restricted permission you want to add for this user.</p>
                                <div class="user-access-list" id="restrictedAccessList">
                                    <?php $__currentLoopData = $selectedRestricted; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <label class="permission-checkbox-item is-restricted">
                                            <input type="checkbox" name="permission_grants[]" value="<?php echo e($item); ?>" <?php if(!$canUpdateSelected): echo 'disabled'; endif; ?>>
                                            <span><?php echo e($item); ?></span>
                                        </label>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                        </div>
                        </div>

                        <div class="user-editor-footer <?php echo e($canUpdateSelected ? '' : 'd-none'); ?>" id="savePermissionWrap">
                            <button type="submit" class="btn btn-primary btn-sm">Save Permission</button>
                        </div>
                    </form>
                <?php else: ?>
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-eye fa-lg mb-2"></i>
                        <div class="fw-semibold text-dark">No preview to show</div>
                        <div class="small">Choose a user from the control card first.</div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    (() => {
        const users = <?php echo json_encode($directoryUserPayload, 15, 512) ?>;
        const accessProfiles = <?php echo json_encode($accessProfiles, 15, 512) ?>;
        const allAccessAreas = <?php echo json_encode($allAccessAreas, 15, 512) ?>;
        const userSelect = document.getElementById('user_id');
        const permissionPreviewUserSelect = document.getElementById('permission_preview_user_id');
        const roleFilter = document.getElementById('role_filter');
        const branchFilter = document.getElementById('branch_filter');

        if (!userSelect || Object.keys(users).length === 0) {
            return;
        }

        const updateForm = document.getElementById('userDirectoryUpdateForm');
        const permissionForm = document.getElementById('userPermissionOverrideForm');
        const deactivateForm = document.getElementById('deactivateUserForm');
        const activateForm = document.getElementById('activateUserForm');
        const deleteForm = document.getElementById('deleteUserForm');
        const deactivateWrap = document.getElementById('deactivateUserWrap');
        const activateWrap = document.getElementById('activateUserWrap');
        const deleteWrap = document.getElementById('deleteUserWrap');
        const saveChangesWrap = document.getElementById('saveChangesWrap');
        const savePermissionWrap = document.getElementById('savePermissionWrap');
        const editableFields = document.querySelectorAll('.user-editable-field');

        const selectedUserName = document.getElementById('selectedUserName');
        const selectedControlUserName = document.getElementById('selectedControlUserName');
        const selectedUserRoleBadge = document.getElementById('selectedUserRoleBadge');
        const selectedUserStatusChip = document.getElementById('selectedUserStatusChip');
        const selectedUserStatusIcon = document.getElementById('selectedUserStatusIcon');
        const selectedUserStatusText = document.getElementById('selectedUserStatusText');
        const selectedUserStatusNote = document.getElementById('selectedUserStatusNote');
        const permissionPreviewUserName = document.getElementById('permissionPreviewUserName');
        const permissionPreviewUserCopy = document.getElementById('permissionPreviewUserCopy');
        const permissionPreviewStatusChip = document.getElementById('permissionPreviewStatusChip');
        const permissionPreviewStatusIcon = document.getElementById('permissionPreviewStatusIcon');
        const permissionPreviewStatusText = document.getElementById('permissionPreviewStatusText');
        const selectedAccessRole = document.getElementById('selectedAccessRole');
        const allowedAccessList = document.getElementById('allowedAccessList');
        const restrictedAccessList = document.getElementById('restrictedAccessList');

        const fields = {
            name: document.getElementById('name'),
            email: document.getElementById('email'),
            phone_number: document.getElementById('phone_number'),
            role_id: document.getElementById('role_id'),
            branch_id: document.getElementById('branch_id'),
            address: document.getElementById('address'),
            password: document.getElementById('password'),
            password_confirmation: document.getElementById('password_confirmation'),
        };

        const allUsers = Object.values(users);

        const buildAccessItem = (text, inputName, disabled, isRestricted) => {
            const row = document.createElement('label');
            row.className = `permission-checkbox-item${isRestricted ? ' is-restricted' : ''}`;

            const checkbox = document.createElement('input');
            checkbox.type = 'checkbox';
            checkbox.disabled = disabled;
            checkbox.name = inputName;
            checkbox.value = text;

            const label = document.createElement('span');
            label.textContent = text;

            row.appendChild(checkbox);
            row.appendChild(label);

            return row;
        };

        const renderAccessList = (container, items, inputName, emptyText, disabled, isRestricted) => {
            if (!container) {
                return;
            }

            container.innerHTML = '';

            if (!items.length) {
                const empty = document.createElement('div');
                empty.className = 'user-access-empty';
                empty.textContent = emptyText;
                container.appendChild(empty);
                return;
            }

            items.forEach((item) => container.appendChild(buildAccessItem(item, inputName, disabled, isRestricted)));
        };

        const updateAccessPreview = (roleName, isActive, allowed = [], restricted = [], canUpdate = false) => {
            const profile = accessProfiles[roleName] ?? null;

            if (selectedAccessRole) {
                const label = profile?.label ?? 'Selected Role';
                selectedAccessRole.innerHTML = `<i class="fas fa-shield-alt"></i> ${label}${isActive ? '' : ' - Inactive'}`;
            }

            renderAccessList(
                allowedAccessList,
                allowed,
                'permission_restrictions[]',
                'No allowed permissions are available for this role.',
                !canUpdate,
                false
            );
            renderAccessList(
                restrictedAccessList,
                restricted,
                'permission_grants[]',
                'No restricted permissions are available for this role.',
                !canUpdate,
                true
            );
        };

        const toggle = (element, shouldShow) => {
            if (!element) {
                return;
            }

            element.classList.toggle('d-none', !shouldShow);
        };

        const applyUser = (userId) => {
            const user = users[String(userId)];

            if (!user) {
                return;
            }

            if (selectedUserName) {
                selectedUserName.textContent = user.name;
            }

            if (selectedControlUserName) {
                selectedControlUserName.textContent = user.name;
            }

            if (permissionPreviewUserName) {
                permissionPreviewUserName.textContent = user.name;
            }

            if (permissionPreviewUserCopy) {
                permissionPreviewUserCopy.textContent = user.is_active
                    ? 'Use the sections below to see which permissions are allowed and which ones are restricted.'
                    : 'This user is inactive, but the allowed and restricted permission areas are shown below.';
            }

            if (selectedUserRoleBadge) {
                selectedUserRoleBadge.textContent = user.role_label;
            }

            if (selectedUserStatusChip) {
                selectedUserStatusChip.classList.toggle('is-active', user.is_active);
                selectedUserStatusChip.classList.toggle('is-inactive', !user.is_active);
            }

            if (selectedUserStatusIcon) {
                selectedUserStatusIcon.className = user.is_active ? 'fas fa-circle-check' : 'fas fa-circle-minus';
            }

            if (selectedUserStatusText) {
                selectedUserStatusText.textContent = user.is_active ? 'Active Account' : 'Inactive Account';
            }

            if (selectedUserStatusNote) {
                selectedUserStatusNote.textContent = user.is_active
                    ? 'This account can sign in normally.'
                    : 'This account is currently blocked from sign in.';
            }

            if (permissionPreviewStatusChip) {
                permissionPreviewStatusChip.classList.toggle('is-active', user.is_active);
                permissionPreviewStatusChip.classList.toggle('is-inactive', !user.is_active);
            }

            if (permissionPreviewStatusIcon) {
                permissionPreviewStatusIcon.className = user.is_active ? 'fas fa-circle-check' : 'fas fa-circle-minus';
            }

            if (permissionPreviewStatusText) {
                permissionPreviewStatusText.textContent = user.is_active ? 'Active Account' : 'Inactive Account';
            }

            if (updateForm) {
                updateForm.action = user.update_url;
            }

            if (permissionForm) {
                permissionForm.action = user.permission_update_url;
            }

            if (deactivateForm) {
                deactivateForm.action = user.deactivate_url;
            }

            if (activateForm) {
                activateForm.action = user.activate_url;
            }

            if (deleteForm) {
                deleteForm.action = user.delete_url;
            }

            if (fields.name) fields.name.value = user.name ?? '';
            if (fields.email) fields.email.value = user.email ?? '';
            if (fields.phone_number) fields.phone_number.value = user.phone_number ?? '';
            if (fields.role_id) fields.role_id.value = user.role_id ?? '';
            if (fields.branch_id) fields.branch_id.value = user.branch_id ?? '';
            if (fields.address) fields.address.value = user.address ?? '';
            if (fields.password) fields.password.value = '';
            if (fields.password_confirmation) fields.password_confirmation.value = '';

            updateAccessPreview(
                user.role_name ?? '',
                user.is_active,
                user.effective_allowed_permissions ?? [],
                user.effective_restricted_permissions ?? [],
                user.can_update
            );

            if (permissionPreviewUserSelect && String(permissionPreviewUserSelect.value) !== String(user.id)) {
                permissionPreviewUserSelect.value = String(user.id);
            }

            editableFields.forEach((field) => {
                field.disabled = !user.can_update;
            });

            toggle(saveChangesWrap, user.can_update);
            toggle(savePermissionWrap, user.can_update);
            toggle(deactivateWrap, user.is_active && user.can_deactivate);
            toggle(activateWrap, !user.is_active && user.can_activate);
            toggle(deleteWrap, user.can_delete);
        };

        const filterUsers = () => {
            const selectedRole = roleFilter?.value ?? '';
            const selectedBranch = branchFilter?.value ?? '';

            return allUsers.filter((user) => {
                const matchesRole = selectedRole === '' || String(user.role_id) === String(selectedRole);
                const matchesBranch = selectedBranch === '' || String(user.branch_id ?? '') === String(selectedBranch);

                return matchesRole && matchesBranch;
            });
        };

        const renderUserOptions = () => {
            const filteredUsers = filterUsers();
            const currentValue = userSelect.value;
            const previewCurrentValue = permissionPreviewUserSelect?.value ?? '';

            userSelect.innerHTML = '';
            if (permissionPreviewUserSelect) {
                permissionPreviewUserSelect.innerHTML = '';
            }

            if (filteredUsers.length === 0) {
                const emptyOption = document.createElement('option');
                emptyOption.value = '';
                emptyOption.textContent = 'No users found';
                userSelect.appendChild(emptyOption);
                if (permissionPreviewUserSelect) {
                    permissionPreviewUserSelect.appendChild(emptyOption.cloneNode(true));
                    permissionPreviewUserSelect.disabled = true;
                }
                userSelect.disabled = true;
                return;
            }

            userSelect.disabled = false;
            if (permissionPreviewUserSelect) {
                permissionPreviewUserSelect.disabled = false;
            }

            filteredUsers.forEach((user) => {
                const option = document.createElement('option');
                option.value = user.id;
                option.textContent = `${user.name} - ${user.email}`;
                userSelect.appendChild(option);

                if (permissionPreviewUserSelect) {
                    permissionPreviewUserSelect.appendChild(option.cloneNode(true));
                }
            });

            const nextUserId = filteredUsers.some((user) => String(user.id) === String(currentValue))
                ? currentValue
                : String(filteredUsers[0].id);

            userSelect.value = nextUserId;
            if (permissionPreviewUserSelect) {
                const nextPreviewUserId = filteredUsers.some((user) => String(user.id) === String(previewCurrentValue))
                    ? previewCurrentValue
                    : nextUserId;
                permissionPreviewUserSelect.value = nextPreviewUserId;
            }
            applyUser(nextUserId);
        };

        renderUserOptions();
        userSelect.addEventListener('change', (event) => applyUser(event.target.value));
        if (permissionPreviewUserSelect) {
            permissionPreviewUserSelect.addEventListener('change', (event) => {
                userSelect.value = event.target.value;
                applyUser(event.target.value);
            });
        }

        if (fields.role_id) {
            fields.role_id.addEventListener('change', (event) => {
                const currentUser = users[String(userSelect.value)];
                const selectedRoleLabel = event.target.options[event.target.selectedIndex]?.text ?? currentUser?.role_label ?? '';

                if (selectedUserRoleBadge && selectedRoleLabel) {
                    selectedUserRoleBadge.textContent = selectedRoleLabel;
                }
            });
        }

        [roleFilter, branchFilter].forEach((element) => {
            if (!element) {
                return;
            }

            element.addEventListener('change', renderUserOptions);
        });
    })();
</script>
<?php $__env->stopPush(); ?>


<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\physio-fit2\resources\views\users\index.blade.php ENDPATH**/ ?>