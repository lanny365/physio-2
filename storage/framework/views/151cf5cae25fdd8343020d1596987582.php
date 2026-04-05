<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chart of Account PDF</title>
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
            line-height: 1.5;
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
            width: 16.66%;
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

        .section-title {
            margin: 22px 0 10px;
            font-size: 16px;
            font-weight: bold;
        }

        .control-box {
            border: 1px solid #d1d5db;
            background: #f9fafb;
            padding: 8px 10px;
            margin: 12px 0 8px;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
            margin-bottom: 12px;
        }

        th, td {
            border: 1px solid #d1d5db;
            padding: 7px;
            vertical-align: top;
        }

        th {
            background: #f3f4f6;
            text-align: left;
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
        <h1>Chart of Account</h1>
        <div class="meta">
            Search Filter: <?php echo e($search !== '' ? $search : 'All accounts'); ?><br>
            Account ID: <?php echo e($accountClass !== '' ? $accountClass : 'All account IDs'); ?><br>
            Generated At: <?php echo e($generatedAt->format('M d, Y H:i')); ?>

        </div>
    </div>

    <div class="summary">
        <div class="summary-row">
            <div class="summary-cell">
                <span class="summary-label">Total Accounts</span>
                <span class="summary-value"><?php echo e(number_format($totals['all'])); ?></span>
            </div>
            <div class="summary-cell">
                <span class="summary-label">Active Accounts</span>
                <span class="summary-value"><?php echo e(number_format($totals['active'])); ?></span>
            </div>
            <div class="summary-cell">
                <span class="summary-label">Main Accounts</span>
                <span class="summary-value"><?php echo e(number_format($totals['main'])); ?></span>
            </div>
            <div class="summary-cell">
                <span class="summary-label">Sub Accounts</span>
                <span class="summary-value"><?php echo e(number_format($totals['sub'])); ?></span>
            </div>
            <div class="summary-cell">
                <span class="summary-label">Branch Accounts</span>
                <span class="summary-value"><?php echo e(number_format($totals['branch'])); ?></span>
            </div>
            <div class="summary-cell">
                <span class="summary-label">Central Accounts</span>
                <span class="summary-value"><?php echo e(number_format($totals['central'])); ?></span>
            </div>
        </div>
    </div>

    <?php $__empty_1 = true; $__currentLoopData = $groupedAccounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type => $accounts): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="section-title">Account ID <?php echo e($type); ?> - <?php echo e(collect($accounts)->flatten(1)->first()?->report_account_id_label); ?></div>

        <?php $__currentLoopData = $accounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $controlAccounts): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $controlMeta = $controlAccounts->first();
            ?>
            <div class="control-box">
                <?php echo e($controlMeta->report_control_code); ?> - <?php echo e($controlMeta->report_control_label); ?>

                (<?php echo e(number_format($controlAccounts->count())); ?> accounts)
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Name</th>
                        <th>Hierarchy</th>
                        <th>Parent</th>
                        <th>Account ID / Control</th>
                        <th>Type</th>
                        <th>Branch</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $controlAccounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $account): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($account->account_code); ?></td>
                            <td><?php echo e($account->account_name); ?></td>
                            <td><?php echo e($account->hierarchy_label); ?></td>
                            <td><?php echo e($account->parent ? ($account->parent->account_code . ' - ' . $account->parent->account_name) : 'Top Level'); ?></td>
                            <td><?php echo e($account->report_account_id_code); ?> - <?php echo e($account->report_account_id_label); ?> / <?php echo e($account->report_control_code); ?> - <?php echo e($account->report_control_label); ?></td>
                            <td><?php echo e(ucfirst(str_replace('_', ' ', $account->account_type))); ?></td>
                            <td><?php echo e($account->branch->branch_name ?? 'Central Office'); ?></td>
                            <td><?php echo e($account->is_active ? 'Active' : 'Inactive'); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="footer-note">No GL accounts found for this filter.</div>
    <?php endif; ?>

    <div class="footer-note">Use the browser print dialog to save this page as PDF if needed.</div>

    <script>
        window.print();
    </script>
</body>
</html>
<?php /**PATH C:\physio-fit2\resources\views\account\reports\chart-of-accounts-pdf.blade.php ENDPATH**/ ?>