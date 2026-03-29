<?php $__env->startSection('title', 'Physiotherapy Billing'); ?>

<?php
    $collection = $patients->getCollection();
    $rangeBillingCount = $collection->where('preferred_billing_mode', 'range_billing')->count();
    $standardBillingCount = $collection->count() - $rangeBillingCount;
    $totalOwed = $collection->sum(fn ($patient) => $patient->owedAmount());
    $negativeWallets = $collection->filter(fn ($patient) => $patient->walletNetBalance() < 0)->count();
?>

<?php $__env->startPush('styles'); ?>
<style>
    .physio-billing-shell {
        display: grid;
        gap: 1.25rem;
    }

    .physio-billing-hero {
        background: linear-gradient(135deg, #f6f0e7 0%, #fff 48%, #eef8f6 100%);
        border: 1px solid #e6ddd0;
        border-radius: 24px;
        padding: 1.5rem;
    }

    .physio-billing-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 1rem;
    }

    .physio-stat-card {
        border: 1px solid #eadfce;
        border-radius: 20px;
        background: #fff;
        padding: 1rem 1.1rem;
        box-shadow: 0 10px 24px rgba(35, 53, 59, 0.05);
    }

    .physio-stat-label {
        color: #7a6f63;
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        margin-bottom: 0.4rem;
    }

    .physio-stat-value {
        color: #173a44;
        font-size: 1.7rem;
        font-weight: 800;
        line-height: 1;
    }

    .physio-search-card,
    .physio-table-card {
        border: 1px solid #e7ddd2;
        border-radius: 22px;
        background: #fff;
        overflow: hidden;
        box-shadow: 0 16px 38px rgba(47, 43, 38, 0.06);
    }

    .physio-table-card .table thead th {
        background: #fbf6ef;
        color: #6d6257;
        font-size: 0.78rem;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        border-bottom: 1px solid #eadfce;
        white-space: nowrap;
    }

    .physio-table-card .table tbody tr {
        vertical-align: middle;
    }

    .physio-patient-cell {
        min-width: 220px;
    }

    .physio-patient-name {
        font-weight: 700;
        color: #21343a;
    }

    .physio-patient-meta {
        color: #7f7b73;
        font-size: 0.82rem;
    }

    .physio-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.4rem 0.75rem;
        border-radius: 999px;
        font-size: 0.76rem;
        font-weight: 700;
        letter-spacing: 0.04em;
    }

    .physio-badge--range {
        background: #fff1c9;
        color: #8b6200;
    }

    .physio-badge--standard {
        background: #edf1f4;
        color: #58636b;
    }

    .physio-badge--negative {
        background: #fde8e6;
        color: #b42318;
    }

    .physio-badge--healthy {
        background: #e9f7f0;
        color: #16734b;
    }

    .physio-range-note {
        color: #7f7b73;
        font-size: 0.8rem;
        margin-top: 0.35rem;
    }

    .physio-money {
        font-weight: 700;
        color: #21343a;
        white-space: nowrap;
    }

    .physio-money--danger {
        color: #b42318;
    }

    .physio-money--success {
        color: #16734b;
    }

    .physio-action-stack {
        display: flex;
        justify-content: flex-end;
    }

    @media (max-width: 992px) {
        .physio-billing-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 576px) {
        .physio-billing-stats {
            grid-template-columns: 1fr;
        }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="physio-billing-shell">
    <div class="physio-billing-hero">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
            <div>
                <h1 class="mb-2"><i class="fas fa-money-check-alt"></i> Physiotherapy Billing</h1>
                <p class="text-muted mb-0">Review patient billing position, assign range billing for new patients, and monitor wallet pressure at a glance.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="<?php echo e(route('physiotherapy.assessments.medical-history')); ?>" class="btn btn-outline-secondary">Medical History</a>
                <a href="<?php echo e(route('physiotherapy.assessments.index')); ?>" class="btn btn-primary">Back to Assessments</a>
            </div>
        </div>
    </div>

    <div class="physio-billing-stats">
        <div class="physio-stat-card">
            <div class="physio-stat-label">Patients Listed</div>
            <div class="physio-stat-value"><?php echo e($collection->count()); ?></div>
        </div>
        <div class="physio-stat-card">
            <div class="physio-stat-label">Range Billing</div>
            <div class="physio-stat-value"><?php echo e($rangeBillingCount); ?></div>
        </div>
        <div class="physio-stat-card">
            <div class="physio-stat-label">Standard Billing</div>
            <div class="physio-stat-value"><?php echo e($standardBillingCount); ?></div>
        </div>
        <div class="physio-stat-card">
            <div class="physio-stat-label">Negative Wallets</div>
            <div class="physio-stat-value"><?php echo e($negativeWallets); ?></div>
            <div class="text-muted small mt-2">Total owed: N<?php echo e(number_format($totalOwed, 2)); ?></div>
        </div>
    </div>

    <div class="physio-search-card">
        <div class="card-body p-4">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-lg-8">
                    <label class="form-label">Search Patient</label>
                    <input type="text" name="search" class="form-control" value="<?php echo e($search); ?>" placeholder="Patient name or card number">
                </div>
                <div class="col-lg-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Search</button>
                    <a href="<?php echo e(route('physiotherapy.assessments.billing')); ?>" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="physio-table-card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Patient</th>
                        <th>Billing Setup</th>
                        <th>Configured Billing</th>
                        <th>Cycle Days</th>
                        <th>Daily Debit</th>
                        <th>Total Deposit</th>
                        <th>Wallet Balance</th>
                        <th>Amount Owed</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $patients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $patient): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td class="physio-patient-cell">
                                <div class="physio-patient-name"><?php echo e($patient->patient_name); ?></div>
                                <div class="physio-patient-meta"><?php echo e($patient->card_number ?: 'No card number'); ?></div>
                                <div class="physio-patient-meta"><?php echo e($patient->branch->branch_name ?? 'Central Office'); ?> | <?php echo e(strtoupper(str_replace('_', '-', $patient->patient_type))); ?></div>
                            </td>
                            <td>
                                <?php if($patient->preferred_billing_mode === 'range_billing' && $patient->preferredBillingRange): ?>
                                    <span class="physio-badge physio-badge--range">
                                        <i class="fas fa-layer-group"></i> Range Billing
                                    </span>
                                    <div class="physio-range-note"><?php echo e($patient->preferredBillingRange->range_name); ?></div>
                                <?php else: ?>
                                    <span class="physio-badge physio-badge--standard">
                                        <i class="fas fa-sliders-h"></i> Standard
                                    </span>
                                    <div class="physio-range-note">Uses client pricing setup</div>
                                <?php endif; ?>
                            </td>
                            <td><span class="physio-money">N<?php echo e(number_format($patient->configuredBillingAmount(), 2)); ?></span></td>
                            <td><?php echo e($patient->billingCycleDays()); ?></td>
                            <td><span class="physio-money">N<?php echo e(number_format($patient->dailyDebitAmount(), 2)); ?></span></td>
                            <td><span class="physio-money">N<?php echo e(number_format($patient->walletDepositedAmount(), 2)); ?></span></td>
                            <td>
                                <span class="physio-money <?php echo e($patient->walletNetBalance() < 0 ? 'physio-money--danger' : 'physio-money--success'); ?>">
                                    N<?php echo e(number_format($patient->walletNetBalance(), 2)); ?>

                                </span>
                                <div class="mt-1">
                                    <span class="physio-badge <?php echo e($patient->walletNetBalance() < 0 ? 'physio-badge--negative' : 'physio-badge--healthy'); ?>">
                                        <?php echo e($patient->walletNetBalance() < 0 ? 'Needs Funding' : 'Healthy Wallet'); ?>

                                    </span>
                                </div>
                            </td>
                            <td>
                                <span class="physio-money <?php echo e($patient->owedAmount() > 0 ? 'physio-money--danger' : 'physio-money--success'); ?>">
                                    N<?php echo e(number_format($patient->owedAmount(), 2)); ?>

                                </span>
                            </td>
                            <td>
                                <div class="physio-action-stack">
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-primary"
                                        data-bs-toggle="modal"
                                        data-bs-target="#billingSetupModal<?php echo e($patient->id); ?>"
                                    >
                                        Set Billing
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="9" class="text-center text-muted py-5">No billing records found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php if($patients->hasPages()): ?>
        <div><?php echo e($patients->links('pagination::bootstrap-5')); ?></div>
    <?php endif; ?>
</div>

<?php $__currentLoopData = $patients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $patient): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="modal fade" id="billingSetupModal<?php echo e($patient->id); ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="<?php echo e(route('physiotherapy.assessments.billing.assign', $patient)); ?>">
                    <?php echo csrf_field(); ?>
                    <div class="modal-header">
                        <h5 class="modal-title">Billing Setup for <?php echo e($patient->patient_name); ?></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Billing Mode</label>
                            <select name="preferred_billing_mode" class="form-select">
                                <option value="standard" <?php echo e($patient->preferred_billing_mode !== 'range_billing' ? 'selected' : ''); ?>>Standard Billing</option>
                                <option value="range_billing" <?php echo e($patient->preferred_billing_mode === 'range_billing' ? 'selected' : ''); ?>>Range Billing</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Billing Range</label>
                            <select name="preferred_billing_range_id" class="form-select">
                                <option value="">Select billing range</option>
                                <?php $__currentLoopData = $billingRanges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $range): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($range->id); ?>" <?php echo e($patient->preferred_billing_range_id == $range->id ? 'selected' : ''); ?>>
                                        <?php echo e($range->range_name); ?> - N<?php echo e(number_format($range->minimum_amount, 2)); ?> to N<?php echo e(number_format($range->maximum_amount, 2)); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="small text-muted">
                            When set to range billing, cashier will automatically load this patient with the assigned billing range.
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save Billing Setup</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\physio-fit2\resources\views\physiotherapy\assessments\billing.blade.php ENDPATH**/ ?>