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
            margin: 24px;
        }

        .header {
            margin-bottom: 20px;
        }

        .header h1 {
            margin: 0 0 6px;
            font-size: 24px;
        }

        .meta {
            color: #6b7280;
            font-size: 13px;
        }

        .summary {
            display: table;
            width: 100%;
            margin: 16px 0 22px;
        }

        .summary-row {
            display: table-row;
        }

        .summary-cell {
            display: table-cell;
            border: 1px solid #d1d5db;
            padding: 10px 12px;
            width: 25%;
        }

        .summary-label {
            display: block;
            font-size: 11px;
            text-transform: uppercase;
            color: #6b7280;
            margin-bottom: 4px;
        }

        .summary-value {
            font-size: 18px;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        th, td {
            border: 1px solid #d1d5db;
            padding: 8px;
        }

        th {
            background: #f3f4f6;
            text-align: left;
        }

        .text-end {
            text-align: right;
        }

        .negative {
            color: #b91c1c;
            font-weight: bold;
        }

        .positive {
            color: #15803d;
            font-weight: bold;
        }

        .footer-note {
            margin-top: 12px;
            font-size: 11px;
            color: #6b7280;
        }

        @media print {
            body {
                margin: 12mm;
            }
        }
    </style>
</head>
<body>
    <?php
        $balanceClass = function ($amount) {
            $numeric = (float) $amount;

            if ($numeric < 0) {
                return 'negative';
            }

            if ($numeric > 0) {
                return 'positive';
            }

            return '';
        };
        $balanceNatureClass = function ($amount) {
            $numeric = (float) $amount;

            if ($numeric < 0) {
                return 'positive';
            }

            if ($numeric > 0) {
                return 'negative';
            }

            return '';
        };
        $formatBalance = function ($amount) {
            $numeric = (float) $amount;
            $formatted = 'N' . number_format(abs($numeric), 2);

            if ($numeric === 0.0) {
                return $formatted;
            }

            return $formatted . ' ' . ($numeric < 0 ? 'Cr' : 'Dr');
        };
    ?>

    <div class="header">
        <h1>Trial Balance</h1>
        <div class="meta">As of <?php echo e(\Carbon\Carbon::parse($date)->format('F d, Y')); ?></div>
        <div class="meta">Account Type Filter: <?php echo e($accountType ? ucfirst($accountType) : 'All'); ?></div>
    </div>

    <div class="summary">
        <div class="summary-row">
            <div class="summary-cell">
                <span class="summary-label">Opening</span>
                <span class="summary-value <?php echo e($balanceNatureClass($openingDebits - $openingCredits)); ?>"><?php echo e($formatBalance($openingDebits - $openingCredits)); ?></span>
            </div>
            <div class="summary-cell">
                <span class="summary-label">Debit</span>
                <span class="summary-value <?php echo e($balanceClass($debits)); ?>">N<?php echo e(number_format($debits, 2)); ?></span>
            </div>
            <div class="summary-cell">
                <span class="summary-label">Credit</span>
                <span class="summary-value <?php echo e($balanceClass($credits)); ?>">N<?php echo e(number_format($credits, 2)); ?></span>
            </div>
            <div class="summary-cell">
                <span class="summary-label">Balance</span>
                <span class="summary-value <?php echo e($balanceNatureClass($balanceDebits - $balanceCredits)); ?>"><?php echo e($formatBalance($balanceDebits - $balanceCredits)); ?></span>
            </div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Account Code</th>
                <th>Account Name</th>
                <th>Type</th>
                <th>Branch</th>
                <th class="text-end">Opening</th>
                <th class="text-end">Debit</th>
                <th class="text-end">Credit</th>
                <th class="text-end">Balance</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($row->account_code); ?></td>
                    <td><?php echo e($row->account_name); ?></td>
                    <td><?php echo e(ucfirst($row->account_type)); ?></td>
                    <td><?php echo e($row->branch_name); ?></td>
                    <td class="text-end <?php echo e($balanceNatureClass($row->opening_balance)); ?>"><?php echo e($formatBalance($row->opening_balance)); ?></td>
                    <td class="text-end <?php echo e($balanceClass($row->debit)); ?>">N<?php echo e(number_format($row->debit, 2)); ?></td>
                    <td class="text-end <?php echo e($balanceClass($row->credit)); ?>">N<?php echo e(number_format($row->credit, 2)); ?></td>
                    <td class="text-end <?php echo e($balanceNatureClass($row->final_balance)); ?>"><?php echo e($formatBalance($row->final_balance)); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="8" class="text-end">No posted journal balances found for this report date.</td>
                </tr>
            <?php endif; ?>
        </tbody>
        <?php if($rows->isNotEmpty()): ?>
            <tfoot>
                <tr>
                    <th colspan="4">Total</th>
                    <th class="text-end <?php echo e($balanceNatureClass($openingDebits - $openingCredits)); ?>"><?php echo e($formatBalance($openingDebits - $openingCredits)); ?></th>
                    <th class="text-end <?php echo e($balanceClass($debits)); ?>">N<?php echo e(number_format($debits, 2)); ?></th>
                    <th class="text-end <?php echo e($balanceClass($credits)); ?>">N<?php echo e(number_format($credits, 2)); ?></th>
                    <th class="text-end <?php echo e($balanceNatureClass($balanceDebits - $balanceCredits)); ?>"><?php echo e($formatBalance($balanceDebits - $balanceCredits)); ?></th>
                </tr>
            </tfoot>
        <?php endif; ?>
    </table>

    <div class="footer-note">
        Generated from Physio Fit trial balance report.
    </div>

    <script>
        window.addEventListener('load', function () {
            window.print();
        });
    </script>
</body>
</html>
<?php /**PATH C:\physio-fit2\resources\views\account\reports\trial-balance-pdf.blade.php ENDPATH**/ ?>