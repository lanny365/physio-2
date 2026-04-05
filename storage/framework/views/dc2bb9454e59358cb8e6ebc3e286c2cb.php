<?php $__env->startSection('title', 'Patient Wallet Overview'); ?>

<?php
    $pageTitle = 'Patient Wallet Overview';
    $pageSubtitle = ($balanceFilter ?? 'all') === 'negative'
        ? 'Patients currently owing or running negative wallet balances.'
        : 'Standard wallet dashboard showing patient funding position, withdrawals, and available balance.';
    $pageIcon = 'fas fa-wallet';

    $patientCollection = $patients->getCollection();
    $totalPatients = $patients->total();
    $totalDeposits = $patientCollection->sum(fn ($patient) => $patient->walletDepositedAmount());
    $totalWithdrawals = $patientCollection->sum(fn ($patient) => $patient->accruedDebitAmount());
    $totalBalance = $patientCollection->sum(fn ($patient) => $patient->walletNetBalance());
    $negativeWallets = $patientCollection->filter(fn ($patient) => $patient->walletNetBalance() < 0)->count();
?>

<?php $__env->startSection('content'); ?>
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="small text-uppercase text-muted">Patients Listed</div>
                <div class="display-6 fw-bold"><?php echo e(number_format($totalPatients)); ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="small text-uppercase text-muted">Total Deposit</div>
                <div class="display-6 fw-bold text-success">N<?php echo e(number_format($totalDeposits, 2)); ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="small text-uppercase text-muted">Total Withdrawal</div>
                <div class="display-6 fw-bold text-danger">N<?php echo e(number_format($totalWithdrawals, 2)); ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="small text-uppercase text-muted">Negative Wallets</div>
                <div class="display-6 fw-bold <?php echo e($negativeWallets > 0 ? 'text-danger' : 'text-success'); ?>"><?php echo e($negativeWallets); ?></div>
                <div class="small text-muted mt-2">Net balance: N<?php echo e(number_format($totalBalance, 2)); ?></div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
            <div>
                <h5 class="mb-1">Wallet Search</h5>
                <p class="text-muted mb-0">Search patient wallets by patient name or card number.</p>
            </div>
            <a href="<?php echo e(route('account.reports.patient-ledger')); ?>" class="btn btn-outline-primary">
                <i class="fas fa-book-open me-1"></i> Open Patient Ledger
            </a>
        </div>

        <form method="GET" action="<?php echo e(route('account.reports.patient-wallets')); ?>" class="row g-3 align-items-end">
            <div class="col-md-8">
                <label class="form-label">Search Patient</label>
                <input
                    type="text"
                    name="search"
                    class="form-control"
                    value="<?php echo e($search); ?>"
                    placeholder="Type patient name or card number"
                >
            </div>
            <div class="col-md-2">
                <label class="form-label">Balance View</label>
                <select name="balance" class="form-select">
                    <option value="all" <?php echo e(($balanceFilter ?? 'all') === 'all' ? 'selected' : ''); ?>>All Wallets</option>
                    <option value="negative" <?php echo e(($balanceFilter ?? 'all') === 'negative' ? 'selected' : ''); ?>>Negative Only</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search me-1"></i> Search
                </button>
                <a href="<?php echo e(route('account.reports.patient-wallets')); ?>" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Patient</th>
                    <th>Wallet Profile</th>
                    <th class="text-end">Deposit</th>
                    <th class="text-end">Withdrawal</th>
                    <th class="text-end">Balance</th>
                    <th>Status</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $patients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $patient): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $deposit = $patient->walletDepositedAmount();
                        $withdrawal = $patient->accruedDebitAmount();
                        $balance = $patient->walletNetBalance();
                    ?>
                    <tr>
                        <td>
                            <div class="fw-semibold"><?php echo e($patient->patient_name); ?></div>
                            <div class="text-muted small"><?php echo e($patient->card_number ?: 'No card number'); ?></div>
                        </td>
                        <td>
                            <div class="small"><span class="text-muted">Branch:</span> <?php echo e($patient->branch->branch_name ?? 'Central Office'); ?></div>
                            <div class="small"><span class="text-muted">Type:</span> <?php echo e(strtoupper(str_replace('_', '-', $patient->patient_type))); ?></div>
                            <div class="small"><span class="text-muted">Phone:</span> <?php echo e($patient->phone_number ?: '-'); ?></div>
                        </td>
                        <td class="text-end text-success fw-semibold">N<?php echo e(number_format($deposit, 2)); ?></td>
                        <td class="text-end text-danger fw-semibold">N<?php echo e(number_format($withdrawal, 2)); ?></td>
                        <td class="text-end fw-bold <?php echo e($balance < 0 ? 'text-danger' : 'text-success'); ?>">
                            <?php echo e($balance < 0 ? '-N' . number_format(abs($balance), 2) : 'N' . number_format($balance, 2)); ?>

                        </td>
                        <td>
                            <span class="badge <?php echo e($balance < 0 ? 'bg-danger' : 'bg-success'); ?>">
                                <?php echo e($balance < 0 ? 'Needs Funding' : 'Healthy Wallet'); ?>

                            </span>
                        </td>
                        <td class="text-end">
                            <a href="<?php echo e(route('account.reports.patient-ledger', ['search' => $patient->card_number ?: $patient->patient_name])); ?>" class="btn btn-sm btn-outline-dark">
                                <i class="fas fa-eye me-1"></i> View Wallet
                            </a>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-5">
                            <?php echo e(($balanceFilter ?? 'all') === 'negative' ? 'No patients are currently owing.' : 'No patients matched your search.'); ?>

                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    <?php echo e($patients->withQueryString()->links('pagination::bootstrap-5')); ?>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\physio-fit2\resources\views\accounting\reports\patient-wallet-overview.blade.php ENDPATH**/ ?>