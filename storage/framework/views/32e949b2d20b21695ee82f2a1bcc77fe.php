<?php $__env->startSection('title', 'Trial Balance'); ?>

<?php
    $isConsolidated = $isConsolidated ?? (($scope ?? 'consolidated') === 'consolidated');
    $pageTitle = 'Trial Balance';
    $pageSubtitle = 'As of ' . \Carbon\Carbon::parse($date)->format('M d, Y');
    $pageIcon = 'fas fa-balance-scale';
    $formatAmount = fn ($amount) => 'N' . number_format((float) $amount, 2);
    $formatNetBalance = function ($amount) use ($formatAmount) {
        $amount = (float) $amount;

        if ($amount > 0) {
            return '<span class="text-danger">' . $formatAmount($amount) . ' Dr</span>';
        }

        if ($amount < 0) {
            return '<span class="text-success">' . $formatAmount(abs($amount)) . ' Cr</span>';
        }

        return '-';
    };
    $trialGroups = $rows->groupBy(function ($row) use ($isConsolidated) {
        $branchSuffix = $isConsolidated ? '' : ('|' . ($row->branch_code ?: 'central'));

        if ($row->sub_account_code) {
            return 'sub:' . $row->sub_account_code . $branchSuffix;
        }

        if ($row->detail_account_code) {
            return 'detail:' . $row->detail_account_code . $branchSuffix;
        }

        return 'account:' . $row->account_code . $branchSuffix;
    });
?>

<?php $__env->startSection('content'); ?>
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <form method="GET" action="<?php echo e(route('account.reports.trial-balance')); ?>" class="row g-3 align-items-end">
            <div class="col-lg-3">
                <label for="as_of_date" class="form-label">As Of Date</label>
                <input type="date" name="as_of_date" id="as_of_date" class="form-control" value="<?php echo e($date); ?>">
            </div>
            <div class="col-lg-3">
                <label for="account_type" class="form-label">Account Type</label>
                <select name="account_type" id="account_type" class="form-select">
                    <option value="">All Account Types</option>
                    <?php $__currentLoopData = ['asset' => 'Asset', 'liability' => 'Liability', 'equity' => 'Equity', 'income' => 'Income', 'expense' => 'Expense']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($value); ?>" <?php echo e($accountType === $value ? 'selected' : ''); ?>><?php echo e($label); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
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
                <button type="submit" class="btn btn-primary">Refresh Report</button>
            </div>
        </form>
        <div class="d-flex flex-wrap gap-2 mt-3">
            <a href="<?php echo e(route('account.reports.trial-balance.export.excel', ['as_of_date' => $date, 'account_type' => $accountType, 'scope' => $scope, 'branch_id' => $selectedBranchId])); ?>" class="btn btn-success">
                Export Excel
            </a>
            <a href="<?php echo e(route('account.reports.trial-balance.export.pdf', ['as_of_date' => $date, 'account_type' => $accountType, 'scope' => $scope, 'branch_id' => $selectedBranchId])); ?>" class="btn btn-danger" target="_blank">
                Export PDF
            </a>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white">
        <div class="fw-bold fs-6">Trial Balance Report</div>
        <div class="text-muted small">Reporting Date: <?php echo e(\Carbon\Carbon::parse($date)->format('F d, Y')); ?> | Scope: <?php echo e($scopeLabel); ?> | Status: <?php echo e($isBalanced ? 'Balanced' : 'Out of Balance'); ?></div>
    </div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4">
                <div class="border rounded p-3 h-100">
                    <div class="small text-muted text-uppercase">Opening Balance</div>
                    <div class="mt-2">Debit: <strong class="text-danger"><?php echo e($formatAmount($openingDebits)); ?></strong></div>
                    <div>Credit: <strong class="text-success"><?php echo e($formatAmount($openingCredits)); ?></strong></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="border rounded p-3 h-100">
                    <div class="small text-muted text-uppercase">Period Movement</div>
                    <div class="mt-2">Debit: <strong class="text-danger"><?php echo e($formatAmount($debits)); ?></strong></div>
                    <div>Credit: <strong class="text-success"><?php echo e($formatAmount($credits)); ?></strong></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="border rounded p-3 h-100">
                    <div class="small text-muted text-uppercase">Closing Balance</div>
                    <div class="mt-2">Debit: <strong class="text-danger"><?php echo e($formatAmount($balanceDebits)); ?></strong></div>
                    <div>Credit: <strong class="text-success"><?php echo e($formatAmount($balanceCredits)); ?></strong></div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if($branchSnapshots->isNotEmpty()): ?>
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white">
            <div class="fw-bold"><?php echo e($isConsolidated ? 'Branch Office Trial Balance Summary' : 'Branch Trial Balance Snapshot'); ?></div>
        </div>
        <div class="table-responsive">
            <table class="table table-sm table-bordered align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Branch Office</th>
                        <th class="text-end">Opening Balance</th>
                        <th class="text-end">Movement Dr</th>
                        <th class="text-end">Movement Cr</th>
                        <th class="text-end">Closing Balance</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $branchSnapshots; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $snapshot): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($snapshot->branch_name); ?></td>
                            <td class="text-end"><?php echo $formatNetBalance($snapshot->opening_debit - $snapshot->opening_credit); ?></td>
                            <td class="text-end text-danger"><?php echo e($formatAmount($snapshot->debit)); ?></td>
                            <td class="text-end text-success"><?php echo e($formatAmount($snapshot->credit)); ?></td>
                            <td class="text-end"><?php echo $formatNetBalance($snapshot->closing_debit - $snapshot->closing_credit); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <div class="fw-bold">Trial Balance Details</div>
        <div class="text-muted small"><?php echo e($scopeLabel); ?> | <?php echo e(number_format($rows->count())); ?> Account<?php echo e($rows->count() === 1 ? '' : 's'); ?></div>
    </div>
    <div class="table-responsive">
        <table class="table table-sm table-bordered align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Account Name</th>
                    <th class="text-end">Opening Balance</th>
                    <th class="text-end">Dr</th>
                    <th class="text-end">Cr</th>
                    <th class="text-end">Closing Balance</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $trialGroups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $groupRows): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $groupLead = $groupRows->first();
                        $hasDetailRows = $groupRows->contains(fn ($item) => filled($item->detail_account_code));
                    ?>
                    <?php if($groupLead->sub_account_code): ?>
                        <tr class="table-light">
                            <td colspan="5">
                                <strong><?php echo e($groupLead->sub_account_name); ?></strong>
                                <div class="text-muted small"><?php echo e($groupLead->sub_account_code); ?> | <?php echo e(ucfirst($groupLead->account_type)); ?> | <?php echo e($groupLead->branch_name); ?><?php echo e($groupLead->branch_code ? ' | ' . $groupLead->branch_code : ''); ?></div>
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php $__currentLoopData = $groupRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $openingDebit = max((float) $row->opening_balance, 0);
                            $openingCredit = abs(min((float) $row->opening_balance, 0));
                            $closingDebit = max((float) $row->final_balance, 0);
                            $closingCredit = abs(min((float) $row->final_balance, 0));
                            $showAsDetailRow = $hasDetailRows && filled($row->detail_account_code);
                        ?>
                        <tr>
                            <td class="<?php echo e($showAsDetailRow ? 'ps-4' : ''); ?>">
                                <div class="<?php echo e($showAsDetailRow ? 'fw-normal text-muted' : 'fw-semibold'); ?>" style="<?php echo e($showAsDetailRow ? 'font-size: 0.72rem;' : ''); ?>"><?php echo e($showAsDetailRow ? $row->detail_account_name : ($row->detail_account_name ?: $row->account_name)); ?></div>
                                <div class="text-muted small"><?php echo e($row->detail_account_code ?: $row->account_code); ?> | <?php echo e(ucfirst($row->account_type)); ?> | <?php echo e($row->branch_name); ?><?php echo e($row->branch_code ? ' | ' . $row->branch_code : ''); ?></div>
                            </td>
                            <td class="text-end"><?php echo $formatNetBalance($row->opening_balance); ?></td>
                            <td class="text-end text-danger"><?php echo e($row->debit > 0 ? $formatAmount($row->debit) : '-'); ?></td>
                            <td class="text-end text-success"><?php echo e($row->credit > 0 ? $formatAmount($row->credit) : '-'); ?></td>
                            <td class="text-end"><?php echo $formatNetBalance($row->final_balance); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">No posted journal balances found for this report date.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
            <?php if($rows->isNotEmpty()): ?>
                <tfoot class="table-light">
                    <tr>
                        <th>Grand Total</th>
                        <th class="text-end">
                            <span class="text-danger"><?php echo e($formatAmount($openingDebits)); ?> Dr</span>
                            <span class="text-muted"> / </span>
                            <span class="text-success"><?php echo e($formatAmount($openingCredits)); ?> Cr</span>
                        </th>
                        <th class="text-end text-danger"><?php echo e($formatAmount($debits)); ?></th>
                        <th class="text-end text-success"><?php echo e($formatAmount($credits)); ?></th>
                        <th class="text-end">
                            <span class="text-danger"><?php echo e($formatAmount($balanceDebits)); ?> Dr</span>
                            <span class="text-muted"> / </span>
                            <span class="text-success"><?php echo e($formatAmount($balanceCredits)); ?> Cr</span>
                        </th>
                    </tr>
                </tfoot>
            <?php endif; ?>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\physio-fit2\resources\views\account\reports\trial-balance.blade.php ENDPATH**/ ?>