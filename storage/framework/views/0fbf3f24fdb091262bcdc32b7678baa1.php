<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trial Balance PDF</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #1f2937;
            margin: 14px 16px;
        }

        .header {
            margin-bottom: 12px;
        }

        .header h1 {
            margin: 0 0 4px;
            font-size: 15px;
        }

        .meta {
            color: #6b7280;
            font-size: 10px;
            margin-bottom: 2px;
        }

        .summary {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }

        .summary td {
            border: 1px solid #d1d5db;
            padding: 6px 8px;
            vertical-align: top;
            width: 33.33%;
        }

        .summary-label {
            display: block;
            font-size: 8px;
            text-transform: uppercase;
            color: #6b7280;
            margin-bottom: 4px;
        }

        .summary-line {
            font-size: 10px;
            margin-bottom: 2px;
        }

        .debit {
            color: #b91c1c;
        }

        .credit {
            color: #15803d;
        }

        table.report-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9px;
            margin-bottom: 12px;
        }

        .report-table th,
        .report-table td {
            border: 1px solid #d1d5db;
            padding: 4px 5px;
            vertical-align: top;
        }

        .report-table th {
            background: #f3f4f6;
            text-align: center;
            font-size: 8px;
            text-transform: uppercase;
        }

        .text-end {
            text-align: right;
        }

        .group-row td {
            background: #f8fafc;
        }

        .detail-cell {
            padding-left: 12px !important;
        }

        .footer-note {
            font-size: 8px;
            color: #6b7280;
        }

        @media print {
            body {
                margin: 8mm;
            }
        }
    </style>
</head>
<body>
<?php
    $isConsolidated = $isConsolidated ?? (($scope ?? 'consolidated') === 'consolidated');
    $formatAmount = fn ($amount) => 'N' . number_format((float) $amount, 2);
    $formatNetBalance = function ($amount) use ($formatAmount) {
        $amount = (float) $amount;

        if ($amount > 0) {
            return '<span class="debit">' . $formatAmount($amount) . ' Dr</span>';
        }

        if ($amount < 0) {
            return '<span class="credit">' . $formatAmount(abs($amount)) . ' Cr</span>';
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

    <div class="header">
        <h1>Trial Balance</h1>
        <div class="meta">Date: <?php echo e(\Carbon\Carbon::parse($date)->format('F d, Y')); ?></div>
        <div class="meta">Scope: <?php echo e($scopeLabel ?? 'Current Scope'); ?></div>
        <div class="meta">Account Type: <?php echo e($accountType ? ucfirst($accountType) : 'All Accounts'); ?> | Status: <?php echo e($isBalanced ? 'Balanced' : 'Out of Balance'); ?></div>
    </div>

    <table class="summary">
        <tr>
            <td>
                <span class="summary-label">Opening Balance</span>
                <div class="summary-line debit">Debit: <?php echo e($formatAmount($openingDebits)); ?></div>
                <div class="summary-line credit">Credit: <?php echo e($formatAmount($openingCredits)); ?></div>
            </td>
            <td>
                <span class="summary-label">Period Movement</span>
                <div class="summary-line debit">Debit: <?php echo e($formatAmount($debits)); ?></div>
                <div class="summary-line credit">Credit: <?php echo e($formatAmount($credits)); ?></div>
            </td>
            <td>
                <span class="summary-label">Closing Balance</span>
                <div class="summary-line debit">Debit: <?php echo e($formatAmount($balanceDebits)); ?></div>
                <div class="summary-line credit">Credit: <?php echo e($formatAmount($balanceCredits)); ?></div>
            </td>
        </tr>
    </table>

    <?php if($branchSnapshots->isNotEmpty()): ?>
        <table class="report-table">
            <thead>
                <tr>
                    <th>Branch Office</th>
                    <th>Opening Balance</th>
                    <th>Movement Dr</th>
                    <th>Movement Cr</th>
                    <th>Closing Balance</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $branchSnapshots; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $snapshot): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($snapshot->branch_name); ?></td>
                        <td class="text-end"><?php echo $formatNetBalance($snapshot->opening_debit - $snapshot->opening_credit); ?></td>
                        <td class="text-end debit"><?php echo e($formatAmount($snapshot->debit)); ?></td>
                        <td class="text-end credit"><?php echo e($formatAmount($snapshot->credit)); ?></td>
                        <td class="text-end"><?php echo $formatNetBalance($snapshot->closing_debit - $snapshot->closing_credit); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    <?php endif; ?>

    <table class="report-table">
        <thead>
            <tr>
                <th>Account Name</th>
                <th>Opening Balance</th>
                <th>Dr</th>
                <th>Cr</th>
                <th>Closing Balance</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $trialGroups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $groupRows): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
                    $groupLead = $groupRows->first();
                    $hasDetailRows = $groupRows->contains(fn ($item) => filled($item->detail_account_code));
                ?>
                <?php if($groupLead->sub_account_code): ?>
                    <tr class="group-row">
                        <td colspan="5">
                            <strong><?php echo e($groupLead->sub_account_name); ?></strong><br>
                            <span class="meta"><?php echo e($groupLead->sub_account_code); ?> | <?php echo e(ucfirst($groupLead->account_type)); ?> | <?php echo e($groupLead->branch_name); ?><?php echo e($groupLead->branch_code ? ' | ' . $groupLead->branch_code : ''); ?></span>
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
                        <td class="<?php echo e($showAsDetailRow ? 'detail-cell' : ''); ?>">
                            <?php if($showAsDetailRow): ?>
                                <span style="font-size: 7px; color: #6b7280;"><?php echo e($row->detail_account_name); ?></span><br>
                            <?php else: ?>
                                <strong><?php echo e($row->detail_account_name ?: $row->account_name); ?></strong><br>
                            <?php endif; ?>
                            <span class="meta"><?php echo e($row->detail_account_code ?: $row->account_code); ?> | <?php echo e(ucfirst($row->account_type)); ?> | <?php echo e($row->branch_name); ?><?php echo e($row->branch_code ? ' | ' . $row->branch_code : ''); ?></span>
                        </td>
                        <td class="text-end"><?php echo $formatNetBalance($row->opening_balance); ?></td>
                        <td class="text-end debit"><?php echo e($row->debit > 0 ? $formatAmount($row->debit) : '-'); ?></td>
                        <td class="text-end credit"><?php echo e($row->credit > 0 ? $formatAmount($row->credit) : '-'); ?></td>
                        <td class="text-end"><?php echo $formatNetBalance($row->final_balance); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="5" class="text-end">No posted journal balances found for this report date.</td>
                </tr>
            <?php endif; ?>
        </tbody>
        <?php if($rows->isNotEmpty()): ?>
            <tfoot>
                <tr>
                    <th>Grand Total</th>
                    <th class="text-end">
                        <span class="debit"><?php echo e($formatAmount($openingDebits)); ?> Dr</span> /
                        <span class="credit"><?php echo e($formatAmount($openingCredits)); ?> Cr</span>
                    </th>
                    <th class="text-end debit"><?php echo e($formatAmount($debits)); ?></th>
                    <th class="text-end credit"><?php echo e($formatAmount($credits)); ?></th>
                    <th class="text-end">
                        <span class="debit"><?php echo e($formatAmount($balanceDebits)); ?> Dr</span> /
                        <span class="credit"><?php echo e($formatAmount($balanceCredits)); ?> Cr</span>
                    </th>
                </tr>
            </tfoot>
        <?php endif; ?>
    </table>

    <div class="footer-note">
        Generated from <?php echo e(config('app.name', 'Physio Fit')); ?> trial balance report.
    </div>

    <script>
        window.addEventListener('load', function () {
            window.print();
        });
    </script>
</body>
</html>
<?php /**PATH C:\physio-fit2\resources\views\account\reports\trial-balance-pdf.blade.php ENDPATH**/ ?>