<?php $__env->startSection('title', 'GL Setup'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .gl-history-shell {
        border: 1px solid rgba(13, 110, 253, 0.12);
        border-radius: 1.25rem;
        overflow: hidden;
        box-shadow: 0 1rem 2rem rgba(15, 23, 42, 0.08);
    }

    .gl-history-hero {
        padding: 1.2rem 1.35rem;
        background:
            radial-gradient(circle at top right, rgba(96, 165, 250, 0.2), transparent 28%),
            linear-gradient(135deg, #eff6ff 0%, #f8fafc 48%, #ffffff 100%);
        border-bottom: 1px solid rgba(148, 163, 184, 0.18);
    }

    .gl-history-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.35rem 0.75rem;
        border-radius: 999px;
        background: rgba(13, 110, 253, 0.12);
        color: #0d6efd;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
    }

    .gl-history-search-wrap {
        position: relative;
    }

    .gl-history-search-input {
        border-radius: 0.95rem;
        padding: 0.8rem 0.95rem;
    }

    .gl-history-suggestions {
        position: absolute;
        top: calc(100% + 0.45rem);
        left: 0;
        right: 0;
        z-index: 25;
        display: none;
        max-height: 18rem;
        overflow-y: auto;
        padding: 0.45rem;
        border: 1px solid rgba(148, 163, 184, 0.22);
        border-radius: 1rem;
        background: #fff;
        box-shadow: 0 1rem 2rem rgba(15, 23, 42, 0.14);
    }

    .gl-history-suggestions.is-visible {
        display: block;
    }

    .gl-history-suggestion {
        width: 100%;
        border: 0;
        background: transparent;
        border-radius: 0.85rem;
        padding: 0.7rem 0.8rem;
        text-align: left;
        transition: background-color 0.15s ease, transform 0.15s ease;
    }

    .gl-history-suggestion:hover,
    .gl-history-suggestion:focus {
        background: #eff6ff;
        transform: translateY(-1px);
    }

    .gl-history-suggestion-code {
        font-size: 0.78rem;
        font-weight: 700;
        color: #0d6efd;
        margin-bottom: 0.12rem;
    }

    .gl-history-suggestion-name {
        font-size: 0.92rem;
        font-weight: 600;
        color: #172554;
    }

    .gl-history-suggestion-meta {
        font-size: 0.76rem;
        color: #64748b;
        margin-top: 0.18rem;
    }

    .gl-history-search-hint {
        margin-top: 0.55rem;
        padding: 0.65rem 0.8rem;
        border-radius: 0.9rem;
        background: #f8fafc;
        color: #475569;
        font-size: 0.82rem;
        border: 1px solid rgba(148, 163, 184, 0.14);
    }

    .gl-history-search-hint strong {
        color: #0f172a;
    }

    .gl-history-summary-card {
        border-radius: 1rem;
        background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<?php
    $selectedBranchId = old('branch_id', auth()->user()->branch_id);
    $selectedBranch = $branches->firstWhere('id', (int) $selectedBranchId);
    $isBranchScopedUser = !auth()->user()->isSuperAdmin() && !auth()->user()->isAdmin() && auth()->user()->branch_id;
    $editingAccountId = $editGlAccount?->id;

    $accountLevelConfig = [
        'account_id' => [
            'title' => 'Account ID Setup',
            'subtitle' => 'Top-level class such as Assets = 1 or Income = 4.',
            'code_label' => 'Account ID Code',
            'code_placeholder' => '1',
            'name_placeholder' => 'Assets',
            'button' => 'Save Account ID',
            'parent_label' => null,
        ],
        'account_category' => [
            'title' => 'Account Category Setup',
            'subtitle' => 'Three-digit control category such as Current Assets = 102.',
            'code_label' => 'Category Code',
            'code_placeholder' => '102',
            'name_placeholder' => 'Current Assets',
            'button' => 'Save Account Category',
            'parent_label' => 'Parent Account ID',
        ],
        'sub_account' => [
            'title' => 'Sub Account Setup',
            'subtitle' => 'Five-digit sub account such as Cash In Vault = 10201.',
            'code_label' => 'Sub Account Code',
            'code_placeholder' => '10201',
            'name_placeholder' => 'Cash In Vault',
            'button' => 'Save Sub Account',
            'parent_label' => 'Parent Category',
        ],
        'account_detail' => [
            'title' => 'Account Detail Setup',
            'subtitle' => 'Seven-digit detail account such as Cash In Treasury = 1020101.',
            'code_label' => 'Detail Code',
            'code_placeholder' => '1020101',
            'name_placeholder' => 'Cash In Treasury',
            'button' => 'Save Account Detail',
            'parent_label' => 'Parent Sub Account',
        ],
    ];

    $accountTypeOptions = [
        'asset' => 'Asset',
        'liability' => 'Liability',
        'equity' => 'Equity',
        'income' => 'Income',
        'expense' => 'Expense',
    ];

    $accountIdTypeOptions = [
        '' => 'Select account type',
        'asset' => 'Asset',
        'liability' => 'Liability / Equity',
        'income' => 'Income',
        'expense' => 'Expense',
    ];

    $accountIdCodeMap = [];

    $dynamicAccountTypeOptions = collect([[
        'value' => '',
        'label' => 'Select account type',
        'account_type' => '',
    ]])->merge(
        $accountIdAccounts->map(fn ($accountIdAccount) => [
            'value' => (string) $accountIdAccount->account_code,
            'label' => $accountIdAccount->account_code . ' - ' . $accountIdAccount->account_name,
            'account_type' => $accountIdAccount->account_type,
        ])
    );

    $registeredAccountIdCodes = $accountIdAccounts
        ->pluck('account_code')
        ->map(fn ($code) => (string) $code)
        ->all();

    $availableAccountIdCodes = collect(range(0, 9))
        ->map(fn ($digit) => (string) $digit)
        ->reject(fn ($digit) => in_array($digit, $registeredAccountIdCodes, true))
        ->values()
        ->all();

    $accountIdCodeOptions = ['' => 'Select ID number'];
    foreach ($availableAccountIdCodes as $digit) {
        $accountIdCodeOptions[$digit] = $digit;
    }

    $hierarchyParents = [
        'account_category' => $accountIdAccounts,
        'sub_account' => $categoryAccounts,
        'account_detail' => $subAccountAccounts,
    ];

    $editableLevelAccounts = [
        'account_id' => $accountIdAccounts,
        'account_category' => $categoryAccounts,
        'sub_account' => $subAccountAccounts,
        'account_detail' => $glAccounts->filter(fn ($account) => $account->hierarchy_level === 4)->values(),
    ];

    $registeredHierarchyCodes = $glAccounts
        ->pluck('account_code')
        ->map(fn ($code) => preg_replace('/\D+/', '', (string) $code))
        ->filter()
        ->values()
        ->all();

    $historyAccountOptions = $glAccounts->where('is_active', true)->values()->map(function ($account) {
        return [
            'id' => (string) $account->id,
            'code' => (string) $account->account_code,
            'name' => (string) $account->account_name,
            'label' => (string) ($account->account_code . ' - ' . $account->account_name),
            'hierarchy' => (string) ($account->hierarchy_label ?? 'GL Account'),
            'account_type' => strtoupper((string) $account->account_type),
            'branch' => (string) ($account->branch->branch_name ?? 'Central Office'),
        ];
    })->all();
?>

<div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
    <div>
        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
            <h1 class="mb-0"><i class="fas fa-sitemap me-2"></i>GL Setup</h1>
            <span class="badge text-bg-success">4-Level Hierarchy Setup</span>
        </div>
        <p class="text-muted mb-0">Set up the chart structure in the same code order as your template: Account ID, Account Category, Sub Account, then Account Detail.</p>
    </div>
    <div class="text-muted small">
        Numeric hierarchy only: <span class="fw-semibold text-dark">1</span> /
        <span class="fw-semibold text-dark">102</span> /
        <span class="fw-semibold text-dark">10201</span> /
        <span class="fw-semibold text-dark">1020101</span>
    </div>
</div>

<?php if($editGlAccount): ?>
    <div class="alert alert-warning border-0 shadow-sm">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <div class="fw-semibold">Editing <?php echo e($editGlAccount->account_code); ?> - <?php echo e($editGlAccount->account_name); ?></div>
                <div class="small">Update the form below, or use <span class="fw-semibold">Create Another</span> to return to a fresh setup form.</div>
            </div>
            <span class="badge text-bg-dark"><?php echo e($editGlAccount->hierarchy_label); ?></span>
        </div>
    </div>
<?php endif; ?>

<?php if($errors->any()): ?>
    <div class="alert alert-danger border-0 shadow-sm">
        <div class="fw-semibold mb-1">GL setup could not be saved.</div>
        <ul class="mb-0 ps-3">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e($error); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>
<?php endif; ?>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <a href="<?php echo e(route('account.reports.account-id')); ?>" class="text-decoration-none">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="small text-uppercase text-muted mb-2">GL Setup Link</div>
                    <h5 class="mb-1 text-dark">Account ID</h5>
                    <p class="text-muted mb-0">View the class IDs used for assets, liabilities, income, and expenses.</p>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="<?php echo e(route('account.reports.account-id')); ?>" class="text-decoration-none">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="small text-uppercase text-muted mb-2">GL Setup Link</div>
                    <h5 class="mb-1 text-dark">Account Category Report</h5>
                    <p class="text-muted mb-0">Review the category and control-account structure already loaded from the template.</p>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="<?php echo e(route('account.reports.chart-of-accounts')); ?>" class="text-decoration-none">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="small text-uppercase text-muted mb-2">GL Setup Link</div>
                    <h5 class="mb-1 text-dark">Chart of Account</h5>
                    <p class="text-muted mb-0">Open the full hierarchy report showing the main and sub-account tree.</p>
                </div>
            </div>
        </a>
    </div>
</div>

<div class="card border-0 shadow-sm gl-history-shell mb-4" id="gl-account-history">
    <div class="gl-history-hero">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <span class="gl-history-badge"><i class="fas fa-clock-rotate-left"></i> GL History Finder</span>
                <h5 class="mt-3 mb-1">GL Account History</h5>
                <div class="text-muted small">Search by account name or account number, pick the exact account detail, then display posted movement for any period.</div>
            </div>
            <span class="badge text-bg-primary">Period From / Period To</span>
        </div>
    </div>
    <div class="card-body p-4">
        <form method="GET" action="<?php echo e(route('account.gl-setup.index')); ?>" class="row g-3 align-items-end mb-4">
            <?php if($editGlAccount): ?>
                <input type="hidden" name="edit_gl_account" value="<?php echo e($editGlAccount->id); ?>">
            <?php endif; ?>
            <div class="col-lg-4">
                <label class="form-label">Search By Name / Account Number</label>
                <div class="gl-history-search-wrap">
                    <input
                        type="text"
                        id="history_search"
                        name="history_search"
                        class="form-control gl-history-search-input"
                        value="<?php echo e($historyFilters['search']); ?>"
                        autocomplete="off"
                        placeholder="e.g. Cash In Vault or 10201"
                    >
                    <div id="glHistorySuggestions" class="gl-history-suggestions" aria-live="polite"></div>
                </div>
                <div id="glHistorySearchHint" class="gl-history-search-hint">Start typing any account name or account number to see account-detail suggestions.</div>
            </div>
            <div class="col-lg-4">
                <label class="form-label">GL Account</label>
                <select name="history_gl_account_id" id="history_gl_account_id" class="form-select">
                    <option value="">Select GL account</option>
                    <?php $__currentLoopData = $glAccounts->where('is_active', true); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $historyAccount): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($historyAccount->id); ?>" <?php if((string) $historyFilters['gl_account_id'] === (string) $historyAccount->id): echo 'selected'; endif; ?>>
                            <?php echo e($historyAccount->account_code); ?> - <?php echo e($historyAccount->account_name); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-lg-3">
                <label class="form-label">Period From</label>
                <input type="date" name="history_start_date" class="form-control" value="<?php echo e($historyFilters['start_date']); ?>" required>
            </div>
            <div class="col-lg-3">
                <label class="form-label">Period To</label>
                <input type="date" name="history_end_date" class="form-control" value="<?php echo e($historyFilters['end_date']); ?>" required>
            </div>
            <div class="col-lg-1 d-grid">
                <button type="submit" class="btn btn-primary h-100">
                    <i class="fas fa-filter"></i>
                </button>
            </div>
            <div class="col-12 d-flex flex-wrap gap-2">
                <a href="<?php echo e(route('account.gl-setup.index')); ?>#gl-account-history" class="btn btn-outline-secondary btn-sm">Reset History Filter</a>
            </div>
        </form>

        <?php if($selectedHistoryAccount): ?>
            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <div class="card border-0 bg-light gl-history-summary-card h-100">
                        <div class="card-body">
                            <div class="small text-uppercase text-muted mb-2">Opening Balance</div>
                            <h5 class="mb-0">N<?php echo e(number_format($historySummary['opening_balance'], 2)); ?></h5>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 bg-light gl-history-summary-card h-100">
                        <div class="card-body">
                            <div class="small text-uppercase text-muted mb-2">Period Debit</div>
                            <h5 class="mb-0 text-success">N<?php echo e(number_format($historySummary['period_debit'], 2)); ?></h5>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 bg-light gl-history-summary-card h-100">
                        <div class="card-body">
                            <div class="small text-uppercase text-muted mb-2">Period Credit</div>
                            <h5 class="mb-0 text-danger">N<?php echo e(number_format($historySummary['period_credit'], 2)); ?></h5>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 bg-light gl-history-summary-card h-100">
                        <div class="card-body">
                            <div class="small text-uppercase text-muted mb-2">Closing Balance</div>
                            <h5 class="mb-0">N<?php echo e(number_format($historySummary['closing_balance'], 2)); ?></h5>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <div class="fw-semibold"><?php echo e($selectedHistoryAccount->account_code); ?> - <?php echo e($selectedHistoryAccount->account_name); ?></div>
                    <div class="small text-muted">
                        Showing <?php echo e($historySummary['entry_count']); ?> posted entr<?php echo e($historySummary['entry_count'] === 1 ? 'y' : 'ies'); ?>

                        from <?php echo e(\Carbon\Carbon::parse($historyFilters['start_date'])->format('M d, Y')); ?>

                        to <?php echo e(\Carbon\Carbon::parse($historyFilters['end_date'])->format('M d, Y')); ?>.
                    </div>
                </div>
                <span class="badge text-bg-dark"><?php echo e(strtoupper($selectedHistoryAccount->account_type)); ?></span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Reference</th>
                            <th>Description</th>
                            <th>Branch</th>
                            <th>Posted By</th>
                            <th class="text-end">Debit</th>
                            <th class="text-end">Credit</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $historyEntries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $entry): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><?php echo e(optional($entry->entry_date)->format('M d, Y') ?: '-'); ?></td>
                                <td><?php echo e($entry->reference ?: '-'); ?></td>
                                <td><?php echo e($entry->description); ?></td>
                                <td><?php echo e($entry->branch->branch_name ?? 'Central Office'); ?></td>
                                <td><?php echo e($entry->user->name ?? 'System'); ?></td>
                                <td class="text-end text-success">N<?php echo e(number_format((float) $entry->debit, 2)); ?></td>
                                <td class="text-end text-danger">N<?php echo e(number_format((float) $entry->credit, 2)); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">No posted journal entries were found for this GL account within the selected period.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if($historyEntries->hasPages()): ?>
                <div class="mt-3">
                    <?php echo e($historyEntries->fragment('gl-account-history')->links('pagination::bootstrap-5')); ?>

                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="text-muted">Choose a GL account and period above, then click the filter button to display the account history.</div>
        <?php endif; ?>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="small text-uppercase text-muted mb-2">Level 1</div>
                <h4 class="mb-1"><?php echo e(number_format($hierarchyCounts['account_ids'])); ?></h4>
                <div class="text-muted">Account IDs</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="small text-uppercase text-muted mb-2">Level 2</div>
                <h4 class="mb-1"><?php echo e(number_format($hierarchyCounts['account_categories'])); ?></h4>
                <div class="text-muted">Account Categories</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="small text-uppercase text-muted mb-2">Level 3</div>
                <h4 class="mb-1"><?php echo e(number_format($hierarchyCounts['sub_accounts'])); ?></h4>
                <div class="text-muted">Sub Accounts</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="small text-uppercase text-muted mb-2">Level 4</div>
                <h4 class="mb-1"><?php echo e(number_format($hierarchyCounts['account_details'])); ?></h4>
                <div class="text-muted">Account Details</div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-light">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h5 class="mb-1">Setup Context</h5>
                <div class="text-muted small">Choose the branch scope once, then all new hierarchy records from this page will use it.</div>
            </div>
            <span class="badge text-bg-secondary">No branch code prefix will be added</span>
        </div>
    </div>
    <div class="card-body">
        <div class="row g-3 align-items-end">
            <div class="col-lg-4">
                <label class="form-label">Branch</label>
                <?php if($isBranchScopedUser && $selectedBranch): ?>
                    <input type="hidden" id="shared_branch_id" value="<?php echo e($selectedBranch->id); ?>">
                    <input
                        type="text"
                        class="form-control"
                        value="<?php echo e($selectedBranch->branch_name); ?> (<?php echo e(strtoupper($selectedBranch->branch_code)); ?>)"
                        readonly
                    >
                    <div class="form-text">Your GL setup entries will be saved under your branch.</div>
                <?php else: ?>
                    <select id="shared_branch_id" class="form-select">
                        <option value="">Central / No Branch</option>
                        <?php $__currentLoopData = $branches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($branch->id); ?>" <?php echo e((string) $selectedBranchId === (string) $branch->id ? 'selected' : ''); ?>>
                                <?php echo e($branch->branch_name); ?> (<?php echo e(strtoupper($branch->branch_code)); ?>)
                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                <?php endif; ?>
            </div>
            <div class="col-lg-4">
                <div class="rounded-3 border bg-white p-3 h-100">
                    <label class="form-label fw-semibold">Setup Section</label>
                    <select
                        id="gl_setup_section_selector"
                        class="form-select"
                        onchange="if(this.value){ window.location.href=this.value; this.selectedIndex=0; }"
                    >
                        <option value="">Select setup section</option>
                        <option value="#account_id-form">Account ID Setup</option>
                        <option value="#account_category-form">Account Category Setup</option>
                        <option value="#sub_account-form">Sub Account Setup</option>
                        <option value="#account_detail-form">Account Detail Setup</option>
                    </select>
                    <div class="form-text">Choose a setup section from the dropdown to open it immediately.</div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="rounded-3 border bg-light p-3 h-100">
                    <div class="small text-uppercase text-muted mb-2">Code Guide</div>
                    <div class="d-flex flex-wrap gap-2">
                        <span class="badge rounded-pill text-bg-light border">Account ID: 1</span>
                        <span class="badge rounded-pill text-bg-light border">Category: 102</span>
                        <span class="badge rounded-pill text-bg-light border">Sub Account: 10201</span>
                        <span class="badge rounded-pill text-bg-light border">Detail: 1020101</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <?php $__currentLoopData = $accountLevelConfig; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $levelKey => $config): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
            $isCurrentLevel = old('account_level') === $levelKey;
            $defaultType = $levelKey === 'account_id' ? '' : ($levelKey === 'account_category' ? 'asset' : '');
            $levelNumber = match ($levelKey) {
                'account_id' => 1,
                'account_category' => 2,
                'sub_account' => 3,
                default => 4,
            };
            $currentFormAccount = $editGlAccount && $editGlAccount->hierarchy_level === $levelNumber ? $editGlAccount : null;
            $formAction = $currentFormAccount
                ? route('account.gl-setup.update', $currentFormAccount)
                : route('account.gl-setup.store');
            $selectedParentId = old('parent_id', $currentFormAccount?->parent_id);
            $selectedAccountCode = old('account_code', $currentFormAccount?->account_code);
            $selectedAccountName = old('account_name', $currentFormAccount?->account_name);
            $selectedDescription = old('description', $currentFormAccount?->description);
            $selectedAccountType = old('account_type', $currentFormAccount?->account_type ?? $defaultType);
            $selectedAccountTypeCode = old('account_type_code', $currentFormAccount ? substr((string) $currentFormAccount->account_code, 0, 1) : '');
            $currentAccountIdCodeOptions = $accountIdCodeOptions;
            $currentEditableAccounts = $editableLevelAccounts[$levelKey] ?? collect();
            $levelLabel = 'Level ' . $levelNumber;
            if ($levelKey === 'account_id' && $currentFormAccount && !array_key_exists((string) $selectedAccountCode, $currentAccountIdCodeOptions)) {
                $currentAccountIdCodeOptions = [(string) $selectedAccountCode => (string) $selectedAccountCode] + $currentAccountIdCodeOptions;
            }
        ?>
        <div class="col-lg-6" id="<?php echo e($levelKey); ?>-form">
            <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden">
                <div class="card-header bg-white border-bottom py-3">
                    <div class="d-flex justify-content-between align-items-start gap-2 flex-wrap">
                        <div>
                            <div class="d-flex flex-wrap gap-2 mb-2">
                                <span class="badge text-bg-light border"><?php echo e($levelLabel); ?></span>
                                <span class="badge text-bg-light border">Format <?php echo e($config['code_placeholder']); ?></span>
                            </div>
                            <h5 class="mb-1"><?php echo e($config['title']); ?></h5>
                            <div class="text-muted small"><?php echo e($config['subtitle']); ?></div>
                        </div>
                        <?php if($currentFormAccount): ?>
                            <span class="badge text-bg-warning">Editing <?php echo e($currentFormAccount->account_code); ?></span>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="card-body">
                    <form action="<?php echo e($formAction); ?>" method="POST" class="row g-3 gl-setup-form" data-level="<?php echo e($levelKey); ?>">
                        <?php echo csrf_field(); ?>
                        <?php if($currentFormAccount): ?>
                            <?php echo method_field('PUT'); ?>
                        <?php endif; ?>
                        <input type="hidden" name="account_level" value="<?php echo e($levelKey); ?>">
                        <input type="hidden" name="branch_id" class="shared-branch-target" value="<?php echo e($selectedBranchId); ?>">

                        <?php if($config['parent_label']): ?>
                            <div class="col-12">
                                <label class="form-label fw-semibold"><?php echo e($config['parent_label']); ?></label>
                                <select
                                    name="parent_id"
                                    class="form-select gl-parent-select"
                                    data-type-target="<?php echo e($levelKey); ?>_type"
                                    data-code-target="<?php echo e($levelKey); ?>_code"
                                    data-help-target="<?php echo e($levelKey); ?>_help"
                                    required
                                >
                                    <option value="">Select parent</option>
                                    <?php $__currentLoopData = $hierarchyParents[$levelKey]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $parentAccount): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option
                                            value="<?php echo e($parentAccount->id); ?>"
                                            data-account-type="<?php echo e($parentAccount->account_type); ?>"
                                            data-code-prefix="<?php echo e($parentAccount->account_code); ?>"
                                            data-account-id-code="<?php echo e(substr((string) $parentAccount->account_code, 0, 1)); ?>"
                                            <?php echo e((string) $selectedParentId === (string) $parentAccount->id ? 'selected' : ''); ?>

                                        >
                                            <?php echo e($parentAccount->account_code); ?> - <?php echo e($parentAccount->account_name); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                        <?php else: ?>
                            <input type="hidden" name="parent_id" value="">
                        <?php endif; ?>

                        <div class="col-md-5">
                            <label class="form-label fw-semibold"><?php echo e($config['code_label']); ?></label>
                            <?php if($levelKey === 'account_id'): ?>
                                <select
                                    name="account_code"
                                    id="<?php echo e($levelKey); ?>_code"
                                    class="form-select"
                                    data-default-value=""
                                    required
                                >
                                    <?php $__currentLoopData = $currentAccountIdCodeOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $codeValue => $codeLabel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($codeValue); ?>" <?php echo e((string) $selectedAccountCode === (string) $codeValue ? 'selected' : ''); ?>>
                                            <?php echo e($codeLabel); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                                <div class="form-text <?php echo e(empty($availableAccountIdCodes) ? 'text-danger' : ''); ?>">
                                    <?php if(empty($availableAccountIdCodes)): ?>
                                        All single-digit Account ID numbers are already registered: <?php echo e(implode(', ', $registeredAccountIdCodes)); ?>.
                                    <?php else: ?>
                                        Available Account ID numbers: <?php echo e(implode(', ', $availableAccountIdCodes)); ?>.
                                    <?php endif; ?>
                                </div>
                            <?php else: ?>
                                <input
                                    type="text"
                                    name="account_code"
                                    id="<?php echo e($levelKey); ?>_code"
                                    class="form-control"
                                    value="<?php echo e($selectedAccountCode); ?>"
                                    placeholder="<?php echo e($config['code_placeholder']); ?>"
                                    inputmode="numeric"
                                    maxlength="<?php echo e(strlen($config['code_placeholder'])); ?>"
                                    data-code-length="<?php echo e(strlen($config['code_placeholder'])); ?>"
                                    data-level-label="<?php echo e($config['title']); ?>"
                                    data-default-value=""
                                    required
                                >
                            <?php endif; ?>
                        </div>

                        <div class="col-md-7">
                            <label class="form-label fw-semibold">Name</label>
                            <input
                                type="text"
                                name="account_name"
                                class="form-control"
                                value="<?php echo e($selectedAccountName); ?>"
                                placeholder="<?php echo e($config['name_placeholder']); ?>"
                                data-default-value=""
                                required
                            >
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Account Type</label>
                            <?php if($levelKey === 'account_id'): ?>
                                <input type="hidden" name="account_type" id="<?php echo e($levelKey); ?>_type" value="<?php echo e($selectedAccountType); ?>">
                                <div class="form-control bg-light text-muted">Automatic from account name</div>
                                <div class="form-text">You only need to choose the Account ID code and enter the name before saving.</div>
                            <?php else: ?>
                                <input
                                    type="hidden"
                                    name="account_type"
                                    id="<?php echo e($levelKey); ?>_type"
                                    value="<?php echo e($selectedAccountType); ?>"
                                    data-default-value="<?php echo e($selectedAccountType); ?>"
                                >
                                <select
                                    name="account_type_code"
                                    id="<?php echo e($levelKey); ?>_type_selector"
                                    class="form-select account-type-selector"
                                    data-hidden-target="<?php echo e($levelKey); ?>_type"
                                    data-default-value=""
                                    required
                                >
                                    <?php $__currentLoopData = $dynamicAccountTypeOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $typeOption): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php
                                            $selectedCode = $selectedAccountTypeCode;
                                            $isSelectedType = $selectedCode !== ''
                                                ? (string) $selectedCode === (string) $typeOption['value']
                                                : ($typeOption['value'] !== '' && $selectedAccountType === $typeOption['account_type']);
                                        ?>
                                        <option
                                            value="<?php echo e($typeOption['value']); ?>"
                                            data-account-type="<?php echo e($typeOption['account_type']); ?>"
                                            <?php echo e($isSelectedType ? 'selected' : ''); ?>

                                        >
                                            <?php echo e($typeOption['label']); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Description</label>
                            <input
                                type="text"
                                name="description"
                                class="form-control"
                                value="<?php echo e($selectedDescription); ?>"
                                placeholder="Optional note"
                                data-default-value=""
                            >
                        </div>

                        <div class="col-12">
                            <div class="rounded-3 border bg-light p-3 small text-muted" id="<?php echo e($levelKey); ?>_help">
                                Save this level with digits only. The code will be stored exactly as entered and matched against its parent structure.
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="border-top pt-3 mt-1 d-flex flex-column gap-3">
                                <?php if(!$currentFormAccount && $currentEditableAccounts->isNotEmpty()): ?>
                                    <div class="row g-2 align-items-end">
                                        <div class="col-md-8">
                                            <label class="form-label small text-muted mb-1">Edit Existing Record</label>
                                            <select
                                                class="form-select gl-edit-selector"
                                                data-trigger-target="<?php echo e($levelKey); ?>_edit_trigger"
                                            >
                                                <option value="">Select record to edit</option>
                                                <?php $__currentLoopData = $currentEditableAccounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $editableAccount): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <option
                                                        value="<?php echo e($editableAccount->id); ?>"
                                                        data-edit-url="<?php echo e(route('account.gl-setup.index', ['edit_gl_account' => $editableAccount->id])); ?>#<?php echo e($levelKey); ?>-form"
                                                    >
                                                        <?php echo e($editableAccount->account_code); ?> - <?php echo e($editableAccount->account_name); ?>

                                                    </option>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </select>
                                        </div>
                                        <div class="col-md-4 d-grid">
                                            <button
                                                type="button"
                                                id="<?php echo e($levelKey); ?>_edit_trigger"
                                                class="btn btn-outline-secondary gl-edit-trigger"
                                                data-edit-url=""
                                                disabled
                                            >
                                                Edit Existing
                                            </button>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <div class="d-flex justify-content-between align-items-center gap-3 flex-wrap">
                                    <span class="small text-muted">Expected format: <span class="fw-semibold text-dark"><?php echo e($config['code_placeholder']); ?></span></span>
                                    <div class="d-flex gap-2 flex-wrap">
                                        <?php if($currentFormAccount): ?>
                                            <a href="<?php echo e(route('account.gl-setup.index')); ?>#<?php echo e($levelKey); ?>-form" class="btn btn-outline-secondary">Create Another</a>
                                            <button class="btn btn-outline-danger" type="submit" form="<?php echo e($levelKey); ?>_delete_form" onclick="return confirm('Delete this GL account?')">Delete</button>
                                            <button class="btn btn-primary" type="submit">Update</button>
                                        <?php else: ?>
                                            <button class="btn btn-primary" type="submit"><?php echo e($config['button']); ?></button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                    <?php if($currentFormAccount): ?>
                        <form id="<?php echo e($levelKey); ?>_delete_form" method="POST" action="<?php echo e(route('account.gl-setup.destroy', $currentFormAccount)); ?>" class="d-none">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    (function () {
        const sharedBranchControl = document.getElementById('shared_branch_id');
        const branchTargets = document.querySelectorAll('.shared-branch-target');
        const parentSelects = document.querySelectorAll('.gl-parent-select');
        const registeredGlCodes = <?php echo json_encode($registeredHierarchyCodes, 15, 512) ?>;
        const historySearchInput = document.getElementById('history_search');
        const historyAccountSelect = document.getElementById('history_gl_account_id');
        const historyAccountOptions = <?php echo json_encode($historyAccountOptions, 15, 512) ?>;
        const historySuggestions = document.getElementById('glHistorySuggestions');
        const historySearchHint = document.getElementById('glHistorySearchHint');

        const syncBranchValue = () => {
            if (!sharedBranchControl) {
                return;
            }

            branchTargets.forEach((target) => {
                target.value = sharedBranchControl.value || '';
            });
        };

        const syncAccountTypeSelector = (selector, preferredCode = '') => {
            const hiddenTargetId = selector.dataset.hiddenTarget || '';
            const hiddenTarget = document.getElementById(hiddenTargetId);
            if (!hiddenTarget) {
                return;
            }

            if (preferredCode) {
                const preferredOption = Array.from(selector.options).find((option) => option.value === preferredCode);
                if (preferredOption) {
                    selector.value = preferredCode;
                }
            }

            const selected = selector.options[selector.selectedIndex];
            hiddenTarget.value = selected?.dataset?.accountType || '';
        };

        const syncParentType = (select) => {
            const typeTargetId = select.dataset.typeTarget;
            if (!typeTargetId) {
                return;
            }

            const typeTarget = document.getElementById(typeTargetId);
            if (!typeTarget) {
                return;
            }

            const selected = select.options[select.selectedIndex];
            const accountType = selected?.dataset?.accountType;
            if (!accountType) {
                return;
            }
            if (typeTarget.type === 'hidden') {
                const typeSelector = document.getElementById(typeTargetId + '_selector');
                if (typeSelector) {
                    syncAccountTypeSelector(typeSelector, selected?.dataset?.accountIdCode || '');
                    return;
                }
            }

            typeTarget.value = accountType;
        };

        const getNextAvailableCode = (prefix, codeLength, currentValue = '') => {
            if (!prefix || !codeLength) {
                return '';
            }

            const normalizedCurrentValue = (currentValue || '').replace(/\D/g, '');
            if (normalizedCurrentValue.length === codeLength && normalizedCurrentValue.startsWith(prefix)) {
                return normalizedCurrentValue;
            }

            const suffixLength = Math.max(codeLength - prefix.length, 0);
            if (suffixLength === 0) {
                return prefix;
            }

            const existingSuffixes = registeredGlCodes
                .filter((code) => code.length === codeLength && code.startsWith(prefix))
                .map((code) => Number.parseInt(code.slice(prefix.length), 10))
                .filter((value) => Number.isFinite(value) && value > 0);

            const usedSuffixes = new Set(existingSuffixes);
            const maxSuffix = Math.pow(10, suffixLength) - 1;

            for (let candidate = 1; candidate <= maxSuffix; candidate += 1) {
                if (!usedSuffixes.has(candidate)) {
                    return prefix + String(candidate).padStart(suffixLength, '0');
                }
            }

            return prefix + '9'.repeat(suffixLength);
        };

        const syncParentCodeRule = (select) => {
            const codeTarget = document.getElementById(select.dataset.codeTarget || '');
            const helpTarget = document.getElementById(select.dataset.helpTarget || '');
            if (!codeTarget || !helpTarget) {
                return;
            }

            const selected = select.options[select.selectedIndex];
            const prefix = selected?.dataset?.codePrefix || '';
            const codeLength = Number(codeTarget.dataset.codeLength || 0);
            const levelLabel = codeTarget.dataset.levelLabel || 'Code';
            const nextAvailableCode = getNextAvailableCode(prefix, codeLength, codeTarget.value || '');

            if (!prefix || !codeLength) {
                helpTarget.textContent = 'Save this level with digits only. The code will be stored exactly as entered and matched against its parent structure.';
                return;
            }

            const suffixLength = Math.max(codeLength - prefix.length, 0);
            const example = suffixLength > 0
                ? prefix + '0'.repeat(Math.max(suffixLength, 0))
                : prefix;

            codeTarget.placeholder = example;
            helpTarget.textContent = levelLabel + ' must be ' + codeLength + ' digits and begin with ' + prefix + '. Next available code: ' + nextAvailableCode + '.';

            const currentValue = (codeTarget.value || '').replace(/\D/g, '');
            if (!currentValue || !currentValue.startsWith(prefix)) {
                codeTarget.value = nextAvailableCode;
            } else {
                const mergedValue = currentValue.length < codeLength
                    ? currentValue + '0'.repeat(codeLength - currentValue.length)
                    : currentValue;

                codeTarget.value = mergedValue.slice(0, codeLength);
            }
        };

        const enforceCodeInputRule = (input) => {
            const codeLength = Number(input.dataset.codeLength || 0);
            let value = (input.value || '').replace(/\D/g, '');

            const parentSelect = input
                .closest('form')
                ?.querySelector('.gl-parent-select');
            const parentPrefix = parentSelect?.options[parentSelect.selectedIndex]?.dataset?.codePrefix || '';

            if (parentPrefix) {
                if (!value.startsWith(parentPrefix)) {
                    value = parentPrefix + value.replace(new RegExp('^' + parentPrefix), '');
                }

                if (value.length < parentPrefix.length) {
                    value = parentPrefix;
                }
            }

            if (codeLength > 0) {
                value = value.slice(0, codeLength);
            }

            input.value = value;
        };

        document.querySelectorAll('input[name="account_code"]').forEach((input) => {
            input.addEventListener('input', () => enforceCodeInputRule(input));
            enforceCodeInputRule(input);
        });

        document.querySelectorAll('.account-type-selector').forEach((select) => {
            select.addEventListener('change', () => syncAccountTypeSelector(select));
            syncAccountTypeSelector(select, select.value || '');
        });

        document.querySelectorAll('.gl-edit-selector').forEach((select) => {
            const trigger = document.getElementById(select.dataset.triggerTarget || '');
            if (!trigger) {
                return;
            }

            const syncEditTrigger = () => {
                const selected = select.options[select.selectedIndex];
                const editUrl = selected?.dataset?.editUrl || '';
                trigger.dataset.editUrl = editUrl;
                trigger.disabled = !editUrl;
            };

            select.addEventListener('change', syncEditTrigger);
            syncEditTrigger();
        });

        document.querySelectorAll('.gl-edit-trigger').forEach((button) => {
            button.addEventListener('click', () => {
                const editUrl = button.dataset.editUrl || '';
                if (editUrl) {
                    window.location.href = editUrl;
                }
            });
        });

        const clearGlForm = (form) => {
            form.querySelectorAll('input[type="text"], input[type="number"], textarea').forEach((input) => {
                input.value = input.dataset.defaultValue || '';
            });

            form.querySelectorAll('select').forEach((select) => {
                const defaultValue = select.dataset.defaultValue || '';
                const optionToSelect = Array.from(select.options).find((option) => option.value === defaultValue)
                    || select.options[0];

                if (optionToSelect) {
                    select.value = optionToSelect.value;
                }
            });

            form.querySelectorAll('.gl-parent-select').forEach((select) => {
                syncParentType(select);
                syncParentCodeRule(select);
            });

            form.querySelectorAll('.account-type-selector').forEach((select) => {
                syncAccountTypeSelector(select, select.value || '');
            });

            form.querySelectorAll('input[name="account_code"]').forEach((input) => {
                enforceCodeInputRule(input);
            });
        };

        document.querySelectorAll('.gl-setup-form').forEach((form) => {
            form.querySelector('.gl-reset-form')?.addEventListener('click', () => clearGlForm(form));
        });

        const findHistoryAccount = (value) => {
            const search = (value || '').trim().toLowerCase();

            if (!search) {
                return null;
            }

            return historyAccountOptions.find((account) =>
                account.label.toLowerCase() === search
                || account.code.toLowerCase() === search
                || account.name.toLowerCase() === search
            ) || historyAccountOptions.find((account) =>
                account.label.toLowerCase().includes(search)
                || account.code.toLowerCase().includes(search)
                || account.name.toLowerCase().includes(search)
            ) || null;
        };

        const findHistoryMatches = (value) => {
            const search = (value || '').trim().toLowerCase();

            if (!search) {
                return [];
            }

            return historyAccountOptions.filter((account) =>
                account.label.toLowerCase().includes(search)
                || account.code.toLowerCase().includes(search)
                || account.name.toLowerCase().includes(search)
            ).slice(0, 8);
        };

        const updateHistoryHint = (account) => {
            if (!historySearchHint) {
                return;
            }

            if (!account) {
                historySearchHint.innerHTML = 'Start typing any account name or account number to see account-detail suggestions.';
                return;
            }

            historySearchHint.innerHTML = `<strong>${account.code} - ${account.name}</strong><br>${account.hierarchy} • ${account.account_type} • ${account.branch}`;
        };

        const hideHistorySuggestions = () => {
            if (!historySuggestions) {
                return;
            }

            historySuggestions.classList.remove('is-visible');
            historySuggestions.innerHTML = '';
        };

        const applyHistorySelection = (account, { syncInput = true } = {}) => {
            if (!account || !historyAccountSelect) {
                return;
            }

            historyAccountSelect.value = account.id;
            if (syncInput && historySearchInput) {
                historySearchInput.value = account.label;
            }

            updateHistoryHint(account);
            hideHistorySuggestions();
        };

        const renderHistorySuggestions = (matches) => {
            if (!historySuggestions) {
                return;
            }

            if (!matches.length) {
                historySuggestions.innerHTML = '<div class="px-3 py-2 text-muted small">No account detail matches this search.</div>';
                historySuggestions.classList.add('is-visible');
                updateHistoryHint(null);
                return;
            }

            historySuggestions.innerHTML = matches.map((account) => `
                <button type="button" class="gl-history-suggestion" data-account-id="${account.id}">
                    <div class="gl-history-suggestion-code">${account.code}</div>
                    <div class="gl-history-suggestion-name">${account.name}</div>
                    <div class="gl-history-suggestion-meta">${account.hierarchy} • ${account.account_type} • ${account.branch}</div>
                </button>
            `).join('');

            historySuggestions.classList.add('is-visible');

            historySuggestions.querySelectorAll('.gl-history-suggestion').forEach((button) => {
                button.addEventListener('click', () => {
                    const account = historyAccountOptions.find((item) => item.id === button.dataset.accountId);
                    applyHistorySelection(account);
                });
            });
        };

        const syncHistorySelectionFromSearch = () => {
            if (!historySearchInput || !historyAccountSelect) {
                return;
            }

            const searchValue = historySearchInput.value;
            const matchedAccount = findHistoryAccount(searchValue);

            historyAccountSelect.value = matchedAccount?.id || '';
            updateHistoryHint(matchedAccount);

            if (!searchValue.trim()) {
                hideHistorySuggestions();
                return;
            }

            renderHistorySuggestions(findHistoryMatches(searchValue));
        };

        const syncHistorySearchFromSelection = () => {
            if (!historySearchInput || !historyAccountSelect || !historyAccountSelect.value) {
                return;
            }

            const selectedOption = historyAccountSelect.options[historyAccountSelect.selectedIndex];
            if (selectedOption) {
                historySearchInput.value = selectedOption.textContent.trim();
            }

            const matchedAccount = historyAccountOptions.find((account) => account.id === historyAccountSelect.value);
            updateHistoryHint(matchedAccount || null);
            hideHistorySuggestions();
        };

        historySearchInput?.addEventListener('input', syncHistorySelectionFromSearch);
        historySearchInput?.addEventListener('change', syncHistorySelectionFromSearch);
        historySearchInput?.addEventListener('focus', syncHistorySelectionFromSearch);
        historyAccountSelect?.addEventListener('change', syncHistorySearchFromSelection);
        syncHistorySelectionFromSearch();

        document.addEventListener('click', (event) => {
            if (!historySuggestions || !historySearchInput) {
                return;
            }

            if (historySuggestions.contains(event.target) || historySearchInput.contains(event.target)) {
                return;
            }

            hideHistorySuggestions();
        });

        sharedBranchControl?.addEventListener('change', syncBranchValue);
        syncBranchValue();

        parentSelects.forEach((select) => {
            select.addEventListener('change', () => syncParentType(select));
            select.addEventListener('change', () => syncParentCodeRule(select));
            syncParentType(select);
            syncParentCodeRule(select);
        });
    })();
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\physio-fit2\resources\views\accounting\gl-accounts\index.blade.php ENDPATH**/ ?>