<?php $__env->startSection('title', 'Patient Ledger'); ?>

<?php
    $patientCollection = $patients->getCollection();
    $totalPatients = $patients->total();
    $totalAccruedDebit = $patientCollection->sum(fn ($patient) => $patient->ledger_summary->accrued_debit);
    $totalDeposits = $patientCollection->sum(fn ($patient) => $patient->ledger_summary->total_paid);
    $negativeBalances = $patientCollection->filter(fn ($patient) => $patient->ledger_summary->balance < 0)->count();
?>

<?php $__env->startPush('styles'); ?>
<style>
    .ledger-shell {
        display: grid;
        gap: 1.5rem;
    }

    .ledger-summary-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 1rem;
    }

    .ledger-summary-card {
        border: 1px solid #e5ebf2;
        border-radius: 1.25rem;
        background: linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
        padding: 1.1rem 1.15rem;
        box-shadow: 0 16px 32px rgba(29, 54, 84, 0.05);
    }

    .ledger-summary-label {
        color: #6f7f92;
        font-size: 0.76rem;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        margin-bottom: 0.35rem;
    }

    .ledger-summary-value {
        color: #1d3046;
        font-size: 1.8rem;
        font-weight: 900;
        line-height: 1.1;
    }

    .ledger-summary-value.negative {
        color: #c2410c;
    }

    .ledger-summary-value.positive {
        color: #15803d;
    }

    .ledger-filter-card {
        border: 1px solid #e4ebf3;
        border-radius: 1.25rem;
        background:
            radial-gradient(circle at top right, rgba(59, 130, 246, 0.08), transparent 26%),
            linear-gradient(180deg, #fbfdff 0%, #ffffff 100%);
        padding: 1.35rem;
        box-shadow: 0 18px 36px rgba(15, 23, 42, 0.05);
    }

    .ledger-record {
        border: 1px solid #dfe8f2;
        border-radius: 1.5rem;
        overflow: hidden;
        background: #fff;
        box-shadow: 0 20px 42px rgba(15, 23, 42, 0.06);
    }

    .ledger-record-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        padding: 1.3rem 1.45rem;
        background:
            linear-gradient(135deg, #17324a 0%, #204765 52%, #24577a 100%);
        color: #fff;
    }

    .ledger-record-title {
        font-size: 1.15rem;
        font-weight: 900;
        line-height: 1.2;
    }

    .ledger-record-meta {
        color: rgba(255, 255, 255, 0.8);
        font-size: 0.86rem;
        margin-top: 0.28rem;
    }

    .ledger-record-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 0.55rem;
        justify-content: flex-end;
    }

    .ledger-chip {
        display: inline-flex;
        align-items: center;
        padding: 0.45rem 0.85rem;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.14);
        color: #fff;
        font-size: 0.76rem;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        backdrop-filter: blur(8px);
    }

    .ledger-record-body {
        padding: 1.35rem;
        display: grid;
        gap: 1.2rem;
    }

    .ledger-metrics-grid {
        display: grid;
        grid-template-columns: repeat(6, minmax(0, 1fr));
        gap: 0.9rem;
    }

    .ledger-metric-card {
        border: 1px solid #e6edf5;
        border-radius: 1rem;
        background: linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
        padding: 0.95rem;
    }

    .ledger-metric-label {
        color: #728195;
        font-size: 0.68rem;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        margin-bottom: 0.32rem;
    }

    .ledger-metric-value {
        color: #1e3349;
        font-size: 1rem;
        font-weight: 900;
        line-height: 1.15;
    }

    .ledger-metric-value.negative {
        color: #c2410c;
    }

    .ledger-metric-value.positive {
        color: #15803d;
    }

    .ledger-detail-grid {
        display: grid;
        grid-template-columns: 320px minmax(0, 1fr);
        gap: 1rem;
        align-items: start;
    }

    .ledger-profile-card,
    .ledger-entries-card {
        border: 1px solid #e7edf5;
        border-radius: 1.2rem;
        background: #fff;
        padding: 1.1rem;
    }

    .ledger-section-title {
        color: #23374d;
        font-size: 0.84rem;
        font-weight: 900;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        margin-bottom: 0.95rem;
    }

    .ledger-profile-grid {
        display: grid;
        gap: 0.7rem;
    }

    .ledger-profile-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 0.75rem;
        padding: 0.8rem 0.85rem;
        border: 1px solid #edf2f7;
        border-radius: 0.95rem;
        background: linear-gradient(180deg, #ffffff 0%, #fbfdff 100%);
    }

    .ledger-profile-label {
        color: #738296;
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }

    .ledger-profile-value {
        color: #1f3449;
        font-size: 0.9rem;
        font-weight: 800;
        text-align: right;
    }

    .ledger-profile-value.missing {
        color: #b91c1c;
    }

    .ledger-profile-value.ready {
        color: #15803d;
    }

    .ledger-entries-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 0.75rem;
        flex-wrap: wrap;
        margin-bottom: 0.95rem;
    }

    .ledger-entries-count {
        display: inline-flex;
        align-items: center;
        padding: 0.45rem 0.8rem;
        border-radius: 999px;
        background: #eef4ff;
        color: #1d4ed8;
        font-size: 0.76rem;
        font-weight: 800;
    }

    .ledger-entries-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .ledger-entries-table thead th {
        background: #f4f7fb;
        color: #5d6f85;
        font-size: 0.7rem;
        font-weight: 900;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        padding: 0.85rem 0.9rem;
        white-space: nowrap;
    }

    .ledger-entries-table thead th:first-child {
        border-top-left-radius: 0.9rem;
    }

    .ledger-entries-table thead th:last-child {
        border-top-right-radius: 0.9rem;
    }

    .ledger-entries-table tbody td {
        padding: 0.9rem;
        border-bottom: 1px solid #edf2f7;
        vertical-align: top;
        color: #22364d;
        font-size: 0.9rem;
    }

    .ledger-entries-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .ledger-channel {
        color: #718196;
        font-size: 0.74rem;
        font-weight: 700;
        margin-top: 0.18rem;
    }

    .ledger-empty-state {
        border: 1px dashed #d5e0eb;
        border-radius: 1.15rem;
        background: linear-gradient(180deg, #fbfdff 0%, #ffffff 100%);
        padding: 2.2rem 1.25rem;
        text-align: center;
        color: #64748b;
    }

    @media (max-width: 1400px) {
        .ledger-metrics-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 1100px) {
        .ledger-summary-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .ledger-detail-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        .ledger-summary-grid,
        .ledger-metrics-grid {
            grid-template-columns: 1fr;
        }

        .ledger-record-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .ledger-record-tags {
            justify-content: flex-start;
        }

        .ledger-profile-row {
            flex-direction: column;
            align-items: flex-start;
        }

        .ledger-profile-value {
            text-align: left;
        }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="ledger-shell">
    <div class="ledger-summary-grid">
        <div class="ledger-summary-card">
            <div class="ledger-summary-label">Patients Listed</div>
            <div class="ledger-summary-value"><?php echo e(number_format($totalPatients)); ?></div>
        </div>
        <div class="ledger-summary-card">
            <div class="ledger-summary-label">Accrued Debit</div>
            <div class="ledger-summary-value negative">N<?php echo e(number_format($totalAccruedDebit, 2)); ?></div>
        </div>
        <div class="ledger-summary-card">
            <div class="ledger-summary-label">Total Deposits</div>
            <div class="ledger-summary-value positive">N<?php echo e(number_format($totalDeposits, 2)); ?></div>
        </div>
        <div class="ledger-summary-card">
            <div class="ledger-summary-label">Negative Balances</div>
            <div class="ledger-summary-value <?php echo e($negativeBalances > 0 ? 'negative' : 'positive'); ?>"><?php echo e(number_format($negativeBalances)); ?></div>
        </div>
    </div>

    <div class="ledger-filter-card">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
            <div>
                <h4 class="mb-1">Patient Ledger</h4>
                <p class="text-muted mb-0">Review patient billing position, debit buildup, deposits, and time-based entries in one place.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="<?php echo e(route('account.reports.patient-ledger.export.excel', ['search' => $search])); ?>" class="btn btn-outline-success">
                    <i class="fas fa-file-excel me-1"></i> Export Excel
                </a>
                <a href="<?php echo e(route('account.reports.patient-ledger.export.pdf', ['search' => $search])); ?>" class="btn btn-outline-danger">
                    <i class="fas fa-file-pdf me-1"></i> Export PDF
                </a>
                <a href="<?php echo e(route('account.reports.patient-wallets')); ?>" class="btn btn-outline-primary">
                    <i class="fas fa-wallet me-1"></i> Open Patient Wallets
                </a>
            </div>
        </div>

        <form method="GET" action="<?php echo e(route('account.reports.patient-ledger')); ?>" class="row g-3 align-items-end">
            <div class="col-lg-8">
                <label class="form-label">Search Patient</label>
                <input
                    type="text"
                    name="search"
                    class="form-control"
                    value="<?php echo e($search); ?>"
                    placeholder="Type patient name or card number"
                >
            </div>
            <div class="col-lg-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search me-1"></i> Search
                </button>
                <a href="<?php echo e(route('account.reports.patient-ledger')); ?>" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>

    <?php $__empty_1 = true; $__currentLoopData = $patients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $patient): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <?php ($ledger = $patient->ledger_summary); ?>
        <section class="ledger-record">
            <div class="ledger-record-header">
                <div>
                    <div class="ledger-record-title"><?php echo e($patient->patient_name); ?></div>
                    <div class="ledger-record-meta">
                        Card No: <?php echo e($patient->card_number ?: 'No card number'); ?>

                        <?php if($ledger->start_date): ?>
                            | Ledger Start: <?php echo e($ledger->start_date->format('M d, Y')); ?>

                        <?php endif; ?>
                        | Last Payment: <?php echo e($ledger->last_payment_at ? $ledger->last_payment_at->format('M d, Y H:i') : 'No payment yet'); ?>

                    </div>
                </div>

                <div class="ledger-record-tags">
                    <span class="ledger-chip"><?php echo e(str_replace('_', '-', $patient->patient_type)); ?></span>
                    <span class="ledger-chip"><?php echo e($patient->branch->branch_name ?? 'Central Office'); ?></span>
                </div>
            </div>

            <div class="ledger-record-body">
                <div class="ledger-metrics-grid">
                    <div class="ledger-metric-card">
                        <div class="ledger-metric-label">Configured</div>
                        <div class="ledger-metric-value">N<?php echo e(number_format($ledger->configured_amount, 2)); ?></div>
                    </div>
                    <div class="ledger-metric-card">
                        <div class="ledger-metric-label">Daily Debit</div>
                        <div class="ledger-metric-value negative">N<?php echo e(number_format($ledger->daily_debit, 2)); ?></div>
                    </div>
                    <div class="ledger-metric-card">
                        <div class="ledger-metric-label">Daily Credit</div>
                        <div class="ledger-metric-value positive">N<?php echo e(number_format($ledger->daily_credit, 2)); ?></div>
                    </div>
                    <div class="ledger-metric-card">
                        <div class="ledger-metric-label">Accrued Debit</div>
                        <div class="ledger-metric-value negative">N<?php echo e(number_format($ledger->accrued_debit, 2)); ?></div>
                    </div>
                    <div class="ledger-metric-card">
                        <div class="ledger-metric-label">Deposits</div>
                        <div class="ledger-metric-value positive">N<?php echo e(number_format($ledger->total_paid, 2)); ?></div>
                    </div>
                    <div class="ledger-metric-card">
                        <div class="ledger-metric-label">Wallet Balance</div>
                        <div class="ledger-metric-value <?php echo e($ledger->balance < 0 ? 'negative' : 'positive'); ?>">
                            <?php echo e($ledger->balance < 0 ? '-N' . number_format(abs($ledger->balance), 2) : 'N' . number_format($ledger->balance, 2)); ?>

                        </div>
                    </div>
                </div>

                <div class="ledger-detail-grid">
                    <aside class="ledger-profile-card">
                        <div class="ledger-section-title">Ledger Profile</div>
                        <div class="ledger-profile-grid">
                            <div class="ledger-profile-row">
                                <div class="ledger-profile-label">Billing Cycle</div>
                                <div class="ledger-profile-value"><?php echo e($ledger->billing_cycle_days); ?> day(s)</div>
                            </div>
                            <div class="ledger-profile-row">
                                <div class="ledger-profile-label">Days On Ledger</div>
                                <div class="ledger-profile-value"><?php echo e(number_format($ledger->days_on_ledger)); ?></div>
                            </div>
                            <div class="ledger-profile-row">
                                <div class="ledger-profile-label">Start Date</div>
                                <div class="ledger-profile-value"><?php echo e($ledger->start_date ? $ledger->start_date->format('M d, Y') : 'N/A'); ?></div>
                            </div>
                            <div class="ledger-profile-row">
                                <div class="ledger-profile-label">Pricing Status</div>
                                <div class="ledger-profile-value <?php echo e($ledger->pricing_found ? 'ready' : 'missing'); ?>">
                                    <?php echo e($ledger->pricing_found ? 'Configured' : 'Missing'); ?>

                                </div>
                            </div>
                            <div class="ledger-profile-row">
                                <div class="ledger-profile-label">Entries</div>
                                <div class="ledger-profile-value"><?php echo e($patient->ledger_transaction_count); ?></div>
                            </div>
                        </div>
                    </aside>

                    <div class="ledger-entries-card">
                        <div class="ledger-entries-head">
                            <div class="ledger-section-title mb-0">Recent Time-Based Transactions</div>
                            <span class="ledger-entries-count">Showing <?php echo e($patient->ledger_transactions->count()); ?> of <?php echo e($patient->ledger_transaction_count); ?></span>
                        </div>

                        <table class="ledger-entries-table">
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
                                            <div class="fw-semibold"><?php echo e($transaction->label); ?></div>
                                            <div class="ledger-channel">
                                                <?php echo e($transaction->channel ? strtoupper(str_replace('_', '-', $transaction->channel)) : 'SYSTEM GENERATED'); ?>

                                            </div>
                                        </td>
                                        <td><?php echo e($transaction->reference ?: '00.00'); ?></td>
                                        <td class="text-end text-success">
                                            <?php echo e($transaction->deposit > 0 ? 'N' . number_format($transaction->deposit, 2) : '00.00'); ?>

                                        </td>
                                        <td class="text-end text-danger">
                                            <?php echo e($transaction->withdrawal > 0 ? 'N' . number_format($transaction->withdrawal, 2) : '00.00'); ?>

                                        </td>
                                        <td class="text-end fw-semibold <?php echo e($transaction->running_balance < 0 ? 'text-danger' : 'text-success'); ?>">
                                            <?php echo e($transaction->running_balance < 0 ? '-N' . number_format(abs($transaction->running_balance), 2) : 'N' . number_format($transaction->running_balance, 2)); ?>

                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                                    <tr>
                                        <td colspan="6">
                                            <div class="ledger-empty-state">No ledger transactions available.</div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="ledger-empty-state">
            No patients matched your search.
        </div>
    <?php endif; ?>

    <div>
        <?php echo e($patients->withQueryString()->links('pagination::bootstrap-5')); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\physio-fit2\resources\views\accounting\reports\patient-ledger.blade.php ENDPATH**/ ?>