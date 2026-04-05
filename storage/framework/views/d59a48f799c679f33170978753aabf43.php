<?php $__env->startSection('title', 'Balance Sheet'); ?>

<?php
    $pageTitle = 'Balance Sheet';
    $pageSubtitle = 'Branch office or consolidated statement of position as of ' . \Carbon\Carbon::parse($date)->format('M d, Y');
    $pageIcon = 'fas fa-balance-scale';
    $formatAmount = fn ($amount) => 'N' . number_format((float) $amount, 2);
?>

<?php $__env->startPush('styles'); ?>
<style>
    .statement-filter-card,
    .statement-shell,
    .statement-summary-card,
    .statement-table-card {
        border: 1px solid #e1e8f0;
        box-shadow: 0 14px 28px rgba(15, 23, 42, 0.05);
    }

    .statement-filter-card .form-label {
        font-size: 0.78rem;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #66788c;
    }

    .statement-shell {
        overflow: hidden;
        background: #fff;
    }

    .statement-head {
        padding: 1.5rem 1.6rem 1.25rem;
        border-bottom: 1px solid #e7edf4;
        background: linear-gradient(180deg, #f8fafc 0%, #ffffff 100%);
    }

    .statement-brand {
        text-align: center;
    }

    .statement-brand h2 {
        margin: 0;
        font-size: 1.08rem;
        font-weight: 900;
        letter-spacing: 0.15em;
        color: #1b3651;
        text-transform: uppercase;
    }

    .statement-brand p {
        margin: 0.25rem 0 0;
        font-size: 0.78rem;
        color: #688096;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }

    .statement-meta-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 0.9rem;
        margin-top: 1.15rem;
    }

    .statement-meta-item {
        border: 1px solid #dbe5ef;
        background: #fff;
        padding: 0.8rem 0.9rem;
    }

    .statement-meta-label {
        display: block;
        font-size: 0.67rem;
        font-weight: 900;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: #7a8ca0;
        margin-bottom: 0.35rem;
    }

    .statement-meta-value {
        font-size: 0.95rem;
        font-weight: 800;
        color: #18344d;
    }

    .statement-summary-card {
        background: linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
    }

    .statement-summary-label {
        font-size: 0.7rem;
        font-weight: 900;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: #75879c;
        margin-bottom: 0.35rem;
    }

    .statement-summary-value {
        font-size: 1.5rem;
        font-weight: 900;
        color: #1e3953;
    }

    .statement-summary-value.asset {
        color: #0f766e;
    }

    .statement-summary-value.liability {
        color: #b45309;
    }

    .statement-summary-value.net {
        color: #1d4ed8;
    }

    .statement-line {
        display: flex;
        justify-content: space-between;
        gap: 1rem;
        padding: 1rem 0;
        border-bottom: 1px solid #eef2f6;
    }

    .statement-line:last-child {
        border-bottom: none;
    }

    .statement-line-title {
        font-weight: 800;
        color: #20384f;
    }

    .statement-line-note {
        margin-top: 0.2rem;
        font-size: 0.8rem;
        color: #7a8ca0;
    }

    .statement-line-value {
        font-weight: 900;
        color: #18344d;
        white-space: nowrap;
    }

    .statement-line-value.asset {
        color: #0f766e;
    }

    .statement-line-value.liability {
        color: #b45309;
    }

    .statement-line-value.net {
        color: #1d4ed8;
    }

    .statement-table-card table {
        margin-bottom: 0;
    }

    .statement-table-card thead th {
        font-size: 0.72rem;
        font-weight: 900;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    @media (max-width: 991px) {
        .statement-meta-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="card shadow-sm border-0 statement-filter-card mb-4">
    <div class="card-body">
        <form method="GET" action="<?php echo e(route('account.reports.balance-sheet')); ?>" class="row g-3 align-items-end">
            <div class="col-lg-4">
                <label for="as_of_date" class="form-label">As Of Date</label>
                <input type="date" name="as_of_date" id="as_of_date" class="form-control" value="<?php echo e($date); ?>">
            </div>
            <div class="col-lg-3">
                <label for="scope" class="form-label">Report Scope</label>
                <?php if($canSwitchScope): ?>
                    <select name="scope" id="scope" class="form-select" onchange="this.form.submit()">
                        <option value="consolidated" <?php echo e($scope === 'consolidated' ? 'selected' : ''); ?>>Consolidated</option>
                        <option value="branch" <?php echo e($scope === 'branch' ? 'selected' : ''); ?>>Branch Office</option>
                    </select>
                <?php else: ?>
                    <input type="text" class="form-control" value="<?php echo e($scopeLabel); ?>" readonly>
                    <input type="hidden" name="scope" value="branch">
                <?php endif; ?>
            </div>
            <div class="col-lg-3">
                <label for="branch_id" class="form-label">Branch Office</label>
                <select name="branch_id" id="branch_id" class="form-select" <?php echo e($scope !== 'branch' ? 'disabled' : ''); ?>>
                    <?php $__currentLoopData = $branches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($branch->id); ?>" <?php echo e((int) $selectedBranchId === (int) $branch->id ? 'selected' : ''); ?>><?php echo e($branch->branch_name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-lg-2 d-grid">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-filter me-1"></i> Refresh
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm border-0 statement-shell mb-4">
    <div class="statement-head">
        <div class="statement-brand">
            <h2><?php echo e(config('app.name', 'Physio Fit')); ?></h2>
            <p>Balance Sheet</p>
        </div>
        <div class="statement-meta-grid">
            <div class="statement-meta-item">
                <span class="statement-meta-label">Reporting Date</span>
                <div class="statement-meta-value"><?php echo e(\Carbon\Carbon::parse($date)->format('F d, Y')); ?></div>
            </div>
            <div class="statement-meta-item">
                <span class="statement-meta-label">Statement Scope</span>
                <div class="statement-meta-value"><?php echo e($scopeLabel); ?></div>
            </div>
            <div class="statement-meta-item">
                <span class="statement-meta-label">Reporting Mode</span>
                <div class="statement-meta-value"><?php echo e($isConsolidated ? 'Combined Branch Position' : 'Single Branch Position'); ?></div>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="row g-3 mb-4">
            <div class="col-lg-4">
                <div class="card shadow-sm border-0 h-100 statement-summary-card">
                    <div class="card-body">
                        <div class="statement-summary-label">Total Assets</div>
                        <div class="statement-summary-value asset"><?php echo e($formatAmount($totalAssets)); ?></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card shadow-sm border-0 h-100 statement-summary-card">
                    <div class="card-body">
                        <div class="statement-summary-label">Deposit Liability</div>
                        <div class="statement-summary-value liability"><?php echo e($formatAmount($patientDepositLiability)); ?></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card shadow-sm border-0 h-100 statement-summary-card">
                    <div class="card-body">
                        <div class="statement-summary-label">Net Position</div>
                        <div class="statement-summary-value net"><?php echo e($formatAmount($netPosition)); ?></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="statement-line">
            <div>
                <div class="statement-line-title">Cash Payments</div>
                <div class="statement-line-note">Cash collections recognized up to the reporting date.</div>
            </div>
            <div class="statement-line-value asset"><?php echo e($formatAmount($cashPayments)); ?></div>
        </div>
        <div class="statement-line">
            <div>
                <div class="statement-line-title">Bank Payments</div>
                <div class="statement-line-note">Bank transfer collections recognized up to the reporting date.</div>
            </div>
            <div class="statement-line-value asset"><?php echo e($formatAmount($bankPayments)); ?></div>
        </div>
        <div class="statement-line">
            <div>
                <div class="statement-line-title">Patient Deposit Liability</div>
                <div class="statement-line-note">Outstanding deposit balance still carried for patient wallets.</div>
            </div>
            <div class="statement-line-value liability"><?php echo e($formatAmount($patientDepositLiability)); ?></div>
        </div>
        <div class="statement-line">
            <div>
                <div class="statement-line-title">Net Position</div>
                <div class="statement-line-note">Assets less patient deposit liability for the selected reporting scope.</div>
            </div>
            <div class="statement-line-value net"><?php echo e($formatAmount($netPosition)); ?></div>
        </div>
    </div>
</div>

<?php if($branchSnapshots->isNotEmpty()): ?>
    <div class="card shadow-sm border-0 statement-table-card">
        <div class="card-header bg-white border-0 pt-4">
            <h5 class="mb-1"><?php echo e($isConsolidated ? 'Branch Office Position Summary' : 'Branch Position Snapshot'); ?></h5>
            <p class="text-muted mb-0">View cash, bank, liability, and net position across the reporting branches.</p>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Branch Office</th>
                            <th class="text-end">Cash</th>
                            <th class="text-end">Bank</th>
                            <th class="text-end">Total Assets</th>
                            <th class="text-end">Deposit Liability</th>
                            <th class="text-end">Net Position</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $branchSnapshots; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $snapshot): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td class="fw-semibold"><?php echo e($snapshot->branch_name); ?></td>
                                <td class="text-end text-success"><?php echo e($formatAmount($snapshot->cash_payments)); ?></td>
                                <td class="text-end text-success"><?php echo e($formatAmount($snapshot->bank_payments)); ?></td>
                                <td class="text-end fw-semibold text-success"><?php echo e($formatAmount($snapshot->total_assets)); ?></td>
                                <td class="text-end fw-semibold text-warning"><?php echo e($formatAmount($snapshot->patient_deposit_liability)); ?></td>
                                <td class="text-end fw-semibold text-primary"><?php echo e($formatAmount($snapshot->net_position)); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\physio-fit2\resources\views\account\reports\balance-sheet.blade.php ENDPATH**/ ?>