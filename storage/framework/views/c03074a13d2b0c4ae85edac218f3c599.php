<?php $__env->startSection('title', 'Payment Receipt'); ?>

<?php
    $branchName = $payment->branch->branch_name ?? ($payment->patient->branch->branch_name ?? 'Central Office');
    $billingLabel = match ($payment->billing_category) {
        'in_ward' => 'In-Ward',
        'out_ward' => 'Out-Ward',
        'range_billing' => 'Range Billing',
        default => ucfirst(str_replace('_', ' ', (string) $payment->billing_category)),
    };
?>

<?php $__env->startPush('styles'); ?>
<style>
    .receipt-shell {
        max-width: 760px;
        margin: 0 auto 2rem;
    }

    .receipt-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .receipt-card {
        background: linear-gradient(180deg, #fffdfa 0%, #ffffff 22%);
        border: 1px solid #e7ddd2;
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 20px 45px rgba(104, 73, 28, 0.08);
    }

    .receipt-topbar {
        height: 10px;
        background: linear-gradient(90deg, #d36b24 0%, #f0b43c 45%, #198b79 100%);
    }

    .receipt-body {
        padding: 1.5rem;
    }

    .receipt-brand {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 1rem;
        padding-bottom: 1rem;
        border-bottom: 1px dashed #d9cbb9;
    }

    .receipt-logo {
        display: flex;
        align-items: center;
        gap: 0.85rem;
    }

    .receipt-logo-mark {
        width: 54px;
        height: 54px;
        border-radius: 16px;
        display: grid;
        place-items: center;
        color: #fff;
        font-size: 1.25rem;
        background: linear-gradient(135deg, #1d8f7f 0%, #d36b24 100%);
        box-shadow: 0 8px 20px rgba(29, 143, 127, 0.24);
    }

    .receipt-brand-name {
        font-size: 1.25rem;
        font-weight: 800;
        color: #173a44;
        letter-spacing: 0.04em;
        text-transform: uppercase;
    }

    .receipt-brand-subtitle,
    .receipt-meta,
    .receipt-footnote {
        color: #6d6b66;
        font-size: 0.92rem;
    }

    .receipt-status {
        text-align: right;
    }

    .receipt-status-badge {
        display: inline-block;
        padding: 0.45rem 0.8rem;
        border-radius: 999px;
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        background: #eaf8f5;
        color: #177868;
    }

    .receipt-total {
        margin: 1.3rem 0;
        padding: 1rem 1.1rem;
        border-radius: 20px;
        background: linear-gradient(135deg, #fff4df 0%, #fff8ef 100%);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .receipt-total-label {
        color: #8b5a17;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        font-weight: 700;
    }

    .receipt-total-value {
        font-size: 2rem;
        font-weight: 800;
        color: #9e4f10;
        line-height: 1;
    }

    .receipt-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.9rem;
        margin-bottom: 1rem;
    }

    .receipt-item {
        border: 1px solid #efe3d6;
        border-radius: 18px;
        padding: 0.9rem 1rem;
        background: #fff;
    }

    .receipt-item--full {
        grid-column: 1 / -1;
    }

    .receipt-label {
        display: block;
        font-size: 0.76rem;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #8c7d70;
        margin-bottom: 0.4rem;
        font-weight: 700;
    }

    .receipt-value {
        color: #21343a;
        font-size: 1rem;
        font-weight: 600;
        word-break: break-word;
    }

    .receipt-divider {
        margin: 1.2rem 0 1rem;
        border-top: 1px dashed #d9cbb9;
    }

    .receipt-footer {
        display: flex;
        justify-content: space-between;
        gap: 1rem;
        align-items: flex-end;
    }

    .receipt-footer-title {
        font-weight: 700;
        color: #173a44;
        margin-bottom: 0.2rem;
    }

    .thermal-only {
        display: none;
    }

    @media (max-width: 768px) {
        .receipt-toolbar,
        .receipt-brand,
        .receipt-footer,
        .receipt-total {
            flex-direction: column;
            align-items: flex-start;
        }

        .receipt-status {
            text-align: left;
        }

        .receipt-grid {
            grid-template-columns: 1fr;
        }
    }

    @media print {
        body {
            background: #fff !important;
        }

        .navbar,
        .sidebar,
        .footer,
        .alert,
        .receipt-toolbar,
        .page-header,
        .main-content > *:not(.receipt-shell) {
            display: none !important;
        }

        .main-content {
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        .receipt-shell {
            max-width: 78mm;
            margin: 0 auto;
        }

        .receipt-card {
            border: 0;
            border-radius: 0;
            box-shadow: none;
            background: #fff !important;
        }

        .receipt-topbar {
            height: 6px;
        }

        .receipt-body {
            padding: 0.55rem 0.35rem 0.8rem;
        }

        .receipt-brand-name {
            font-size: 1rem;
        }

        .receipt-brand-subtitle,
        .receipt-meta,
        .receipt-footnote,
        .receipt-value,
        .receipt-label {
            font-size: 0.72rem;
        }

        .receipt-logo-mark {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            font-size: 0.85rem;
            box-shadow: none;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .receipt-status-badge,
        .receipt-total,
        .receipt-topbar {
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .receipt-total {
            width: 100%;
            border-radius: 14px;
            padding: 0.55rem 0.7rem;
            gap: 0.25rem;
        }

        .receipt-total-value {
            font-size: 1.3rem;
        }

        .receipt-grid {
            grid-template-columns: 1fr;
            gap: 0.45rem;
        }

        .receipt-item {
            border-radius: 10px;
            padding: 0.45rem 0.55rem;
        }

        .thermal-only {
            display: block;
        }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="receipt-shell">
    <div class="receipt-toolbar">
        <div>
            <h1 class="mb-1"><i class="fas fa-receipt"></i> Payment Receipt</h1>
            <p class="text-muted mb-0">Receipt for payment #<?php echo e($payment->id); ?></p>
        </div>
        <button onclick="window.print()" class="btn btn-outline-secondary">
            <i class="fas fa-print"></i> Print
        </button>
    </div>

    <div class="receipt-card">
        <div class="receipt-topbar"></div>
        <div class="receipt-body">
            <div class="receipt-brand">
                <div class="receipt-logo">
                    <div class="receipt-logo-mark">
                        <i class="fas fa-heartbeat"></i>
                    </div>
                    <div>
                        <div class="receipt-brand-name">Physio Fit</div>
                        <div class="receipt-brand-subtitle">Physiotherapy Payment Receipt</div>
                        <div class="receipt-meta"><?php echo e($branchName); ?></div>
                    </div>
                </div>

                <div class="receipt-status">
                    <span class="receipt-status-badge"><?php echo e(ucfirst($payment->status)); ?></span>
                    <div class="receipt-meta mt-2">Printed <?php echo e(now()->format('M d, Y H:i')); ?></div>
                </div>
            </div>

            <div class="receipt-total">
                <div>
                    <div class="receipt-total-label">Amount Received</div>
                    <div class="receipt-meta">Payment Ref: <?php echo e($payment->payment_reference ?: 'N/A'); ?></div>
                </div>
                <div class="receipt-total-value">N<?php echo e(number_format($payment->amount, 2)); ?></div>
            </div>

            <div class="receipt-grid">
                <div class="receipt-item">
                    <span class="receipt-label">Patient</span>
                    <div class="receipt-value"><?php echo e($payment->patient->patient_name ?? 'N/A'); ?></div>
                </div>
                <div class="receipt-item">
                    <span class="receipt-label">Card Number</span>
                    <div class="receipt-value"><?php echo e($payment->patient->card_number ?? '-'); ?></div>
                </div>
                <div class="receipt-item">
                    <span class="receipt-label">Payment Method</span>
                    <div class="receipt-value"><?php echo e(ucfirst(str_replace('_', ' ', $payment->payment_type))); ?></div>
                </div>
                <div class="receipt-item">
                    <span class="receipt-label">Billing Option</span>
                    <div class="receipt-value"><?php echo e($billingLabel ?: '-'); ?></div>
                </div>
                <div class="receipt-item">
                    <span class="receipt-label">Received By</span>
                    <div class="receipt-value"><?php echo e($payment->cashier->name ?? 'N/A'); ?></div>
                </div>
                <div class="receipt-item">
                    <span class="receipt-label">Transaction Date</span>
                    <div class="receipt-value"><?php echo e($payment->created_at?->format('M d, Y H:i')); ?></div>
                </div>
                <?php if($payment->bankAccount): ?>
                    <div class="receipt-item">
                        <span class="receipt-label">Bank / POS Setup</span>
                        <div class="receipt-value"><?php echo e($payment->bankAccount->bank_name ?: $payment->bankAccount->account_name); ?></div>
                    </div>
                <?php endif; ?>
                <?php if($payment->billingRange): ?>
                    <div class="receipt-item">
                        <span class="receipt-label">Billing Range</span>
                        <div class="receipt-value"><?php echo e($payment->billingRange->range_name); ?></div>
                    </div>
                <?php endif; ?>
                <div class="receipt-item receipt-item--full">
                    <span class="receipt-label">Notes</span>
                    <div class="receipt-value"><?php echo e($payment->notes ?: '-'); ?></div>
                </div>
            </div>

            <div class="receipt-divider"></div>

            <div class="receipt-footer">
                <div>
                    <div class="receipt-footer-title">Thank You</div>
                    <div class="receipt-footnote">This receipt confirms payment received by Physio Fit.</div>
                </div>
                <div class="receipt-footnote text-md-end">
                    Receipt ID: PF-<?php echo e(str_pad((string) $payment->id, 6, '0', STR_PAD_LEFT)); ?><br>
                    <?php echo e($branchName); ?>

                </div>
            </div>

            <div class="thermal-only receipt-footnote mt-3 text-center">
                Keep this slip for verification.
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\physio-fit2\resources\views\cashier\payments\receipt.blade.php ENDPATH**/ ?>