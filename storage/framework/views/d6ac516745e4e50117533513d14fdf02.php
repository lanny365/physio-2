<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profit & Loss PDF</title>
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

        .negative {
            color: #b91c1c;
        }

        .positive {
            color: #15803d;
        }

        h2 {
            font-size: 16px;
            margin: 18px 0 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
            margin-bottom: 16px;
        }

        th, td {
            border: 1px solid #d1d5db;
            padding: 8px;
            vertical-align: top;
        }

        th {
            background: #f3f4f6;
            text-align: left;
        }

        .text-end {
            text-align: right;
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
    <div class="header">
        <h1>Profit & Loss</h1>
        <div class="meta">From <?php echo e(\Carbon\Carbon::parse($startDate)->format('F d, Y')); ?> to <?php echo e(\Carbon\Carbon::parse($endDate)->format('F d, Y')); ?></div>
        <div class="meta">Report Scope: <?php echo e($scopeLabel ?? 'Current Scope'); ?></div>
    </div>

    <div class="summary">
        <div class="summary-row">
            <div class="summary-cell">
                <span class="summary-label">Total Income</span>
                <span class="summary-value positive">N<?php echo e(number_format($income, 2)); ?></span>
            </div>
            <div class="summary-cell">
                <span class="summary-label">Other Income</span>
                <span class="summary-value positive">N<?php echo e(number_format($otherIncome ?? 0, 2)); ?></span>
            </div>
            <div class="summary-cell">
                <span class="summary-label">Total Expenses</span>
                <span class="summary-value negative">N<?php echo e(number_format($expenses, 2)); ?></span>
            </div>
            <div class="summary-cell">
                <span class="summary-label">Net Profit</span>
                <span class="summary-value <?php echo e($netProfit >= 0 ? 'positive' : 'negative'); ?>">
                    <?php echo e($netProfit >= 0 ? 'N' . number_format($netProfit, 2) : '-N' . number_format(abs($netProfit), 2)); ?>

                </span>
            </div>
        </div>
    </div>

    <h2>Income Breakdown</h2>
    <table>
        <thead>
            <tr>
                <th>Income Line</th>
                <th class="text-end">Total</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $incomeBreakdown; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $line): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($line->label); ?></td>
                    <td class="text-end">N<?php echo e(number_format($line->total, 2)); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="2">No income lines found in this period.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <h2>Expense Breakdown</h2>
    <table>
        <thead>
            <tr>
                <th>Expense Category</th>
                <th class="text-end">Total</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $expensesByCategory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($category->category); ?></td>
                    <td class="text-end">N<?php echo e(number_format($category->total, 2)); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="2">No expense categories found in this period.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <?php if($branchPerformance->isNotEmpty()): ?>
        <h2>Branch Performance</h2>
        <table>
            <thead>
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
                        <td><?php echo e($branch->branch_name); ?></td>
                        <td class="text-end positive">N<?php echo e(number_format($branch->income, 2)); ?></td>
                        <td class="text-end negative">N<?php echo e(number_format($branch->expenses, 2)); ?></td>
                        <td class="text-end <?php echo e($branch->net_profit >= 0 ? 'positive' : 'negative'); ?>">
                            <?php echo e($branch->net_profit >= 0 ? 'N' . number_format($branch->net_profit, 2) : '-N' . number_format(abs($branch->net_profit), 2)); ?>

                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    <?php endif; ?>

    <h2>Credit Detail</h2>
    <table>
        <thead>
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
                    <td><?php echo e($detail->line_name); ?></td>
                    <td><?php echo e($detail->description); ?></td>
                    <td class="text-end">N<?php echo e(number_format($detail->credit, 2)); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="5">No income credit details found in this period.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="footer-note">
        Generated from Physio Fit profit and loss report.
    </div>

    <script>
        window.addEventListener('load', function () {
            window.print();
        });
    </script>
</body>
</html>
<?php /**PATH C:\physio-fit2\resources\views\account\reports\profit-loss-pdf.blade.php ENDPATH**/ ?>