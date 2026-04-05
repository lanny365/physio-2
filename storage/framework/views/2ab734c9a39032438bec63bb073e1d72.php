

<?php $__env->startSection('title', 'Superadmin Setup'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .cashier-setup-shell {
        background: #fff;
        border: 1px solid #dbe8f6;
        border-radius: 1rem;
        overflow: hidden;
        box-shadow: 0 0.75rem 1.75rem rgba(15, 61, 117, 0.06);
    }

    .cashier-setup-hero {
        padding: 0.95rem 1rem;
        background: linear-gradient(135deg, #0f3d75 0%, #1457a8 48%, #1e88d8 100%);
        color: #fff;
    }

    .cashier-hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.3rem 0.65rem;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.22);
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }

    .cashier-hero-title {
        font-size: 1.1rem;
        font-weight: 700;
        line-height: 1.15;
    }

    .cashier-hero-copy {
        max-width: 24rem;
        font-size: 0.84rem;
        color: rgba(255, 255, 255, 0.82);
    }

    .cashier-hero-metrics {
        display: flex;
        flex-wrap: wrap;
        gap: 0.45rem;
        margin-top: 0.75rem;
    }

    .cashier-metric-card {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.3rem 0.65rem;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.16);
    }

    .cashier-metric-value {
        font-size: 0.92rem;
        font-weight: 700;
        line-height: 1;
    }

    .cashier-metric-label {
        font-size: 0.78rem;
        color: rgba(255, 255, 255, 0.75);
    }

    .cashier-setup-body {
        padding: 0.95rem 1rem 1rem;
    }

    .cashier-status-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.3rem 0.65rem;
        border-radius: 999px;
        font-size: 0.76rem;
        font-weight: 600;
    }

    .cashier-status-pill.is-attached {
        background: #e8fff1;
        color: #137a45;
    }

    .cashier-status-pill.is-default {
        background: #fff5df;
        color: #9a6700;
    }

    .cashier-inline-summary {
        padding: 0.75rem 0.85rem;
        border-radius: 0.8rem;
        background: #f8fbff;
        border: 1px solid #e2edf8;
        color: #16324f;
    }

    .cashier-inline-summary strong {
        color: #16324f;
    }

    .cashier-inline-summary .summary-meta {
        color: #617588;
        font-size: 0.86rem;
    }

    .cashier-form-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 0.75rem;
        margin-bottom: 0.85rem;
    }

    .cashier-form-heading {
        font-size: 0.98rem;
        font-weight: 700;
        color: #16324f;
    }

    .cashier-form-subtitle {
        color: #617588;
        font-size: 0.86rem;
    }

    .cashier-current-readout {
        min-height: calc(1.5em + 1.5rem + 2px);
        display: flex;
        align-items: center;
        background: #f8fbff;
        border: 1px solid #e4edf6;
        color: #28435e;
        font-weight: 600;
    }

    .cashier-action-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 0.85rem;
        flex-wrap: wrap;
        border-top: 1px solid #e4edf6;
        margin-top: 0.35rem;
        padding-top: 0.85rem;
    }

    .cashier-action-hint {
        color: #617588;
        font-size: 0.84rem;
    }

    .setup-shell {
        background: #fff;
        border: 1px solid #dbe8f6;
        border-radius: 1rem;
        overflow: hidden;
        box-shadow: 0 0.75rem 1.75rem rgba(15, 61, 117, 0.06);
    }

    .setup-hero {
        padding: 0.95rem 1rem;
        color: #fff;
    }

    .setup-hero.is-branch {
        background: linear-gradient(135deg, #0f4c81 0%, #1565c0 100%);
    }

    .setup-hero.is-pricing {
        background: linear-gradient(135deg, #166534 0%, #16a34a 100%);
    }

    .setup-hero.is-banking {
        background: linear-gradient(135deg, #0f5b6b 0%, #0891b2 100%);
    }

    .setup-hero.is-messaging {
        background: linear-gradient(135deg, #1f2937 0%, #334155 100%);
    }

    .setup-hero.is-billing {
        background: linear-gradient(135deg, #9a6700 0%, #d97706 100%);
    }

    .setup-hero.is-gl {
        background: linear-gradient(135deg, #3b1f63 0%, #5b21b6 100%);
    }

    .setup-hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.3rem 0.65rem;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.22);
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }

    .setup-hero-title {
        font-size: 1.1rem;
        font-weight: 700;
        line-height: 1.15;
    }

    .setup-hero-copy {
        max-width: 24rem;
        font-size: 0.84rem;
        color: rgba(255, 255, 255, 0.84);
    }

    .setup-body {
        padding: 0.95rem 1rem 1rem;
    }

    .setup-form-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 0.75rem;
        flex-wrap: wrap;
        margin-bottom: 0.85rem;
    }

    .setup-form-heading {
        font-size: 0.98rem;
        font-weight: 700;
        color: #16324f;
    }

    .setup-form-subtitle {
        color: #617588;
        font-size: 0.86rem;
    }

    .setup-manage-strip {
        padding: 0.8rem 0.9rem;
        margin-bottom: 0.9rem;
        border-radius: 0.85rem;
        background: #f8fbff;
        border: 1px solid #e2edf8;
    }

    .setup-manage-title {
        font-size: 0.82rem;
        font-weight: 700;
        color: #16324f;
        margin-bottom: 0.45rem;
    }

    .setup-edit-banner {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 0.75rem;
        flex-wrap: wrap;
        padding: 0.75rem 0.85rem;
        margin-bottom: 0.9rem;
        border-radius: 0.85rem;
        background: #fff8e7;
        border: 1px solid #f6ddb0;
        color: #6f4d00;
    }

    .setup-edit-banner strong {
        color: #533800;
    }

    .setup-form-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 0.75rem;
        flex-wrap: wrap;
        padding-top: 0.85rem;
        margin-top: 0.15rem;
        border-top: 1px solid #e4edf6;
    }

    .setup-form-hint {
        color: #617588;
        font-size: 0.82rem;
    }

    .gl-setup-toolbar {
        padding-bottom: 0.9rem;
        margin-bottom: 0.9rem;
        border-bottom: 1px solid #e4edf6;
    }

    .gl-level-card {
        border-radius: 1rem;
        overflow: hidden;
        box-shadow: 0 0.75rem 1.75rem rgba(15, 61, 117, 0.06);
    }

    .gl-level-card .card-header {
        padding: 0.9rem 1rem;
    }

    .gl-level-card .card-body {
        padding: 1rem;
    }

    .gl-help-text {
        font-size: 0.8rem;
        color: #617588;
    }

    .gl-edit-panel {
        padding-top: 0.85rem;
        margin-top: 0.15rem;
        border-top: 1px solid #e4edf6;
    }

    @media (max-width: 576px) {
        .cashier-setup-hero,
        .cashier-setup-body,
        .setup-hero,
        .setup-body {
            padding: 0.85rem;
        }

        .cashier-hero-title,
        .setup-hero-title {
            font-size: 1rem;
        }

        .cashier-form-header,
        .cashier-action-row,
        .setup-edit-banner,
        .setup-form-actions {
            flex-direction: column;
            align-items: stretch;
        }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<?php
    $accountLevelConfig = [
        'account_id' => [
            'title' => 'Account ID Setup',
            'subtitle' => 'Top-level class such as Assets = 1 or Income = 4.',
            'code_label' => 'Account ID Code',
            'code_placeholder' => '1',
            'name_placeholder' => 'Assets',
            'button' => 'Save Account ID',
            'parent_label' => null,
        ],
        'account_category' => [
            'title' => 'Account Category Setup',
            'subtitle' => 'Three-digit category such as Current Assets = 102.',
            'code_label' => 'Category Code',
            'code_placeholder' => '102',
            'name_placeholder' => 'Current Assets',
            'button' => 'Save Account Category',
            'parent_label' => 'Parent Account ID',
        ],
        'sub_account' => [
            'title' => 'Sub Account Setup',
            'subtitle' => 'Five-digit sub account such as Cash In Vault = 10201.',
            'code_label' => 'Sub Account Code',
            'code_placeholder' => '10201',
            'name_placeholder' => 'Cash In Vault',
            'button' => 'Save Sub Account',
            'parent_label' => 'Parent Category',
        ],
        'account_detail' => [
            'title' => 'Account Detail Setup',
            'subtitle' => 'Seven-digit account detail such as Cash In Treasury = 1020101.',
            'code_label' => 'Detail Code',
            'code_placeholder' => '1020101',
            'name_placeholder' => 'Cash In Treasury',
            'button' => 'Save Account Detail',
            'parent_label' => 'Parent Sub Account',
        ],
    ];

    $accountTypeOptions = [
        'asset' => 'Asset',
        'liability' => 'Liability',
        'equity' => 'Equity',
        'income' => 'Income',
        'expense' => 'Expense',
    ];

    $accountIdTypeOptions = [
        '' => 'Select account type',
        'asset' => 'Asset',
        'liability' => 'Liability / Equity',
        'income' => 'Income',
        'expense' => 'Expense',
    ];

    $accountIdCodeMap = [];

    $dynamicAccountTypeOptions = collect([[
        'value' => '',
        'label' => 'Select account type',
        'account_type' => '',
    ]])->merge(
        $accountIdAccounts->map(fn ($accountIdAccount) => [
            'value' => (string) $accountIdAccount->account_code,
            'label' => $accountIdAccount->account_code . ' - ' . $accountIdAccount->account_name . (($accountIdAccount->branch?->branch_code ?? $accountIdAccount->branch_code) ? ' (' . ($accountIdAccount->branch?->branch_code ?? $accountIdAccount->branch_code) . ')' : ' (Central)'),
            'account_type' => $accountIdAccount->account_type,
        ])
    );

    $registeredAccountIdCodes = $accountIdAccounts
        ->pluck('account_code')
        ->map(fn ($code) => (string) $code)
        ->unique()
        ->values()
        ->all();

    $availableAccountIdCodes = collect(range(0, 9))
        ->map(fn ($digit) => (string) $digit)
        ->values()
        ->all();
    $editingAccountId = $editGlAccount?->id;

    $accountIdCodeOptions = ['' => 'Select ID number'];
    foreach ($availableAccountIdCodes as $digit) {
        $accountIdCodeOptions[$digit] = $digit;
    }

    $hierarchyParents = [
        'account_category' => $accountIdAccounts,
        'sub_account' => $categoryAccounts,
        'account_detail' => $subAccountAccounts,
    ];

    $editableLevelAccounts = [
        'account_id' => $accountIdAccounts,
        'account_category' => $categoryAccounts,
        'sub_account' => $subAccountAccounts,
        'account_detail' => $glAccounts->filter(fn ($account) => $account->hierarchy_level === 4)->values(),
    ];

    $registeredHierarchyCodes = $glAccounts
        ->map(fn ($account) => [
            'code' => preg_replace('/\D+/', '', (string) $account->account_code),
            'branch_code' => (string) ($account->branch_code ?: ($account->branch?->branch_code ?? '')),
        ])
        ->filter(fn ($account) => filled($account['code']))
        ->values()
        ->all();
?>

<?php
    $setupPopup = session('setup_popup');
    $attachedCashiersCount = $cashiers->whereNotNull('gl_account_id')->count();
    $unattachedCashiersCount = max($cashiers->count() - $attachedCashiersCount, 0);
    $assignedCashierGlAccountIds = $cashiers->pluck('gl_account_id')->filter();
    $availableCashierAccountsCount = $cashierGlAccounts
        ->reject(fn ($account) => $assignedCashierGlAccountIds->contains($account->id))
        ->count();
    $selectedCashierAttachmentLabel = $selectedCashier?->glAccount
        ? $selectedCashier->glAccount->account_code . ' - ' . $selectedCashier->glAccount->account_name
        : ($selectedCashier ? 'Default cash-on-hand posting' : 'No cashier selected yet');
    $selectedCashierStatusLabel = $selectedCashier?->gl_account_id ? 'Teller attached' : 'Using default posting';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1><i class="fas fa-sliders-h"></i> Superadmin Setup</h1>
        <p class="text-muted mb-0">Configure branches, pricing, cashier users, payment channels, messaging, billing ranges, and GL accounts.</p>
    </div>
</div>

<div class="row g-4">
    <div class="col-12 col-lg-7 col-xl-5 mx-auto" id="branch-setup">
        <div class="setup-shell h-100">
            <div class="setup-hero is-branch">
                <span class="setup-hero-badge"><i class="fas fa-code-branch"></i> Operations</span>
                <div class="setup-hero-title mt-2">Branch Setup</div>
                <p class="setup-hero-copy mb-0 mt-1">Register branch locations, leadership, and address details in one place.</p>
            </div>
            <div class="setup-body">
                <div class="setup-manage-strip">
                    <div class="setup-manage-title">Edit or Delete Existing Branch</div>
                    <select
                        class="form-select"
                        onchange="window.location.href=this.value || '<?php echo e(route('superadmin.setup.index')); ?>#branch-setup';"
                    >
                        <option value="">Create new branch setup</option>
                        <?php $__currentLoopData = $branches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option
                                value="<?php echo e(route('superadmin.setup.index', ['edit_branch' => $branch->id])); ?>#branch-setup"
                                <?php if((string) $editBranch?->id === (string) $branch->id): echo 'selected'; endif; ?>
                            >
                                <?php echo e($branch->branch_name); ?> (<?php echo e(strtoupper($branch->branch_code)); ?>)
                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <?php if($editBranch): ?>
                    <div class="setup-edit-banner">
                        <div>
                            <strong>Editing <?php echo e($editBranch->branch_name); ?></strong>
                            <div class="small">Update the branch record here or delete it if you no longer need it.</div>
                        </div>
                        <a href="<?php echo e(route('superadmin.setup.index')); ?>#branch-setup" class="btn btn-sm btn-outline-secondary">New Branch</a>
                    </div>
                <?php endif; ?>
                <div class="setup-form-header">
                    <div class="setup-form-heading"><?php echo e($editBranch ? 'Edit Branch Record' : 'Create Branch Record'); ?></div>
                    <div class="setup-form-subtitle">Add the branch name, code, address, and manager for operational use across the app.</div>
                </div>
                <form method="POST" action="<?php echo e($editBranch ? route('superadmin.setup.branches.update', $editBranch) : route('superadmin.setup.branches.store')); ?>" class="row g-3">
                    <?php echo csrf_field(); ?>
                    <?php if($editBranch): ?>
                        <?php echo method_field('PUT'); ?>
                    <?php endif; ?>
                    <div class="col-md-6">
                        <label class="form-label">Branch Name</label>
                        <input type="text" name="branch_name" class="form-control" value="<?php echo e(old('branch_name', $editBranch?->branch_name)); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Branch Code</label>
                        <input type="text" name="branch_code" class="form-control" value="<?php echo e(old('branch_code', $editBranch?->branch_code)); ?>" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Address</label>
                        <textarea name="address" class="form-control" rows="2" required><?php echo e(old('address', $editBranch?->address)); ?></textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Branch Manager Name</label>
                        <input type="text" name="manager_name" class="form-control" value="<?php echo e(old('manager_name', $editBranch?->manager_name)); ?>" required>
                    </div>
                    <div class="col-12">
                        <div class="setup-form-actions">
                            <div class="setup-form-hint">Choose an existing branch above to edit or remove it from this same card.</div>
                            <button class="btn btn-primary" type="submit"><?php echo e($editBranch ? 'Update Branch' : 'Save Branch'); ?></button>
                        </div>
                    </div>
                </form>
                <?php if($editBranch): ?>
                    <form method="POST" action="<?php echo e(route('superadmin.setup.branches.destroy', $editBranch)); ?>" class="mt-2" onsubmit="return confirm('Delete this branch setup?');">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button class="btn btn-outline-danger btn-sm" type="submit">Delete Branch Setup</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-7 col-xl-5 mx-auto" id="client-price-setup">
        <div class="setup-shell h-100">
            <div class="setup-hero is-pricing">
                <span class="setup-hero-badge"><i class="fas fa-tags"></i> Billing</span>
                <div class="setup-hero-title mt-2">Client Price Setup</div>
                <p class="setup-hero-copy mb-0 mt-1">Define branch-aware patient pricing and billing cycle behavior for care plans.</p>
            </div>
            <div class="setup-body">
                <div class="setup-manage-strip">
                    <div class="setup-manage-title">Edit or Delete Existing Pricing Rule</div>
                    <select
                        class="form-select"
                        onchange="window.location.href=this.value || '<?php echo e(route('superadmin.setup.index')); ?>#client-price-setup';"
                    >
                        <option value="">Create new pricing setup</option>
                        <?php $__currentLoopData = $clientPricings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pricing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option
                                value="<?php echo e(route('superadmin.setup.index', ['edit_client_pricing' => $pricing->id])); ?>#client-price-setup"
                                <?php if((string) $editClientPricing?->id === (string) $pricing->id): echo 'selected'; endif; ?>
                            >
                                <?php echo e(strtoupper(str_replace('_', ' ', $pricing->patient_type))); ?> | <?php echo e($pricing->branch->branch_name ?? 'All Branches'); ?> | <?php echo e(number_format((float) $pricing->price, 2)); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <?php if($editClientPricing): ?>
                    <div class="setup-edit-banner">
                        <div>
                            <strong>Editing <?php echo e(strtoupper(str_replace('_', ' ', $editClientPricing->patient_type))); ?> pricing</strong>
                            <div class="small"><?php echo e($editClientPricing->branch->branch_name ?? 'All Branches / Default'); ?> pricing rule loaded for update or delete.</div>
                        </div>
                        <a href="<?php echo e(route('superadmin.setup.index')); ?>#client-price-setup" class="btn btn-sm btn-outline-secondary">New Pricing</a>
                    </div>
                <?php endif; ?>
                <div class="setup-form-header">
                    <div class="setup-form-heading"><?php echo e($editClientPricing ? 'Edit Pricing Rule' : 'Create Pricing Rule'); ?></div>
                    <div class="setup-form-subtitle">Set patient type, amount, cycle length, and whether the charge should expire after the cycle completes.</div>
                </div>
                <form method="POST" action="<?php echo e($editClientPricing ? route('superadmin.setup.client-pricing.update', $editClientPricing) : route('superadmin.setup.client-pricing.store')); ?>" class="row g-3">
                    <?php echo csrf_field(); ?>
                    <?php if($editClientPricing): ?>
                        <?php echo method_field('PUT'); ?>
                    <?php endif; ?>
                    <div class="col-md-6">
                        <label class="form-label">Branch</label>
                        <select name="branch_id" class="form-select">
                            <option value="">All Branches / Default</option>
                            <?php $__currentLoopData = $branches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($branch->id); ?>" <?php if((string) old('branch_id', $editClientPricing?->branch_id) === (string) $branch->id): echo 'selected'; endif; ?>><?php echo e($branch->branch_name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Patient Type</label>
                        <select name="patient_type" class="form-select" required>
                            <option value="in_patient" <?php if(old('patient_type', $editClientPricing?->patient_type) === 'in_patient'): echo 'selected'; endif; ?>>IN-PATIENT</option>
                            <option value="out_patient" <?php if(old('patient_type', $editClientPricing?->patient_type) === 'out_patient'): echo 'selected'; endif; ?>>OUT-PATIENT</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Price (Naira)</label>
                        <input type="number" step="0.01" min="0" name="price" class="form-control" value="<?php echo e(old('price', $editClientPricing?->price)); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Billing Cycle Days</label>
                        <input type="number" min="1" name="billing_cycle_days" class="form-control" value="<?php echo e(old('billing_cycle_days', $editClientPricing?->billing_cycle_days)); ?>" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Notes</label>
                        <input type="text" name="description" class="form-control" value="<?php echo e(old('description', $editClientPricing?->description)); ?>" placeholder="Example: Out-patient billed daily, but Branch A every 10 days.">
                    </div>
                    <div class="col-12 form-check ms-2">
                        <input class="form-check-input" type="checkbox" name="expires_after_cycle" value="1" id="expires_after_cycle" <?php if(old('expires_after_cycle', $editClientPricing?->expires_after_cycle)): echo 'checked'; endif; ?>>
                        <label class="form-check-label" for="expires_after_cycle">Bill expires once cycle is completed</label>
                    </div>
                    <div class="col-12">
                        <div class="setup-form-actions">
                            <div class="setup-form-hint">Pricing rules can now be loaded back into this form for editing or removal.</div>
                            <button class="btn btn-success" type="submit"><?php echo e($editClientPricing ? 'Update Pricing' : 'Save Pricing'); ?></button>
                        </div>
                    </div>
                </form>
                <?php if($editClientPricing): ?>
                    <form method="POST" action="<?php echo e(route('superadmin.setup.client-pricing.destroy', $editClientPricing)); ?>" class="mt-2" onsubmit="return confirm('Delete this client price setup?');">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button class="btn btn-outline-danger btn-sm" type="submit">Delete Pricing Setup</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-7 col-xl-5 mx-auto" id="bank-pos-setup">
        <div class="setup-shell h-100">
            <div class="setup-hero is-banking">
                <span class="setup-hero-badge"><i class="fas fa-building-columns"></i> Payments</span>
                <div class="setup-hero-title mt-2">Bank / POS Setup</div>
                <p class="setup-hero-copy mb-0 mt-1">Register payment channels, attach GL accounts, and keep branch collection points organized.</p>
            </div>
            <div class="setup-body">
                <div class="setup-manage-strip">
                    <div class="setup-manage-title">Edit or Delete Existing Bank / POS Setup</div>
                    <select
                        class="form-select"
                        onchange="window.location.href=this.value || '<?php echo e(route('superadmin.setup.index')); ?>#bank-pos-setup';"
                    >
                        <option value="">Create new bank or POS setup</option>
                        <?php $__currentLoopData = $bankAccounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $account): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option
                                value="<?php echo e(route('superadmin.setup.index', ['edit_bank_account' => $account->id])); ?>#bank-pos-setup"
                                <?php if((string) $editBankAccount?->id === (string) $account->id): echo 'selected'; endif; ?>
                            >
                                <?php echo e(strtoupper($account->payment_channel)); ?> | <?php echo e($account->account_name); ?> | <?php echo e($account->branch->branch_name ?? 'Central'); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <?php if($editBankAccount): ?>
                    <div class="setup-edit-banner">
                        <div>
                            <strong>Editing <?php echo e($editBankAccount->account_name); ?></strong>
                            <div class="small"><?php echo e(strtoupper($editBankAccount->payment_channel)); ?> channel for <?php echo e($editBankAccount->branch->branch_name ?? 'Central / All Branches'); ?> is ready for update or delete.</div>
                        </div>
                        <a href="<?php echo e(route('superadmin.setup.index')); ?>#bank-pos-setup" class="btn btn-sm btn-outline-secondary">New Channel</a>
                    </div>
                <?php endif; ?>
                <div class="setup-form-header">
                    <div class="setup-form-heading"><?php echo e($editBankAccount ? 'Edit Payment Channel' : 'Create Payment Channel'); ?></div>
                    <div class="setup-form-subtitle">Link each bank or POS account to the right branch and optional GL posting account.</div>
                </div>
                <form method="POST" action="<?php echo e($editBankAccount ? route('superadmin.setup.bank-accounts.update', $editBankAccount) : route('superadmin.setup.bank-accounts.store')); ?>" class="row g-3">
                    <?php echo csrf_field(); ?>
                    <?php if($editBankAccount): ?>
                        <?php echo method_field('PUT'); ?>
                    <?php endif; ?>
                    <div class="col-md-6">
                        <label class="form-label">Branch</label>
                        <select name="branch_id" class="form-select">
                            <option value="">All Branches / Central</option>
                            <?php $__currentLoopData = $branches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($branch->id); ?>" <?php if((string) old('branch_id', $editBankAccount?->branch_id) === (string) $branch->id): echo 'selected'; endif; ?>><?php echo e($branch->branch_name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Type</label>
                        <select name="payment_channel" class="form-select" required>
                            <option value="bank" <?php if(old('payment_channel', $editBankAccount?->payment_channel) === 'bank'): echo 'selected'; endif; ?>>Bank</option>
                            <option value="pos" <?php if(old('payment_channel', $editBankAccount?->payment_channel) === 'pos'): echo 'selected'; endif; ?>>POS</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Attached GL Account</label>
                        <select name="gl_account_id" class="form-select">
                            <option value="">Auto-resolve from setup</option>
                            <?php $__currentLoopData = $glAccounts->where('account_type', 'asset'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $account): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($account->id); ?>" <?php if((string) old('gl_account_id', $editBankAccount?->gl_account_id) === (string) $account->id): echo 'selected'; endif; ?>><?php echo e($account->account_code); ?> - <?php echo e($account->account_name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Account Name</label>
                        <input type="text" name="account_name" class="form-control" value="<?php echo e(old('account_name', $editBankAccount?->account_name)); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Bank Name</label>
                        <input type="text" name="bank_name" class="form-control" value="<?php echo e(old('bank_name', $editBankAccount?->bank_name)); ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Account Number</label>
                        <input type="text" name="account_number" class="form-control" value="<?php echo e(old('account_number', $editBankAccount?->account_number)); ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">POS / Reference Label</label>
                        <input type="text" name="account_identifier" class="form-control" value="<?php echo e(old('account_identifier', $editBankAccount?->account_identifier)); ?>" placeholder="Terminal ID or short label">
                    </div>
                    <div class="col-12">
                        <div class="setup-form-actions">
                            <div class="setup-form-hint">Load any saved bank or POS setup above to edit the GL mapping or delete it.</div>
                            <button class="btn btn-info text-white" type="submit"><?php echo e($editBankAccount ? 'Update Payment Channel' : 'Save Payment Channel'); ?></button>
                        </div>
                    </div>
                </form>
                <?php if($editBankAccount): ?>
                    <form method="POST" action="<?php echo e(route('superadmin.setup.bank-accounts.destroy', $editBankAccount)); ?>" class="mt-2" onsubmit="return confirm('Delete this bank or POS setup?');">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button class="btn btn-outline-danger btn-sm" type="submit">Delete Payment Channel</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-7 col-xl-5 mx-auto" id="cashier-setup">
        <div class="cashier-setup-shell">
            <div class="cashier-setup-hero">
                <div class="d-flex justify-content-between align-items-start gap-2 flex-wrap">
                    <div>
                        <span class="cashier-hero-badge">
                            <i class="fas fa-cash-register"></i> Cashier Control Desk
                        </span>
                        <div class="cashier-hero-title mt-2">Cashier Setup</div>
                        <p class="cashier-hero-copy mb-0 mt-1">Attach or reassign teller detail accounts for cashier users.</p>
                    </div>
                    <?php if($selectedCashier): ?>
                        <span class="badge rounded-pill text-bg-light px-3 py-2 text-dark">Managing <?php echo e($selectedCashier->name); ?></span>
                    <?php else: ?>
                        <span class="badge rounded-pill text-bg-light px-3 py-2 text-dark">Teller Parent 10202</span>
                    <?php endif; ?>
                </div>
                <div class="cashier-hero-metrics">
                    <div class="cashier-metric-card">
                        <div class="cashier-metric-value"><?php echo e(number_format($cashiers->count())); ?></div>
                        <div class="cashier-metric-label">cashiers</div>
                    </div>
                    <div class="cashier-metric-card">
                        <div class="cashier-metric-value"><?php echo e(number_format($attachedCashiersCount)); ?></div>
                        <div class="cashier-metric-label">attached</div>
                    </div>
                    <div class="cashier-metric-card">
                        <div class="cashier-metric-value"><?php echo e(number_format($availableCashierAccountsCount)); ?></div>
                        <div class="cashier-metric-label">free tellers</div>
                    </div>
                </div>
            </div>

            <div class="cashier-setup-body">
                <div class="cashier-form-header">
                    <div>
                        <div class="cashier-form-heading"><?php echo e($selectedCashier ? 'Edit Cashier Attachment' : 'Attach or Reassign Teller Account'); ?></div>
                        <div class="cashier-form-subtitle">Choose a cashier and the teller detail account to post into, then update or delete the attachment from here.</div>
                    </div>
                    <?php if($selectedCashier): ?>
                        <span class="cashier-status-pill <?php echo e($selectedCashier->gl_account_id ? 'is-attached' : 'is-default'); ?>">
                            <i class="fas <?php echo e($selectedCashier->gl_account_id ? 'fa-link' : 'fa-circle-info'); ?>"></i>
                            <?php echo e($selectedCashierStatusLabel); ?>

                        </span>
                    <?php endif; ?>
                </div>

                <div class="cashier-inline-summary mb-3">
                    <?php if($selectedCashier): ?>
                        <strong><?php echo e($selectedCashier->name); ?></strong> | <?php echo e($selectedCashier->branch->branch_name ?? 'Central Office'); ?>

                        <div class="summary-meta mt-1">Current route: <?php echo e($selectedCashierAttachmentLabel); ?></div>
                    <?php else: ?>
                        <strong>No cashier selected</strong>
                        <div class="summary-meta mt-1">Select a cashier below to view and update the current teller attachment.</div>
                    <?php endif; ?>
                </div>

                <form method="POST" action="<?php echo e(route('superadmin.setup.cashiers.store')); ?>" class="row g-3">
                    <?php echo csrf_field(); ?>
                    <div class="col-lg-6">
                        <label class="form-label">Cashier Name</label>
                        <select
                            name="user_id"
                            class="form-select"
                            onchange="if(this.value){ window.location.href='<?php echo e(route('superadmin.setup.index')); ?>?cashier_user=' + this.value + '#cashier-setup'; }"
                            required
                        >
                            <option value="">Select cashier user</option>
                            <?php $__currentLoopData = $cashiers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cashier): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($cashier->id); ?>" <?php if((string) old('user_id', $selectedCashier?->id) === (string) $cashier->id): echo 'selected'; endif; ?>>
                                    <?php echo e($cashier->name); ?> - <?php echo e($cashier->branch->branch_name ?? 'Central'); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <div class="form-text">Only cashier users appear in this dropdown.</div>
                    </div>
                    <div class="col-lg-6">
                        <label class="form-label">Current Attachment</label>
                        <div class="form-control cashier-current-readout"><?php echo e($selectedCashierAttachmentLabel); ?></div>
                        <div class="form-text"><?php echo e(number_format($unattachedCashiersCount)); ?> cashier(s) still use default cash-on-hand posting.</div>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Attached GL Account</label>
                        <select name="gl_account_id" class="form-select">
                            <option value="">Use default cash-on-hand posting</option>
                            <?php $__currentLoopData = $cashierGlAccounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $account): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($account->id); ?>" <?php if((string) old('gl_account_id', $selectedCashier?->gl_account_id) === (string) $account->id): echo 'selected'; endif; ?>>
                                    <?php echo e($account->account_code); ?> - <?php echo e($account->account_name); ?><?php echo e($account->branch?->branch_name ? ' (' . $account->branch->branch_name . ')' : ''); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <div class="form-text">Only teller detail accounts under 10202 are listed here. Reusing one will reassign it to this cashier.</div>
                    </div>
                    <div class="col-12">
                        <div class="cashier-action-row">
                            <div class="cashier-action-hint">Create cashier users in User Management, then attach them here.</div>
                            <div class="d-flex justify-content-end align-items-center gap-2 flex-wrap">
                                <?php if($selectedCashier && $selectedCashier->gl_account_id): ?>
                                    <button class="btn btn-outline-danger" type="button" data-bs-toggle="modal" data-bs-target="#cashierDetachModal">Delete Attachment</button>
                                <?php endif; ?>
                                <button class="btn btn-primary" type="submit">
                                    <?php echo e($selectedCashier ? 'Update Cashier Setup' : 'Attach Cashier'); ?>

                                </button>
                            </div>
                        </div>
                    </div>
                </form>

                <?php if($selectedCashier && $selectedCashier->gl_account_id): ?>
                    <form id="cashier_detach_form" method="POST" action="<?php echo e(route('superadmin.setup.cashiers.detach', $selectedCashier)); ?>" class="d-none">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                    </form>

                    <div class="modal fade" id="cashierDetachModal" tabindex="-1" aria-labelledby="cashierDetachModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content border-0 shadow">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="cashierDetachModalLabel">Delete Cashier Attachment</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <p class="mb-2">Remove <span class="fw-semibold"><?php echo e($selectedCashier->name); ?></span> from the current teller account setup?</p>
                                    <div class="small text-muted">
                                        Current attachment:
                                        <span class="fw-semibold text-dark"><?php echo e($selectedCashier->glAccount->account_code); ?> - <?php echo e($selectedCashier->glAccount->account_name); ?></span>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-danger" form="cashier_detach_form">Delete Attachment</button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-7 col-xl-5 mx-auto" id="communication-setup">
        <div class="setup-shell h-100">
            <div class="setup-hero is-messaging">
                <span class="setup-hero-badge"><i class="fas fa-paper-plane"></i> Communication</span>
                <div class="setup-hero-title mt-2">SMS / Email Setup</div>
                <p class="setup-hero-copy mb-0 mt-1">Store provider credentials and sender identities for patient communication workflows.</p>
            </div>
            <div class="setup-body">
                <div class="setup-manage-strip">
                    <div class="setup-manage-title">Edit or Delete Existing Messaging Setup</div>
                    <select
                        class="form-select"
                        onchange="window.location.href=this.value || '<?php echo e(route('superadmin.setup.index')); ?>#communication-setup';"
                    >
                        <option value="">Create new messaging setup</option>
                        <?php $__currentLoopData = $communicationSetups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $communicationSetup): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option
                                value="<?php echo e(route('superadmin.setup.index', ['edit_communication' => $communicationSetup->id])); ?>#communication-setup"
                                <?php if((string) $editCommunicationSetup?->id === (string) $communicationSetup->id): echo 'selected'; endif; ?>
                            >
                                <?php echo e(strtoupper($communicationSetup->channel_type)); ?> | <?php echo e($communicationSetup->provider_name); ?><?php echo e($communicationSetup->sender_name ? ' | ' . $communicationSetup->sender_name : ''); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <?php if($editCommunicationSetup): ?>
                    <div class="setup-edit-banner">
                        <div>
                            <strong>Editing <?php echo e(strtoupper($editCommunicationSetup->channel_type)); ?> setup</strong>
                            <div class="small"><?php echo e($editCommunicationSetup->provider_name); ?> is loaded for update or delete.</div>
                        </div>
                        <a href="<?php echo e(route('superadmin.setup.index')); ?>#communication-setup" class="btn btn-sm btn-outline-secondary">New Setup</a>
                    </div>
                <?php endif; ?>
                <div class="setup-form-header">
                    <div>
                        <div class="setup-form-heading"><?php echo e($editCommunicationSetup ? 'Edit Messaging Channel' : 'Create Messaging Channel'); ?></div>
                        <div class="setup-form-subtitle">Register the provider, approved sender ID, and the standard birthday and referral messages the app should use. For KudiSMS, put your approved Sender ID in Sender Name / Sender ID. The token can live safely in .env as KUDISMS_TOKEN.</div>
                    </div>
                    <a href="<?php echo e(route('superadmin.setup.communication.log')); ?>" class="btn btn-outline-dark btn-sm">Open Dispatch Log</a>
                </div>
                <form method="POST" action="<?php echo e($editCommunicationSetup ? route('superadmin.setup.communication.update', $editCommunicationSetup) : route('superadmin.setup.communication.store')); ?>" class="row g-3">
                    <?php echo csrf_field(); ?>
                    <?php if($editCommunicationSetup): ?>
                        <?php echo method_field('PUT'); ?>
                    <?php endif; ?>
                    <div class="col-md-6">
                        <label class="form-label">Channel</label>
                        <select name="channel_type" class="form-select" required>
                            <option value="sms" <?php if(old('channel_type', $editCommunicationSetup?->channel_type) === 'sms'): echo 'selected'; endif; ?>>SMS</option>
                            <option value="email" <?php if(old('channel_type', $editCommunicationSetup?->channel_type) === 'email'): echo 'selected'; endif; ?>>EMAIL</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Provider / Machine</label>
                        <input type="text" name="provider_name" class="form-control" value="<?php echo e(old('provider_name', $editCommunicationSetup?->provider_name)); ?>" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Sender Name / Sender ID</label>
                        <input type="text" name="sender_name" class="form-control" value="<?php echo e(old('sender_name', $editCommunicationSetup?->sender_name)); ?>" placeholder="Approved sender ID, e.g. PHYSIOFIT">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Configuration</label>
                        <textarea name="configuration" rows="3" class="form-control" placeholder="gateway=2&#10;endpoint=https://my.kudisms.net/api/sms"><?php echo e(old('configuration', $editCommunicationSetup?->configuration)); ?></textarea>
                    </div>
                    <div class="col-12">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Birthday Subject</label>
                        <input
                            type="text"
                            name="birthday_subject"
                            class="form-control"
                            value="<?php echo e(old('birthday_subject', $editCommunicationSetup?->birthday_subject ?? \App\Models\CommunicationSetup::defaultBirthdaySubject())); ?>"
                            placeholder="Happy Birthday from Physio Fit"
                        >
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Referral Appreciation Subject</label>
                        <input
                            type="text"
                            name="referral_subject"
                            class="form-control"
                            value="<?php echo e(old('referral_subject', $editCommunicationSetup?->referral_subject ?? \App\Models\CommunicationSetup::defaultReferralSubject())); ?>"
                            placeholder="Thank You for Your Referral"
                        >
                    </div>
                    <div class="col-12">
                        <label class="form-label">Birthday Message</label>
                        <textarea
                            name="birthday_message"
                            rows="3"
                            class="form-control"
                            placeholder="<?php echo e(\App\Models\CommunicationSetup::defaultBirthdayMessage()); ?>"
                        ><?php echo e(old('birthday_message', $editCommunicationSetup?->birthday_message ?? \App\Models\CommunicationSetup::defaultBirthdayMessage())); ?></textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Referral Appreciation Message</label>
                        <textarea
                            name="referral_message"
                            rows="3"
                            class="form-control"
                            placeholder="<?php echo e(\App\Models\CommunicationSetup::defaultReferralMessage()); ?>"
                        ><?php echo e(old('referral_message', $editCommunicationSetup?->referral_message ?? \App\Models\CommunicationSetup::defaultReferralMessage())); ?></textarea>
                    </div>
                    <div class="col-12">
                        <div class="form-text">
                            Available placeholders:
                            <span class="fw-semibold">{patient_name}</span>,
                            <span class="fw-semibold">{referrer_name}</span>,
                            <span class="fw-semibold">{branch_name}</span>,
                            <span class="fw-semibold">{sender_name}</span>,
                            <span class="fw-semibold">{app_name}</span>,
                            <span class="fw-semibold">{date_opened}</span>,
                            <span class="fw-semibold">{birthday}</span>.
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="setup-form-actions">
                            <div class="setup-form-hint">Birthday messages run daily at 8:00 AM, and referral appreciation is prepared immediately when a patient account is opened.</div>
                            <button class="btn btn-dark" type="submit"><?php echo e($editCommunicationSetup ? 'Update Messaging Setup' : 'Save Messaging Setup'); ?></button>
                        </div>
                    </div>
                </form>
                <?php if($editCommunicationSetup): ?>
                    <form method="POST" action="<?php echo e(route('superadmin.setup.communication.destroy', $editCommunicationSetup)); ?>" class="mt-2" onsubmit="return confirm('Delete this communication setup?');">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button class="btn btn-outline-danger btn-sm" type="submit">Delete Messaging Setup</button>
                    </form>
                <?php endif; ?>

                <div class="setup-manage-strip mt-3">
                    <div class="setup-manage-title">Test SMS / Email Delivery</div>
                    <div class="small text-muted mb-3">
                        Choose a saved messaging setup and send a test. Email will attempt delivery immediately. SMS will now attempt delivery through KudiSMS when the setup contains a valid token and sender ID.
                    </div>

                    <div class="alert alert-light border mb-3">
                        <div class="fw-semibold mb-2">
                            <i class="fas fa-circle-check text-success me-1"></i> Where To Check Successful Delivery
                        </div>
                        <div class="small text-muted mb-3">
                            After sending, open the delivery log below to confirm whether the message was delivered successfully. Look for <strong>STATUS = SENT</strong> and a value under <strong>Sent Time</strong>.
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="<?php echo e(route('superadmin.setup.communication.log', ['status' => 'sent', 'channel_type' => 'sms'])); ?>" class="btn btn-success btn-sm">
                                <i class="fas fa-message me-1"></i> Successful SMS
                            </a>
                            <a href="<?php echo e(route('superadmin.setup.communication.log', ['status' => 'sent', 'channel_type' => 'email'])); ?>" class="btn btn-primary btn-sm">
                                <i class="fas fa-envelope me-1"></i> Successful Email
                            </a>
                            <a href="<?php echo e(route('superadmin.setup.communication.log', ['status' => 'sent', 'message_type' => 'test_message'])); ?>" class="btn btn-outline-dark btn-sm">
                                <i class="fas fa-vial-circle-check me-1"></i> Successful Test Messages
                            </a>
                            <a href="<?php echo e(route('superadmin.setup.communication.log')); ?>" class="btn btn-outline-secondary btn-sm">
                                <i class="fas fa-list me-1"></i> Open Full Delivery Log
                            </a>
                        </div>
                    </div>

                    <?php $__errorArgs = ['communication_test'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="alert alert-danger py-2"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                    <form method="POST" action="<?php echo e(route('superadmin.setup.communication.test')); ?>" class="row g-3">
                        <?php echo csrf_field(); ?>
                        <div class="col-12">
                            <label class="form-label">Saved Setup</label>
                            <select name="communication_setup_id" class="form-select" required>
                                <option value="">Select messaging setup</option>
                                <?php $__currentLoopData = $communicationSetups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $communicationSetup): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option
                                        value="<?php echo e($communicationSetup->id); ?>"
                                        <?php if((string) old('communication_setup_id', $editCommunicationSetup?->id) === (string) $communicationSetup->id): echo 'selected'; endif; ?>
                                    >
                                        <?php echo e(strtoupper($communicationSetup->channel_type)); ?> | <?php echo e($communicationSetup->provider_name); ?><?php echo e($communicationSetup->sender_name ? ' | ' . $communicationSetup->sender_name : ''); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Recipient Name</label>
                            <input
                                type="text"
                                name="recipient_name"
                                class="form-control"
                                value="<?php echo e(old('recipient_name')); ?>"
                                placeholder="Test Recipient"
                            >
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone Number / Email</label>
                            <input
                                type="text"
                                name="recipient_contact"
                                class="form-control"
                                value="<?php echo e(old('recipient_contact')); ?>"
                                placeholder="08012345678 or user@example.com"
                                required
                            >
                        </div>
                        <div class="col-12">
                            <label class="form-label">Test Subject</label>
                            <input
                                type="text"
                                name="subject"
                                class="form-control"
                                value="<?php echo e(old('subject')); ?>"
                                placeholder="Optional for SMS, recommended for email"
                            >
                        </div>
                        <div class="col-12">
                            <label class="form-label">Test Message</label>
                            <textarea
                                name="message"
                                rows="3"
                                class="form-control"
                                required
                                placeholder="This is a test message from Physio Fit."
                            ><?php echo e(old('message', 'This is a test message from Physio Fit communication setup.')); ?></textarea>
                        </div>
                        <div class="col-12">
                            <div class="setup-form-actions">
                                <div class="setup-form-hint">After sending, open the delivery log to confirm the status, recipient, sent time, provider response, and any failure details.</div>
                                <button class="btn btn-primary" type="submit">
                                    <i class="fas fa-paper-plane me-1"></i> Send Test Message
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-7 col-xl-5 mx-auto" id="billing-range-setup">
        <div class="setup-shell h-100">
            <div class="setup-hero is-billing">
                <span class="setup-hero-badge"><i class="fas fa-layer-group"></i> Range Billing</span>
                <div class="setup-hero-title mt-2">Range Billing Setup</div>
                <p class="setup-hero-copy mb-0 mt-1">Create amount bands that support default or branch-specific billing rules.</p>
            </div>
            <div class="setup-body">
                <div class="setup-manage-strip">
                    <div class="setup-manage-title">Edit or Delete Existing Billing Range</div>
                    <select
                        class="form-select"
                        onchange="window.location.href=this.value || '<?php echo e(route('superadmin.setup.index')); ?>#billing-range-setup';"
                    >
                        <option value="">Create new range billing setup</option>
                        <?php $__currentLoopData = $billingRanges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $billingRange): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option
                                value="<?php echo e(route('superadmin.setup.index', ['edit_billing_range' => $billingRange->id])); ?>#billing-range-setup"
                                <?php if((string) $editBillingRange?->id === (string) $billingRange->id): echo 'selected'; endif; ?>
                            >
                                <?php echo e($billingRange->range_name); ?> | <?php echo e($billingRange->branch->branch_name ?? 'All Branches'); ?> | <?php echo e(number_format((float) $billingRange->minimum_amount, 2)); ?> - <?php echo e(number_format((float) $billingRange->maximum_amount, 2)); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <?php if($editBillingRange): ?>
                    <div class="setup-edit-banner">
                        <div>
                            <strong>Editing <?php echo e($editBillingRange->range_name); ?></strong>
                            <div class="small"><?php echo e($editBillingRange->branch->branch_name ?? 'All Branches / Default'); ?> billing range loaded for update or delete.</div>
                        </div>
                        <a href="<?php echo e(route('superadmin.setup.index')); ?>#billing-range-setup" class="btn btn-sm btn-outline-secondary">New Range</a>
                    </div>
                <?php endif; ?>
                <div class="setup-form-header">
                    <div class="setup-form-heading"><?php echo e($editBillingRange ? 'Edit Billing Range' : 'Create Billing Range'); ?></div>
                    <div class="setup-form-subtitle">Define a named minimum and maximum amount band, then optionally scope it to a branch.</div>
                </div>
                <form method="POST" action="<?php echo e($editBillingRange ? route('superadmin.setup.billing-ranges.update', $editBillingRange) : route('superadmin.setup.billing-ranges.store')); ?>" class="row g-3">
                    <?php echo csrf_field(); ?>
                    <?php if($editBillingRange): ?>
                        <?php echo method_field('PUT'); ?>
                    <?php endif; ?>
                    <div class="col-md-6">
                        <label class="form-label">Branch</label>
                        <select name="branch_id" class="form-select">
                            <option value="">All Branches / Default</option>
                            <?php $__currentLoopData = $branches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($branch->id); ?>" <?php if((string) old('branch_id', $editBillingRange?->branch_id) === (string) $branch->id): echo 'selected'; endif; ?>><?php echo e($branch->branch_name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Range Name</label>
                        <input type="text" name="range_name" class="form-control" value="<?php echo e(old('range_name', $editBillingRange?->range_name)); ?>" placeholder="50k - 250k band" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Minimum Amount</label>
                        <input type="number" step="0.01" min="0" name="minimum_amount" class="form-control" value="<?php echo e(old('minimum_amount', $editBillingRange?->minimum_amount)); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Maximum Amount</label>
                        <input type="number" step="0.01" min="0" name="maximum_amount" class="form-control" value="<?php echo e(old('maximum_amount', $editBillingRange?->maximum_amount)); ?>" required>
                    </div>
                    <div class="col-12">
                        <div class="setup-form-actions">
                            <div class="setup-form-hint">The selected range setup above can now be updated or removed from this card.</div>
                            <button class="btn btn-warning" type="submit"><?php echo e($editBillingRange ? 'Update Billing Range' : 'Save Billing Range'); ?></button>
                        </div>
                    </div>
                </form>
                <?php if($editBillingRange): ?>
                    <form method="POST" action="<?php echo e(route('superadmin.setup.billing-ranges.destroy', $editBillingRange)); ?>" class="mt-2" onsubmit="return confirm('Delete this billing range setup?');">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button class="btn btn-outline-danger btn-sm" type="submit">Delete Billing Range</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-11 col-xl-10 mx-auto">
        <div class="setup-shell">
            <div class="setup-hero is-gl">
                <span class="setup-hero-badge"><i class="fas fa-sitemap"></i> Finance</span>
                <div class="setup-hero-title mt-2">GL Account Setup</div>
                <p class="setup-hero-copy mb-0 mt-1">Create the four account levels in one compact workspace, from Account ID down to Account Detail.</p>
            </div>
            <div class="setup-body">
                <?php if($editGlAccount): ?>
                    <div class="alert alert-warning border-0 shadow-sm mb-3">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div>
                                <div class="fw-semibold">Editing <?php echo e($editGlAccount->account_code); ?> - <?php echo e($editGlAccount->account_name); ?></div>
                                <div class="small">Use the matching form below to update this record or switch back to a fresh entry.</div>
                            </div>
                            <span class="badge text-bg-dark"><?php echo e($editGlAccount->hierarchy_label); ?></span>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="row g-3 gl-setup-toolbar">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Branch Scope</label>
                        <select id="superadmin_gl_branch_id" class="form-select">
                            <option value="" <?php if((string) old('branch_id', $editGlAccount?->branch_id) === ''): echo 'selected'; endif; ?>>Central / No Branch</option>
                            <?php $__currentLoopData = $branches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option
                                    value="<?php echo e($branch->id); ?>"
                                    data-branch-code="<?php echo e(strtoupper($branch->branch_code)); ?>"
                                    <?php if((string) old('branch_id', $editGlAccount?->branch_id) === (string) $branch->id): echo 'selected'; endif; ?>
                                >
                                    <?php echo e($branch->branch_name); ?> (<?php echo e(strtoupper($branch->branch_code)); ?>)
                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <div class="form-text">The selected branch is shared across all GL forms below.</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Jump to Level</label>
                        <select
                            id="superadmin_gl_setup_section_selector"
                            class="form-select"
                            onchange="if(this.value){ window.location.href=this.value; this.selectedIndex=0; }"
                        >
                            <option value="">Select setup section</option>
                            <option value="#account_id-form">Account ID Setup</option>
                            <option value="#account_category-form">Account Category Setup</option>
                            <option value="#sub_account-form">Sub Account Setup</option>
                            <option value="#account_detail-form">Account Detail Setup</option>
                        </select>
                        <div class="form-text">Open any level directly from here.</div>
                    </div>
                </div>

                <div class="row g-3">
                    <?php $__currentLoopData = $accountLevelConfig; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $levelKey => $config): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $isCurrentLevel = old('account_level') === $levelKey;
                            $defaultType = $levelKey === 'account_id' ? '' : ($levelKey === 'account_category' ? 'asset' : '');
                            $levelNumber = match ($levelKey) {
                                'account_id' => 1,
                                'account_category' => 2,
                                'sub_account' => 3,
                                default => 4,
                            };
                            $currentFormAccount = $editGlAccount && $editGlAccount->hierarchy_level === $levelNumber ? $editGlAccount : null;
                            $formAction = $currentFormAccount
                                ? route('superadmin.setup.gl-accounts.update', $currentFormAccount)
                                : route('superadmin.setup.gl-accounts.store');
                            $selectedParentId = old('parent_id', $currentFormAccount?->parent_id);
                            $selectedAccountCode = old('account_code', $currentFormAccount?->account_code);
                            $selectedAccountName = old('account_name', $currentFormAccount?->account_name);
                            $selectedDescription = old('description', $currentFormAccount?->description);
                            $selectedAccountType = old('account_type', $currentFormAccount?->account_type ?? $defaultType);
                            $selectedAccountTypeCode = old('account_type_code', $currentFormAccount ? substr((string) $currentFormAccount->account_code, 0, 1) : '');
                            $currentAccountIdCodeOptions = $accountIdCodeOptions;
                            $currentEditableAccounts = $editableLevelAccounts[$levelKey] ?? collect();
                            $levelLabel = 'Level ' . $levelNumber;
                            if ($levelKey === 'account_id' && $currentFormAccount && !array_key_exists((string) $selectedAccountCode, $currentAccountIdCodeOptions)) {
                                $currentAccountIdCodeOptions = [(string) $selectedAccountCode => (string) $selectedAccountCode] + $currentAccountIdCodeOptions;
                            }
                        ?>
                        <div class="col-lg-6" id="<?php echo e($levelKey); ?>-form">
                            <div class="card border-0 h-100 gl-level-card">
                                <div class="card-header bg-white border-bottom py-3">
                                    <div class="d-flex justify-content-between align-items-start gap-2 flex-wrap">
                                        <div>
                                            <div class="d-flex flex-wrap gap-2 mb-2">
                                                <span class="badge text-bg-light border"><?php echo e($levelLabel); ?></span>
                                                <span class="badge text-bg-light border">Format <?php echo e($config['code_placeholder']); ?></span>
                                            </div>
                                            <div class="fw-semibold text-dark"><?php echo e($config['title']); ?></div>
                                            <div class="small text-muted"><?php echo e($config['subtitle']); ?></div>
                                        </div>
                                        <?php if($currentFormAccount): ?>
                                            <span class="badge text-bg-warning">Editing <?php echo e($currentFormAccount->account_code); ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="card-body">

                                    <form method="POST" action="<?php echo e($formAction); ?>" class="row g-3 superadmin-gl-form" data-level="<?php echo e($levelKey); ?>">
                                        <?php echo csrf_field(); ?>
                                        <?php if($currentFormAccount): ?>
                                            <?php echo method_field('PUT'); ?>
                                        <?php endif; ?>
                                        <input type="hidden" name="account_level" value="<?php echo e($levelKey); ?>">
                                        <input type="hidden" name="branch_id" class="shared-branch-target" value="">

                                        <?php if($config['parent_label']): ?>
                                            <div class="col-12">
                                                <label class="form-label fw-semibold"><?php echo e($config['parent_label']); ?></label>
                                                <select
                                                    name="parent_id"
                                                    class="form-select gl-parent-select"
                                                    data-type-target="<?php echo e($levelKey); ?>_type"
                                                    data-code-target="<?php echo e($levelKey); ?>_code"
                                                    data-help-target="<?php echo e($levelKey); ?>_help"
                                                    required
                                                >
                                                    <option value="">Select parent</option>
                                                    <?php $__currentLoopData = $hierarchyParents[$levelKey]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $parentAccount): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <option
                                                            value="<?php echo e($parentAccount->id); ?>"
                                                            data-account-type="<?php echo e($parentAccount->account_type); ?>"
                                                            data-code-prefix="<?php echo e($parentAccount->account_code); ?>"
                                                            data-account-id-code="<?php echo e(substr((string) $parentAccount->account_code, 0, 1)); ?>"
                                                            data-branch-code="<?php echo e(strtoupper((string) ($parentAccount->branch?->branch_code ?? $parentAccount->branch_code ?? ''))); ?>"
                                                            <?php echo e((string) $selectedParentId === (string) $parentAccount->id ? 'selected' : ''); ?>

                                                        >
                                                            <?php echo e($parentAccount->account_code); ?> - <?php echo e($parentAccount->account_name); ?><?php echo e(($parentAccount->branch?->branch_code ?? $parentAccount->branch_code) ? ' (' . strtoupper($parentAccount->branch?->branch_code ?? $parentAccount->branch_code) . ')' : ' (Central)'); ?>

                                                        </option>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </select>
                                            </div>
                                        <?php else: ?>
                                            <input type="hidden" name="parent_id" value="">
                                        <?php endif; ?>

                                        <div class="col-md-5">
                                            <label class="form-label fw-semibold"><?php echo e($config['code_label']); ?></label>
                                            <?php if($levelKey === 'account_id'): ?>
                                                <select
                                                    name="account_code"
                                                    id="<?php echo e($levelKey); ?>_code"
                                                    class="form-select"
                                                    data-default-value=""
                                                    required
                                                >
                                                    <?php $__currentLoopData = $currentAccountIdCodeOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $codeValue => $codeLabel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <option value="<?php echo e($codeValue); ?>" <?php echo e((string) $selectedAccountCode === (string) $codeValue ? 'selected' : ''); ?>>
                                                            <?php echo e($codeLabel); ?>

                                                        </option>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </select>
                                                <div class="form-text <?php echo e(empty($availableAccountIdCodes) ? 'text-danger' : ''); ?>">
                                                    Account ID numbers can repeat across branches. Use the shared branch scope above before saving.
                                                </div>
                                            <?php else: ?>
                                                <input
                                                    type="text"
                                                    name="account_code"
                                                    id="<?php echo e($levelKey); ?>_code"
                                                    class="form-control"
                                                    value="<?php echo e($selectedAccountCode); ?>"
                                                    placeholder="<?php echo e($config['code_placeholder']); ?>"
                                                    inputmode="numeric"
                                                    maxlength="<?php echo e(strlen($config['code_placeholder'])); ?>"
                                                    data-code-length="<?php echo e(strlen($config['code_placeholder'])); ?>"
                                                    data-level-label="<?php echo e($config['title']); ?>"
                                                    data-default-value=""
                                                    required
                                                >
                                            <?php endif; ?>
                                        </div>
                                        <div class="col-md-7">
                                            <label class="form-label fw-semibold">Name</label>
                                            <input
                                                type="text"
                                                name="account_name"
                                                class="form-control"
                                                value="<?php echo e($selectedAccountName); ?>"
                                                placeholder="<?php echo e($config['name_placeholder']); ?>"
                                                data-default-value=""
                                                required
                                            >
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold">Account Type</label>
                                            <?php if($levelKey === 'account_id'): ?>
                                                <input type="hidden" name="account_type" id="<?php echo e($levelKey); ?>_type" value="<?php echo e($selectedAccountType); ?>">
                                                <div class="form-control bg-light text-muted">Automatic from account name</div>
                                                <div class="form-text">You only need to choose the Account ID code and enter the name before saving.</div>
                                            <?php else: ?>
                                                <input
                                                    type="hidden"
                                                    name="account_type"
                                                    id="<?php echo e($levelKey); ?>_type"
                                                    value="<?php echo e($selectedAccountType); ?>"
                                                    data-default-value="<?php echo e($selectedAccountType); ?>"
                                                >
                                                <select
                                                    name="account_type_code"
                                                    id="<?php echo e($levelKey); ?>_type_selector"
                                                    class="form-select account-type-selector"
                                                    data-hidden-target="<?php echo e($levelKey); ?>_type"
                                                    data-default-value=""
                                                    required
                                                >
                                                    <?php $__currentLoopData = $dynamicAccountTypeOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $typeOption): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <?php
                                                            $selectedCode = $selectedAccountTypeCode;
                                                            $isSelectedType = $selectedCode !== ''
                                                                ? (string) $selectedCode === (string) $typeOption['value']
                                                                : ($typeOption['value'] !== '' && $selectedAccountType === $typeOption['account_type']);
                                                        ?>
                                                        <option
                                                            value="<?php echo e($typeOption['value']); ?>"
                                                            data-account-type="<?php echo e($typeOption['account_type']); ?>"
                                                            <?php echo e($isSelectedType ? 'selected' : ''); ?>

                                                        >
                                                            <?php echo e($typeOption['label']); ?>

                                                        </option>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </select>
                                            <?php endif; ?>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold">Description</label>
                                            <input
                                                type="text"
                                                name="description"
                                                class="form-control"
                                                value="<?php echo e($selectedDescription); ?>"
                                                placeholder="Optional note"
                                                data-default-value=""
                                            >
                                        </div>
                                        <div class="col-12">
                                            <div class="gl-help-text" id="<?php echo e($levelKey); ?>_help">
                                                Digits only. This code must match the selected parent level.
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="d-flex flex-column gap-3">
                                                <?php if(!$currentFormAccount && $currentEditableAccounts->isNotEmpty()): ?>
                                                    <div class="row g-2 align-items-end gl-edit-panel">
                                                        <div class="col-md-8">
                                                            <label class="form-label small text-muted mb-1">Find Existing Record</label>
                                                            <select
                                                                class="form-select gl-edit-selector"
                                                                data-trigger-target="<?php echo e($levelKey); ?>_edit_trigger"
                                                            >
                                                                <option value="">Select record to edit</option>
                                                                <?php $__currentLoopData = $currentEditableAccounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $editableAccount): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                    <option
                                                                        value="<?php echo e($editableAccount->id); ?>"
                                                                        data-edit-url="<?php echo e(route('superadmin.setup.index', ['edit_gl_account' => $editableAccount->id])); ?>#<?php echo e($levelKey); ?>-form"
                                                                    >
                                                                        <?php echo e($editableAccount->account_code); ?> - <?php echo e($editableAccount->account_name); ?><?php echo e(($editableAccount->branch?->branch_code ?? $editableAccount->branch_code) ? ' (' . strtoupper($editableAccount->branch?->branch_code ?? $editableAccount->branch_code) . ')' : ' (Central)'); ?>

                                                                    </option>
                                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-4 d-grid">
                                                            <button
                                                                type="button"
                                                                id="<?php echo e($levelKey); ?>_edit_trigger"
                                                                class="btn btn-outline-secondary gl-edit-trigger"
                                                                data-edit-url=""
                                                                disabled
                                                            >
                                                                Edit Existing
                                                            </button>
                                                        </div>
                                                    </div>
                                                <?php endif; ?>

                                                <div class="d-flex justify-content-end align-items-center gap-2 flex-wrap">
                                                    <div class="d-flex gap-2 flex-wrap">
                                                        <?php if($currentFormAccount): ?>
                                                            <a href="<?php echo e(route('superadmin.setup.index')); ?>#<?php echo e($levelKey); ?>-form" class="btn btn-outline-secondary">Create Another</a>
                                                            <button class="btn btn-outline-danger" type="submit" form="<?php echo e($levelKey); ?>_delete_form" onclick="return confirm('Delete this GL account?')">Delete</button>
                                                            <button class="btn btn-primary" type="submit">Update</button>
                                                        <?php else: ?>
                                                            <button class="btn btn-primary" type="submit"><?php echo e($config['button']); ?></button>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                    <?php if($currentFormAccount): ?>
                                        <form id="<?php echo e($levelKey); ?>_delete_form" method="POST" action="<?php echo e(route('superadmin.setup.gl-accounts.destroy', $currentFormAccount)); ?>" class="d-none">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

            </div>
        </div>
    </div>
</div>

<?php if($setupPopup): ?>
    <div class="modal fade" id="setupSuccessModal" tabindex="-1" aria-labelledby="setupSuccessModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header">
                    <h5 class="modal-title" id="setupSuccessModalLabel"><?php echo e($setupPopup['title'] ?? 'Saved Successfully'); ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="d-flex align-items-start gap-3">
                        <div class="text-success fs-3">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div>
                            <div class="fw-semibold text-dark mb-1">Application successful</div>
                            <div class="text-muted"><?php echo e($setupPopup['message'] ?? 'Your setup was saved successfully.'); ?></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Continue</button>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    (function () {
        const sharedBranchControl = document.getElementById('superadmin_gl_branch_id');
        const branchTargets = document.querySelectorAll('.shared-branch-target');
        const parentSelects = document.querySelectorAll('.gl-parent-select');
        const registeredGlCodes = <?php echo json_encode($registeredHierarchyCodes, 15, 512) ?>;

        const getCurrentBranchCode = () => {
            if (!sharedBranchControl) {
                return '';
            }

            return sharedBranchControl.options[sharedBranchControl.selectedIndex]?.dataset?.branchCode || '';
        };

        const syncBranchValue = () => {
            if (!sharedBranchControl) {
                return;
            }

            branchTargets.forEach((target) => {
                target.value = sharedBranchControl.value || '';
            });
        };

        const filterParentOptions = (select) => {
            const currentBranchCode = getCurrentBranchCode();
            let hasSelectedVisibleOption = false;

            Array.from(select.options).forEach((option, index) => {
                if (index === 0) {
                    option.hidden = false;
                    option.disabled = false;
                    return;
                }

                const optionBranchCode = option.dataset.branchCode || '';
                const matchesBranch = optionBranchCode === currentBranchCode;

                option.hidden = !matchesBranch;
                option.disabled = !matchesBranch;

                if (matchesBranch && option.selected) {
                    hasSelectedVisibleOption = true;
                }
            });

            if (!hasSelectedVisibleOption && select.value) {
                select.value = '';
            }
        };

        const syncAccountTypeSelector = (selector, preferredCode = '') => {
            const hiddenTargetId = selector.dataset.hiddenTarget || '';
            const hiddenTarget = document.getElementById(hiddenTargetId);
            if (!hiddenTarget) {
                return;
            }

            if (preferredCode) {
                const preferredOption = Array.from(selector.options).find((option) => option.value === preferredCode);
                if (preferredOption) {
                    selector.value = preferredCode;
                }
            }

            const selected = selector.options[selector.selectedIndex];
            hiddenTarget.value = selected?.dataset?.accountType || '';
        };

        const syncParentType = (select) => {
            const typeTargetId = select.dataset.typeTarget;
            if (!typeTargetId) {
                return;
            }

            const typeTarget = document.getElementById(typeTargetId);
            if (!typeTarget) {
                return;
            }

            const selected = select.options[select.selectedIndex];
            const accountType = selected?.dataset?.accountType;
            if (!accountType) {
                return;
            }
            if (typeTarget.type === 'hidden') {
                const typeSelector = document.getElementById(typeTargetId + '_selector');
                if (typeSelector) {
                    syncAccountTypeSelector(typeSelector, selected?.dataset?.accountIdCode || '');
                    return;
                }
            }

            typeTarget.value = accountType;
        };

        const getNextAvailableCode = (prefix, codeLength, currentValue = '') => {
            if (!prefix || !codeLength) {
                return '';
            }

            const normalizedCurrentValue = (currentValue || '').replace(/\D/g, '');
            if (normalizedCurrentValue.length === codeLength && normalizedCurrentValue.startsWith(prefix)) {
                return normalizedCurrentValue;
            }

            const suffixLength = Math.max(codeLength - prefix.length, 0);
            if (suffixLength === 0) {
                return prefix;
            }

            const currentBranchCode = getCurrentBranchCode();

            const existingSuffixes = registeredGlCodes
                .filter((entry) => entry.branch_code === currentBranchCode && entry.code.length === codeLength && entry.code.startsWith(prefix))
                .map((entry) => Number.parseInt(entry.code.slice(prefix.length), 10))
                .filter((value) => Number.isFinite(value) && value > 0);

            const usedSuffixes = new Set(existingSuffixes);
            const maxSuffix = Math.pow(10, suffixLength) - 1;

            for (let candidate = 1; candidate <= maxSuffix; candidate += 1) {
                if (!usedSuffixes.has(candidate)) {
                    return prefix + String(candidate).padStart(suffixLength, '0');
                }
            }

            return prefix + '9'.repeat(suffixLength);
        };

        const syncParentCodeRule = (select) => {
            const codeTarget = document.getElementById(select.dataset.codeTarget || '');
            const helpTarget = document.getElementById(select.dataset.helpTarget || '');
            if (!codeTarget || !helpTarget) {
                return;
            }

            const selected = select.options[select.selectedIndex];
            const prefix = selected?.dataset?.codePrefix || '';
            const codeLength = Number(codeTarget.dataset.codeLength || 0);
            const levelLabel = codeTarget.dataset.levelLabel || 'Code';
            const nextAvailableCode = getNextAvailableCode(prefix, codeLength, codeTarget.value || '');

            if (!prefix || !codeLength) {
                helpTarget.textContent = 'Digits only. This code will be stored exactly as entered and must match the selected parent level.';
                return;
            }

            const suffixLength = Math.max(codeLength - prefix.length, 0);
            const example = suffixLength > 0
                ? prefix + '0'.repeat(Math.max(suffixLength, 0))
                : prefix;

            codeTarget.placeholder = example;
            helpTarget.textContent = levelLabel + ' must be ' + codeLength + ' digits and begin with ' + prefix + '. Next available code: ' + nextAvailableCode + '.';

            const currentValue = (codeTarget.value || '').replace(/\D/g, '');
            if (!currentValue || !currentValue.startsWith(prefix)) {
                codeTarget.value = nextAvailableCode;
            } else {
                const mergedValue = currentValue.length < codeLength
                    ? currentValue + '0'.repeat(codeLength - currentValue.length)
                    : currentValue;

                codeTarget.value = mergedValue.slice(0, codeLength);
            }
        };

        const enforceCodeInputRule = (input) => {
            const codeLength = Number(input.dataset.codeLength || 0);
            let value = (input.value || '').replace(/\D/g, '');

            const parentSelect = input
                .closest('form')
                ?.querySelector('.gl-parent-select');
            const parentPrefix = parentSelect?.options[parentSelect.selectedIndex]?.dataset?.codePrefix || '';

            if (parentPrefix) {
                if (!value.startsWith(parentPrefix)) {
                    value = parentPrefix + value.replace(new RegExp('^' + parentPrefix), '');
                }

                if (value.length < parentPrefix.length) {
                    value = parentPrefix;
                }
            }

            if (codeLength > 0) {
                value = value.slice(0, codeLength);
            }

            input.value = value;
        };

        document.querySelectorAll('input[name="account_code"]').forEach((input) => {
            input.addEventListener('input', () => enforceCodeInputRule(input));
            enforceCodeInputRule(input);
        });

        document.querySelectorAll('.account-type-selector').forEach((select) => {
            select.addEventListener('change', () => syncAccountTypeSelector(select));
            syncAccountTypeSelector(select, select.value || '');
        });

        document.querySelectorAll('.gl-edit-selector').forEach((select) => {
            const trigger = document.getElementById(select.dataset.triggerTarget || '');
            if (!trigger) {
                return;
            }

            const syncEditTrigger = () => {
                const selected = select.options[select.selectedIndex];
                const editUrl = selected?.dataset?.editUrl || '';
                trigger.dataset.editUrl = editUrl;
                trigger.disabled = !editUrl;
            };

            select.addEventListener('change', syncEditTrigger);
            syncEditTrigger();
        });

        document.querySelectorAll('.gl-edit-trigger').forEach((button) => {
            button.addEventListener('click', () => {
                const editUrl = button.dataset.editUrl || '';
                if (editUrl) {
                    window.location.href = editUrl;
                }
            });
        });

        const clearGlForm = (form) => {
            form.querySelectorAll('input[type="text"], input[type="number"], textarea').forEach((input) => {
                input.value = input.dataset.defaultValue || '';
            });

            form.querySelectorAll('select').forEach((select) => {
                const defaultValue = select.dataset.defaultValue || '';
                const optionToSelect = Array.from(select.options).find((option) => option.value === defaultValue)
                    || select.options[0];

                if (optionToSelect) {
                    select.value = optionToSelect.value;
                }
            });

            form.querySelectorAll('.gl-parent-select').forEach((select) => {
                syncParentType(select);
                syncParentCodeRule(select);
            });

            form.querySelectorAll('.account-type-selector').forEach((select) => {
                syncAccountTypeSelector(select, select.value || '');
            });

            form.querySelectorAll('input[name="account_code"]').forEach((input) => {
                enforceCodeInputRule(input);
            });
        };

        document.querySelectorAll('.superadmin-gl-form').forEach((form) => {
            form.querySelector('.gl-reset-form')?.addEventListener('click', () => clearGlForm(form));
        });

        sharedBranchControl?.addEventListener('change', syncBranchValue);
        sharedBranchControl?.addEventListener('change', () => {
            parentSelects.forEach((select) => {
                filterParentOptions(select);
                syncParentType(select);
                syncParentCodeRule(select);
            });
        });
        syncBranchValue();

        parentSelects.forEach((select) => {
            filterParentOptions(select);
            select.addEventListener('change', () => syncParentType(select));
            select.addEventListener('change', () => syncParentCodeRule(select));
            syncParentType(select);
            syncParentCodeRule(select);
        });

        const successModalElement = document.getElementById('setupSuccessModal');
        if (successModalElement) {
            const successModal = new bootstrap.Modal(successModalElement);
            successModal.show();
        }
    })();
</script>
<?php $__env->stopPush(); ?>




<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\physio-fit2\resources\views\superadmin\setup.blade.php ENDPATH**/ ?>