<?php $__env->startSection('title', 'Profit & Loss'); ?>

<?php
    $pageTitle = 'Profit & Loss';
    $pageSubtitle = 'Branch office or consolidated performance report from ' . \Carbon\Carbon::parse($startDate)->format('M d, Y') . ' to ' . \Carbon\Carbon::parse($endDate)->format('M d, Y');
    $pageIcon = 'fas fa-chart-line';
    $formatAmount = fn ($amount) => 'N' . number_format((float) $amount, 2);
?>

<?php $__env->startPush('styles'); ?>
<style>
    .profit-filter-card,
    .profit-shell,
    .profit-summary-card,
    .profit-table-card,
    .profit-note-card {
        border: 1px solid #e1e8f0;
        box-shadow: 0 14px 28px rgba(15, 23, 42, 0.05);
    }

    .profit-filter-card .form-label {
        font-size: 0.78rem;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #66788c;
    }

    .profit-shell {
        overflow: hidden;
        background: #fff;
    }

    .profit-head {
        padding: 1.5rem 1.6rem 1.25rem;
        border-bottom: 1px solid #e7edf4;
        background: linear-gradient(180deg, #f8fafc 0%, #ffffff 100%);
    }

    .profit-brand {
        text-align: center;
    }

    .profit-brand h2 {
        margin: 0;
        font-size: 1.08rem;
        font-weight: 900;
        letter-spacing: 0.15em;
        color: #1b3651;
        text-transform: uppercase;
    }

    .profit-brand p {
        margin: 0.25rem 0 0;
        font-size: 0.78rem;
        color: #688096;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }

    .profit-meta-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 0.9rem;
        margin-top: 1.15rem;
    }

    .profit-meta-item {
        border: 1px solid #dbe5ef;
        background: #fff;
        padding: 0.8rem 0.9rem;
    }

    .profit-meta-label {
        display: block;
        font-size: 0.67rem;
        font-weight: 900;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: #7a8ca0;
        margin-bottom: 0.35rem;
    }

    .profit-meta-value {
        font-size: 0.95rem;
        font-weight: 800;
        color: #18344d;
    }

    .profit-summary-card {
        background: linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
    }

    .profit-summary-label {
        font-size: 0.7rem;
        font-weight: 900;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: #75879c;
        margin-bottom: 0.35rem;
    }

    .profit-summary-value {
        font-size: 1.5rem;
        font-weight: 900;
    }

    .profit-summary-value.income {
        color: #15803d;
    }

    .profit-summary-value.expense {
        color: #b91c1c;
    }

    .profit-summary-value.net-positive {
        color: #166534;
    }

    .profit-summary-value.net-negative {
        color: #b91c1c;
    }

    .profit-note-card {
        background: linear-gradient(180deg, #f8fffa 0%, #ffffff 100%);
    }

    .profit-table-card thead th {
        font-size: 0.72rem;
        font-weight: 900;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    @media (max-width: 991px) {
        .profit-meta-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="card shadow-sm border-0 profit-filter-card mb-4">
    <div class="card-body">
        <form method="GET" action="<?php echo e(route('account.reports.profit-loss')); ?>" class="row g-3 align-items-end">
            <div class="col-lg-3">
                <label for="start_date" class="form-label">Start Date</label>
                <input type="date" name="start_date" id="start_date" class="form-control" value="<?php echo e($startDate); ?>">
            </div>
            <div class="col-lg-3">
                <label for="end_date" class="form-label">End Date</label>
                <input type="date" name="end_date" id="end_date" class="form-control" value="<?php echo e($endDate); ?>">
            </div>
            <div class="col-lg-2">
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
            <div class="col-lg-2">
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
        <div class="d-flex gap-2 mt-3">
            <a
                href="<?php echo e(route('account.reports.profit-loss.export.excel', ['start_date' => $startDate, 'end_date' => $endDate, 'scope' => $scope, 'branch_id' => $selectedBranchId])); ?>"
                class="btn btn-success"
            >
                <i class="fas fa-file-excel me-1"></i> Export Excel
            </a>
            <a
                href="<?php echo e(route('account.reports.profit-loss.export.pdf', ['start_date' => $startDate, 'end_date' => $endDate, 'scope' => $scope, 'branch_id' => $selectedBranchId])); ?>"
                class="btn btn-danger"
                target="_blank"
            >
                <i class="fas fa-file-pdf me-1"></i> Export PDF
            </a>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0 profit-shell mb-4">
    <div class="profit-head">
        <div class="profit-brand">
            <h2><?php echo e(config('app.name', 'Physio Fit')); ?></h2>
            <p>Profit & Loss Statement</p>
        </div>
        <div class="profit-meta-grid">
            <div class="profit-meta-item">
                <span class="profit-meta-label">Report Period</span>
                <div class="profit-meta-value"><?php echo e(\Carbon\Carbon::parse($startDate)->format('F d, Y')); ?> to <?php echo e(\Carbon\Carbon::parse($endDate)->format('F d, Y')); ?></div>
            </div>
            <div class="profit-meta-item">
                <span class="profit-meta-label">Statement Scope</span>
                <div class="profit-meta-value"><?php echo e($scopeLabel); ?></div>
            </div>
            <div class="profit-meta-item">
                <span class="profit-meta-label">Performance Mode</span>
                <div class="profit-meta-value"><?php echo e($isConsolidated ? 'Combined Branch Performance' : 'Single Branch Performance'); ?></div>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="row g-3 mb-4">
            <div class="col-lg-3 col-md-6">
                <div class="card shadow-sm border-0 h-100 profit-summary-card">
                    <div class="card-body">
                        <div class="profit-summary-label">Total Income</div>
                        <div class="profit-summary-value income"><?php echo e($formatAmount($income)); ?></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card shadow-sm border-0 h-100 profit-summary-card">
                    <div class="card-body">
                        <div class="profit-summary-label">Other Income</div>
                        <div class="profit-summary-value income"><?php echo e($formatAmount($otherIncome ?? 0)); ?></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card shadow-sm border-0 h-100 profit-summary-card">
                    <div class="card-body">
                        <div class="profit-summary-label">Total Expenses</div>
                        <div class="profit-summary-value expense"><?php echo e($formatAmount($expenses)); ?></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card shadow-sm border-0 h-100 profit-summary-card">
                    <div class="card-body">
                        <div class="profit-summary-label">Net Profit</div>
                        <div class="profit-summary-value <?php echo e($netProfit >= 0 ? 'net-positive' : 'net-negative'); ?>">
                            <?php echo e($netProfit >= 0 ? $formatAmount($netProfit) : '-'.$formatAmount(abs($netProfit))); ?>

                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0 profit-note-card">
            <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <div class="fw-semibold">Recognized Other Income</div>
                    <div class="text-muted small">Patient auto-debit recognition from the ledger is posted into `Other Income` and included in this statement.</div>
                </div>
                <div class="h4 mb-0 text-success"><?php echo e($formatAmount($otherIncome ?? 0)); ?></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-xl-6">
        <div class="card shadow-sm border-0 profit-table-card h-100">
            <div class="card-header bg-white border-0 pt-4">
                <h5 class="mb-1">Income Breakdown</h5>
                <p class="text-muted mb-0">All recognized income lines for the selected scope and period.</p>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Income Line</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $incomeBreakdown; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $line): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td class="fw-semibold"><?php echo e($line->label); ?></td>
                                    <td class="text-end text-success fw-semibold"><?php echo e($formatAmount($line->total)); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="2" class="text-center text-muted py-4">No income lines found in this period.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-6">
        <div class="card shadow-sm border-0 profit-table-card h-100">
            <div class="card-header bg-white border-0 pt-4">
                <h5 class="mb-1">Expense Breakdown</h5>
                <p class="text-muted mb-0">Expense categories posted during the selected reporting period.</p>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Expense Category</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $expensesByCategory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td class="fw-semibold"><?php echo e($category->category); ?></td>
                                    <td class="text-end text-danger fw-semibold"><?php echo e($formatAmount($category->total)); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="2" class="text-center text-muted py-4">No expense categories found in this period.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <?php if($branchPerformance->isNotEmpty()): ?>
        <div class="col-12">
            <div class="card shadow-sm border-0 profit-table-card">
                <div class="card-header bg-white border-0 pt-4">
                    <h5 class="mb-1"><?php echo e($isConsolidated ? 'Branch Office Performance Summary' : 'Branch Performance Snapshot'); ?></h5>
                    <p class="text-muted mb-0">Compare income, expense, and net performance across the reporting branches.</p>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Branch Office</th>
                                    <th class="text-end">Income</th>
                                    <th class="text-end">Expenses</th>
                                    <th class="text-end">Net Profit</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $branchPerformance; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td class="fw-semibold"><?php echo e($branch->branch_name); ?></td>
                                        <td class="text-end text-success fw-semibold"><?php echo e($formatAmount($branch->income)); ?></td>
                                        <td class="text-end text-danger fw-semibold"><?php echo e($formatAmount($branch->expenses)); ?></td>
                                        <td class="text-end fw-semibold <?php echo e($branch->net_profit >= 0 ? 'text-success' : 'text-danger'); ?>">
                                            <?php echo e($branch->net_profit >= 0 ? $formatAmount($branch->net_profit) : '-'.$formatAmount(abs($branch->net_profit))); ?>

                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <div class="col-12">
        <div class="card shadow-sm border-0 profit-table-card">
            <div class="card-header bg-white border-0 pt-4">
                <h5 class="mb-1">Income Credit Detail</h5>
                <p class="text-muted mb-0">Detailed income credits that make up the selected reporting period.</p>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Date</th>
                                <th>Reference</th>
                                <th>Income Line</th>
                                <th>Description</th>
                                <th class="text-end">Credit</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $incomeDetails; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td><?php echo e($detail->entry_date?->format('M d, Y')); ?></td>
                                    <td><?php echo e($detail->reference); ?></td>
                                    <td class="fw-semibold"><?php echo e($detail->line_name); ?></td>
                                    <td><?php echo e($detail->description); ?></td>
                                    <td class="text-end text-success fw-semibold"><?php echo e($formatAmount($detail->credit)); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">No income credit details found in this period.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\physio-fit2\resources\views\account\reports\profit-loss.blade.php ENDPATH**/ ?>