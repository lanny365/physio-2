<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Ledger Transactions</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #1f2937;
            margin: 24px;
            font-size: 12px;
        }

        h1 {
            font-size: 24px;
            margin: 0 0 4px;
        }

        .meta {
            color: #6b7280;
            margin-bottom: 18px;
        }

        .patient-block {
            margin-bottom: 24px;
            page-break-inside: avoid;
        }

        .patient-head {
            padding: 10px 12px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 8px;
            margin-bottom: 10px;
        }

        .patient-title {
            font-size: 15px;
            font-weight: bold;
            margin-bottom: 4px;
        }

        .patient-meta {
            color: #4b5563;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }

        th,
        td {
            border: 1px solid #d1d5db;
            padding: 7px 8px;
            vertical-align: top;
            text-align: left;
        }

        th {
            background: #f3f4f6;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .text-end {
            text-align: right;
        }

        .muted {
            color: #6b7280;
            font-size: 11px;
        }

        @media print {
            body {
                margin: 12px;
            }
        }
    </style>
</head>
<body>
    <h1>Recent Time-Based Transactions</h1>
    <div class="meta">
        Filter: <?php echo e($search !== '' ? $search : 'All patients'); ?><br>
        Generated: <?php echo e($generatedAt->format('M d, Y H:i')); ?>

    </div>

    <?php $__empty_1 = true; $__currentLoopData = $patients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $patient): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <section class="patient-block">
            <div class="patient-head">
                <div class="patient-title"><?php echo e($patient->patient_name); ?></div>
                <div class="patient-meta">
                    Card No: <?php echo e($patient->card_number ?: 'No card number'); ?> |
                    Branch: <?php echo e($patient->branch->branch_name ?? 'Central Office'); ?> |
                    Type: <?php echo e(str_replace('_', '-', $patient->patient_type)); ?>

                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Date & Time</th>
                        <th>Transaction</th>
                        <th>Reference</th>
                        <th class="text-end">Deposit</th>
                        <th class="text-end">Withdrawal</th>
                        <th class="text-end">Running Balance</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_2 = true; $__currentLoopData = $patient->ledger_transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transaction): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                        <tr>
                            <td><?php echo e($transaction->transaction_at->format('M d, Y H:i')); ?></td>
                            <td>
                                <?php echo e($transaction->label); ?>

                                <div class="muted">
                                    <?php echo e($transaction->channel ? strtoupper(str_replace('_', '-', $transaction->channel)) : 'SYSTEM GENERATED'); ?>

                                </div>
                            </td>
                            <td><?php echo e($transaction->reference ?: '00.00'); ?></td>
                            <td class="text-end"><?php echo e($transaction->deposit > 0 ? number_format($transaction->deposit, 2) : '00.00'); ?></td>
                            <td class="text-end"><?php echo e($transaction->withdrawal > 0 ? number_format($transaction->withdrawal, 2) : '00.00'); ?></td>
                            <td class="text-end"><?php echo e(number_format($transaction->running_balance, 2)); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                        <tr>
                            <td colspan="6">No ledger transactions available.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p>No patients matched the selected filter.</p>
    <?php endif; ?>
</body>
</html>
<?php /**PATH C:\physio-fit2\resources\views\account\reports\patient-ledger-pdf.blade.php ENDPATH**/ ?>