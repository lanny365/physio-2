<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Carbon\CarbonPeriod;
use App\Models\Budget;
use App\Models\ClientPricing;
use App\Models\JournalEntry;
use App\Models\Expense;
use App\Models\GlAccount;
use App\Models\Branch;
use App\Models\Patient;
use App\Models\Payment;
use App\Models\PatientWalletTransaction;
use App\Models\AuditTrail;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AccountController extends Controller
{
    protected function resolveScopedGlHierarchyAccount(Collection $accounts, ?string $accountCode, ?string $branchCode = null): ?GlAccount
    {
        if (!$accountCode) {
            return null;
        }

        return $accounts->first(fn ($account) => (string) $account->account_code === (string) $accountCode
            && (string) ($account->branch_code ?? '') === (string) ($branchCode ?? ''))
            ?: $accounts->first(fn ($account) => (string) $account->account_code === (string) $accountCode
                && blank($account->branch_code));
    }

    protected function availableReportBranches()
    {
        return Branch::where('is_active', true)
            ->when($this->isBranchScoped(), fn ($q) => $q->where('id', $this->branchId()))
            ->orderBy('branch_name')
            ->get();
    }

    protected function resolveReportScope(Request $request): array
    {
        $branches = $this->availableReportBranches();

        if ($this->isBranchScoped()) {
            $selectedBranch = $branches->firstWhere('id', $this->branchId());

            return [
                'branches' => $branches,
                'scope' => 'branch',
                'selectedBranchId' => $selectedBranch?->id,
                'selectedBranchName' => $selectedBranch?->branch_name ?? 'Current Branch',
                'scopeLabel' => $selectedBranch?->branch_name ?? 'Current Branch',
                'isConsolidated' => false,
                'canSwitchScope' => false,
            ];
        }

        $scope = $request->get('scope') === 'branch' ? 'branch' : 'consolidated';
        $selectedBranch = null;

        if ($scope === 'branch') {
            $selectedBranch = $branches->firstWhere('id', (int) $request->get('branch_id'));

            if (!$selectedBranch && $branches->isNotEmpty()) {
                $selectedBranch = $branches->first();
            }

            if (!$selectedBranch) {
                $scope = 'consolidated';
            }
        }

        return [
            'branches' => $branches,
            'scope' => $scope,
            'selectedBranchId' => $selectedBranch?->id,
            'selectedBranchName' => $selectedBranch?->branch_name,
            'scopeLabel' => $scope === 'branch'
                ? ($selectedBranch?->branch_name ?? 'Selected Branch')
                : 'Consolidated Branch Offices',
            'isConsolidated' => $scope === 'consolidated',
            'canSwitchScope' => true,
        ];
    }

    protected function buildTrialBalanceData(string $date, string $accountType = '', ?int $reportBranchId = null, bool $isConsolidated = false): array
    {
        $this->syncAutoDebitIncomeRecognitions();
        $this->syncPatientDepositLiabilityRecognitions();

        $accountQuery = GlAccount::with('branch')
            ->when($reportBranchId, fn ($q) => $q->where(function ($sub) use ($reportBranchId) {
                $sub->where('branch_id', $reportBranchId)->orWhereNull('branch_id');
            }))
            ->when(!$reportBranchId && !$isConsolidated && $this->isBranchScoped(), fn ($q) => $q->where(function ($sub) {
                $sub->where('branch_id', $this->branchId())->orWhereNull('branch_id');
            }))
            ->when($accountType !== '', fn ($q) => $q->where('account_type', $accountType))
            ->orderBy('account_type')
            ->orderBy('account_code');

        $accounts = $accountQuery->get();
        $accountIds = $accounts->pluck('id');

        $openingSummary = JournalEntry::selectRaw('gl_account_id, SUM(debit) as total_debit, SUM(credit) as total_credit')
            ->where('status', 'posted')
            ->whereIn('gl_account_id', $accountIds)
            ->when($reportBranchId, fn ($q) => $q->where('branch_id', $reportBranchId))
            ->when(!$reportBranchId && !$isConsolidated && $this->isBranchScoped(), fn ($q) => $q->where('branch_id', $this->branchId()))
            ->whereDate('entry_date', '<', $date)
            ->groupBy('gl_account_id')
            ->get()
            ->keyBy('gl_account_id');

        $movementSummary = JournalEntry::selectRaw('gl_account_id, SUM(debit) as total_debit, SUM(credit) as total_credit')
            ->where('status', 'posted')
            ->whereIn('gl_account_id', $accountIds)
            ->when($reportBranchId, fn ($q) => $q->where('branch_id', $reportBranchId))
            ->when(!$reportBranchId && !$isConsolidated && $this->isBranchScoped(), fn ($q) => $q->where('branch_id', $this->branchId()))
            ->whereDate('entry_date', '<=', $date)
            ->groupBy('gl_account_id')
            ->get()
            ->keyBy('gl_account_id');

        $rows = $accounts->map(function ($account) use ($openingSummary, $movementSummary, $accounts) {
            $opening = $openingSummary->get($account->id);
            $movement = $movementSummary->get($account->id);
            $accountCode = preg_replace('/\D+/', '', (string) $account->account_code);
            $categoryCode = strlen($accountCode) >= 3 ? substr($accountCode, 0, 3) : $accountCode;
            $subCode = strlen($accountCode) >= 5 ? substr($accountCode, 0, 5) : null;
            $detailCode = strlen($accountCode) >= 7 ? substr($accountCode, 0, 7) : null;
            $branchCode = $account->branch_code ?: ($account->branch->branch_code ?? null);
            $categoryAccount = $this->resolveScopedGlHierarchyAccount($accounts, $categoryCode !== '' ? $categoryCode : null, $branchCode);
            $subAccount = $this->resolveScopedGlHierarchyAccount($accounts, $subCode, $branchCode);
            $detailAccount = $this->resolveScopedGlHierarchyAccount($accounts, $detailCode, $branchCode);
            $branchName = $account->branch->branch_name ?? 'Central Office';

            $openingDebit = (float) ($opening->total_debit ?? 0);
            $openingCredit = (float) ($opening->total_credit ?? 0);
            $periodDebit = max((float) ($movement->total_debit ?? 0) - $openingDebit, 0);
            $periodCredit = max((float) ($movement->total_credit ?? 0) - $openingCredit, 0);

            $openingNet = $openingDebit - $openingCredit;
            $finalDebit = (float) ($movement->total_debit ?? 0);
            $finalCredit = (float) ($movement->total_credit ?? 0);
            $finalNet = $finalDebit - $finalCredit;

            return (object) [
                'account_code' => $account->account_code,
                'account_name' => $account->account_name,
                'account_type' => $account->account_type,
                'hierarchy_level' => $account->hierarchy_level,
                'category_account_code' => $categoryAccount?->account_code,
                'category_account_name' => $categoryAccount?->account_name ?? $account->account_name,
                'sub_account_code' => $subAccount?->account_code,
                'sub_account_name' => $subAccount?->account_name,
                'detail_account_code' => $detailAccount?->account_code,
                'detail_account_name' => $detailAccount?->account_name,
                'branch_name' => $branchName,
                'branch_code' => $branchCode,
                'branch_label' => $branchCode ? ($branchName . ' (' . $branchCode . ')') : $branchName,
                'opening_balance' => $openingNet,
                'final_balance' => $finalNet,
                'debit' => $periodDebit,
                'credit' => $periodCredit,
            ];
        })->filter(function ($row) {
            return $row->opening_balance != 0
                || $row->debit > 0
                || $row->credit > 0
                || $row->final_balance != 0;
        })->values();

        $branchSnapshots = $rows->groupBy('branch_label')->map(function ($group, $branchLabel) {
            return (object) [
                'branch_name' => $branchLabel,
                'opening_debit' => $group->sum(fn ($row) => max($row->opening_balance, 0)),
                'opening_credit' => $group->sum(fn ($row) => abs(min($row->opening_balance, 0))),
                'debit' => $group->sum('debit'),
                'credit' => $group->sum('credit'),
                'closing_debit' => $group->sum(fn ($row) => max($row->final_balance, 0)),
                'closing_credit' => $group->sum(fn ($row) => abs(min($row->final_balance, 0))),
                'account_count' => $group->count(),
            ];
        })->sortBy('branch_name')->values();

        if ($isConsolidated) {
            $rows = $rows->groupBy(function ($row) {
                return implode('|', [
                    $row->account_code,
                    $row->account_name,
                    $row->account_type,
                    $row->sub_account_code,
                    $row->detail_account_code,
                ]);
            })->map(function ($group) {
                $lead = $group->first();

                return (object) [
                    'account_code' => $lead->account_code,
                    'account_name' => $lead->account_name,
                    'account_type' => $lead->account_type,
                    'hierarchy_level' => $lead->hierarchy_level,
                    'category_account_code' => $lead->category_account_code,
                    'category_account_name' => $lead->category_account_name,
                    'sub_account_code' => $lead->sub_account_code,
                    'sub_account_name' => $lead->sub_account_name,
                    'detail_account_code' => $lead->detail_account_code,
                    'detail_account_name' => $lead->detail_account_name,
                    'branch_name' => 'Consolidated',
                    'branch_code' => null,
                    'branch_label' => 'Consolidated',
                    'branch_count' => $group->pluck('branch_label')->unique()->count(),
                    'opening_balance' => $group->sum('opening_balance'),
                    'final_balance' => $group->sum('final_balance'),
                    'debit' => $group->sum('debit'),
                    'credit' => $group->sum('credit'),
                ];
            })->values();
        }

        $openingDebits = $rows->sum(fn ($row) => max($row->opening_balance, 0));
        $openingCredits = $rows->sum(fn ($row) => abs(min($row->opening_balance, 0)));
        $debits = $rows->sum('debit');
        $credits = $rows->sum('credit');
        $balanceDebits = $rows->sum(fn ($row) => max($row->final_balance, 0));
        $balanceCredits = $rows->sum(fn ($row) => abs(min($row->final_balance, 0)));

        return [
            'rows' => $rows,
            'openingDebits' => $openingDebits,
            'openingCredits' => $openingCredits,
            'debits' => $debits,
            'credits' => $credits,
            'balanceDebits' => $balanceDebits,
            'balanceCredits' => $balanceCredits,
            'branchSnapshots' => $branchSnapshots,
            'isBalanced' => round($debits, 2) === round($credits, 2),
            'date' => $date,
            'accountType' => $accountType,
        ];
    }

    protected function branchId()
    {
        return auth()->user()->branch_id;
    }

    protected function isBranchScoped()
    {
        return !auth()->user()->isSuperAdmin() && !auth()->user()->isAdmin() && $this->branchId();
    }

    protected function resolveClientPricing($clientPricings, ?int $branchId, string $patientType)
    {
        $exactMatch = $clientPricings->first(function ($pricing) use ($branchId, $patientType) {
            return $pricing->patient_type === $patientType
                && (int) $pricing->branch_id === (int) $branchId;
        });

        if ($exactMatch) {
            return $exactMatch;
        }

        return $clientPricings->first(function ($pricing) use ($patientType) {
            return $pricing->patient_type === $patientType
                && is_null($pricing->branch_id);
        });
    }

    // Post journal entry
    public function postJournal()
    {
        $glAccounts = GlAccount::where('is_active', true)
            ->when($this->isBranchScoped(), fn ($q) => $q->where(function ($sub) {
                $sub->where('branch_id', $this->branchId())->orWhereNull('branch_id');
            }))
            ->orderBy('account_code')
            ->get();
        return view('accounting.journal-entries.create', compact('glAccounts'));
    }

    public function storeJournal(Request $request)
    {
        $validated = $request->validate([
            'entry_date' => 'required|date',
            'reference' => 'required|string|max:255',
            'description' => 'required|string',
            'debit' => 'nullable|numeric|min:0',
            'credit' => 'nullable|numeric|min:0',
            'account_type' => 'required|in:asset,liability,equity,income,expense',
            'gl_account_id' => 'required|exists:gl_accounts,id',
        ]);

        // Ensure either debit or credit is filled, but not both zero
        if (($validated['debit'] ?? 0) == 0 && ($validated['credit'] ?? 0) == 0) {
            return back()->withErrors(['amount' => 'Either debit or credit amount must be entered']);
        }

        $validated['user_id'] = auth()->id();
        $validated['branch_id'] = auth()->user()->branch_id;
        $validated['status'] = 'posted';

        $entry = JournalEntry::create($validated);
        AuditTrail::logCreate('JournalEntry', $entry->id, auth()->user());

        return redirect()->route('account.journal.index')->with('success', 'Journal entry posted successfully');
    }

    public function journalIndex(Request $request)
    {
        $query = JournalEntry::with('user', 'glAccount')
            ->when($this->isBranchScoped(), fn ($q) => $q->where('branch_id', $this->branchId()));

        if ($request->filled('start_date')) {
            $query->whereDate('entry_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('entry_date', '<=', $request->end_date);
        }

        $entries = $query->orderBy('entry_date', 'desc')->paginate(20);

        return view('accounting.journal-entries.index', compact('entries'));
    }

    // Post expenses
    public function postExpense()
    {
        $glAccounts = GlAccount::where('is_active', true)
            ->where('account_type', 'expense')
            ->when($this->isBranchScoped(), fn ($q) => $q->where(function ($sub) {
                $sub->where('branch_id', $this->branchId())->orWhereNull('branch_id');
            }))
            ->orderBy('account_code')
            ->get();
        return view('accounting.expenses.create', compact('glAccounts'));
    }

    public function storeExpense(Request $request)
    {
        $validated = $request->validate([
            'expense_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'amount' => 'required|numeric|min:0.01',
            'category' => 'required|string',
            'expense_date' => 'required|date',
            'payment_method' => 'required|in:cash,bank,check',
            'reference_number' => 'nullable|string',
            'gl_account_id' => 'nullable|exists:gl_accounts,id',
        ]);

        $validated['user_id'] = auth()->id();
        $validated['branch_id'] = auth()->user()->branch_id;
        $validated['status'] = 'posted';

        $expense = Expense::create($validated);
        AuditTrail::logCreate('Expense', $expense->id, auth()->user());

        return redirect()->route('account.expenses.index')->with('success', 'Expense posted successfully');
    }

    public function expenseIndex(Request $request)
    {
        $query = Expense::with('user', 'glAccount')
            ->when($this->isBranchScoped(), fn ($q) => $q->where('branch_id', $this->branchId()));

        if ($request->filled('start_date')) {
            $query->whereDate('expense_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('expense_date', '<=', $request->end_date);
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $expenses = $query->orderBy('expense_date', 'desc')->paginate(20);

        return view('accounting.expenses.index', compact('expenses'));
    }

    public function budgetIndex()
    {
        $budgets = Budget::with(['branch', 'glAccount'])
            ->when($this->isBranchScoped(), fn ($q) => $q->where(function ($sub) {
                $sub->where('branch_id', $this->branchId())->orWhereNull('branch_id');
            }))
            ->orderByDesc('period_start')
            ->orderBy('budget_name')
            ->paginate(20);

        $budgets->getCollection()->transform(function ($budget) {
            $actualSpent = Expense::query()
                ->when($this->isBranchScoped(), fn ($q) => $q->where('branch_id', $this->branchId()))
                ->when($budget->branch_id, fn ($q) => $q->where('branch_id', $budget->branch_id))
                ->where('category', $budget->category)
                ->whereBetween('expense_date', [$budget->period_start, $budget->period_end])
                ->sum('amount');

            $budget->actual_spent = round((float) $actualSpent, 2);
            $budget->variance = round((float) $budget->amount - $budget->actual_spent, 2);

            return $budget;
        });

        $totals = [
            'budgeted' => $budgets->getCollection()->sum(fn ($budget) => (float) $budget->amount),
            'spent' => $budgets->getCollection()->sum(fn ($budget) => (float) $budget->actual_spent),
            'variance' => $budgets->getCollection()->sum(fn ($budget) => (float) $budget->variance),
        ];

        return view('accounting.budgets.index', compact('budgets', 'totals'));
    }

    public function createBudget()
    {
        $branches = Branch::where('is_active', true)
            ->when($this->isBranchScoped(), fn ($q) => $q->where('id', $this->branchId()))
            ->orderBy('branch_name')
            ->get();

        $glAccounts = GlAccount::where('is_active', true)
            ->when($this->isBranchScoped(), fn ($q) => $q->where(function ($sub) {
                $sub->where('branch_id', $this->branchId())->orWhereNull('branch_id');
            }))
            ->orderBy('account_code')
            ->get();

        $categories = Expense::query()
            ->when($this->isBranchScoped(), fn ($q) => $q->where('branch_id', $this->branchId()))
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('accounting.budgets.create', compact('branches', 'glAccounts', 'categories'));
    }

    public function storeBudget(Request $request)
    {
        $validated = $request->validate([
            'branch_id' => 'nullable|exists:branches,id',
            'gl_account_id' => 'nullable|exists:gl_accounts,id',
            'budget_name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01',
            'period_start' => 'required|date',
            'period_end' => 'required|date|after_or_equal:period_start',
            'notes' => 'nullable|string',
            'status' => 'required|in:active,draft,closed',
        ]);

        if ($this->isBranchScoped()) {
            $validated['branch_id'] = $this->branchId();
        }

        Budget::create($validated);

        return redirect()->route('account.budgets.index')->with('success', 'Budget created successfully.');
    }

    public function glSetup(Request $request)
    {
        $branches = Branch::where('is_active', true)
            ->when($this->isBranchScoped(), fn ($q) => $q->where('id', $this->branchId()))
            ->orderBy('branch_name')
            ->get();

        $glAccounts = GlAccount::with(['branch', 'parent'])
            ->when($this->isBranchScoped(), fn ($q) => $q->where(function ($sub) {
                $sub->where('branch_id', $this->branchId())->orWhereNull('branch_id');
            }))
            ->orderByRaw("CASE LENGTH(account_code) WHEN 1 THEN 1 WHEN 3 THEN 2 WHEN 5 THEN 3 WHEN 7 THEN 4 ELSE 5 END")
            ->orderBy('account_code')
            ->get();

        $accountIdAccounts = $glAccounts->filter(fn ($account) => $account->hierarchy_level === 1)->values();
        $categoryAccounts = $glAccounts->filter(fn ($account) => $account->hierarchy_level === 2)->values();
        $subAccountAccounts = $glAccounts->filter(fn ($account) => $account->hierarchy_level === 3)->values();

        $hierarchyCounts = [
            'account_ids' => $accountIdAccounts->count(),
            'account_categories' => $categoryAccounts->count(),
            'sub_accounts' => $subAccountAccounts->count(),
            'account_details' => $glAccounts->filter(fn ($account) => $account->hierarchy_level === 4)->count(),
        ];

        $editGlAccount = $glAccounts->firstWhere('id', (int) $request->query('edit_gl_account'));
        [$historyFilters, $selectedHistoryAccount, $historyEntries, $historySummary] = $this->buildGlHistoryData($request, $glAccounts);

        return view('accounting.gl-accounts.index', compact(
            'branches',
            'glAccounts',
            'accountIdAccounts',
            'categoryAccounts',
            'subAccountAccounts',
            'hierarchyCounts',
            'editGlAccount',
            'historyFilters',
            'selectedHistoryAccount',
            'historyEntries',
            'historySummary'
        ));
    }

    public function storeGlAccount(Request $request)
    {
        GlAccount::create($this->validateAndPrepareGlAccount($request));

        return redirect()->route('account.gl-setup.index')->with('success', 'GL account saved successfully.');
    }

    public function updateGlAccount(Request $request, GlAccount $glAccount)
    {
        $glAccount = $this->resolveEditableGlAccount($glAccount);
        $glAccount->update($this->validateAndPrepareGlAccount($request, $glAccount));

        return redirect()->route('account.gl-setup.index')->with('success', 'GL account updated successfully.');
    }

    public function destroyGlAccount(GlAccount $glAccount)
    {
        $glAccount = $this->resolveEditableGlAccount($glAccount);

        if ($glAccount->children()->exists()) {
            return back()->withErrors(['gl_account' => 'Delete lower-level child accounts before deleting this account.']);
        }

        $glAccount->delete();

        return redirect()->route('account.gl-setup.index')->with('success', 'GL account deleted successfully.');
    }

    protected function buildGlHistoryData(Request $request, Collection $glAccounts): array
    {
        $defaultStartDate = now()->startOfMonth()->toDateString();
        $defaultEndDate = now()->toDateString();
        $searchTerm = trim((string) $request->query('history_search', ''));
        $selectedAccountId = (int) $request->query('history_gl_account_id');

        if ($selectedAccountId === 0 && $searchTerm !== '') {
            $matchedAccount = $glAccounts->first(function ($account) use ($searchTerm) {
                return str_contains(strtolower((string) $account->account_name), strtolower($searchTerm))
                    || str_contains((string) $account->account_code, $searchTerm);
            });

            $selectedAccountId = (int) ($matchedAccount?->id ?? 0);
        }

        $historyFilters = [
            'gl_account_id' => $selectedAccountId,
            'search' => $searchTerm,
            'start_date' => trim((string) $request->query('history_start_date', $defaultStartDate)) ?: $defaultStartDate,
            'end_date' => trim((string) $request->query('history_end_date', $defaultEndDate)) ?: $defaultEndDate,
        ];

        if ($historyFilters['start_date'] > $historyFilters['end_date']) {
            [$historyFilters['start_date'], $historyFilters['end_date']] = [$historyFilters['end_date'], $historyFilters['start_date']];
        }

        $selectedHistoryAccount = $glAccounts->firstWhere('id', $historyFilters['gl_account_id']);
        $emptyPaginator = new LengthAwarePaginator([], 0, 20, 1, [
            'path' => url()->current(),
            'query' => $request->query(),
        ]);
        $emptySummary = [
            'opening_balance' => 0,
            'period_debit' => 0,
            'period_credit' => 0,
            'closing_balance' => 0,
            'entry_count' => 0,
        ];

        if (!$selectedHistoryAccount) {
            return [$historyFilters, null, $emptyPaginator, $emptySummary];
        }

        $historyQuery = JournalEntry::with(['user', 'branch', 'glAccount'])
            ->where('status', 'posted')
            ->where('gl_account_id', $selectedHistoryAccount->id)
            ->when($this->isBranchScoped(), fn ($q) => $q->where('branch_id', $this->branchId()));

        $openingBalance = (clone $historyQuery)
            ->whereDate('entry_date', '<', $historyFilters['start_date'])
            ->selectRaw('COALESCE(SUM(debit), 0) - COALESCE(SUM(credit), 0) as opening_balance')
            ->value('opening_balance');

        $periodQuery = (clone $historyQuery)
            ->whereBetween('entry_date', [$historyFilters['start_date'], $historyFilters['end_date']]);

        $historyEntries = $periodQuery
            ->orderBy('entry_date')
            ->orderBy('id')
            ->paginate(20)
            ->withQueryString();

        $periodDebit = (clone $periodQuery)->sum('debit');
        $periodCredit = (clone $periodQuery)->sum('credit');

        $historySummary = [
            'opening_balance' => (float) $openingBalance,
            'period_debit' => (float) $periodDebit,
            'period_credit' => (float) $periodCredit,
            'closing_balance' => (float) $openingBalance + (float) $periodDebit - (float) $periodCredit,
            'entry_count' => $historyEntries->total(),
        ];

        return [$historyFilters, $selectedHistoryAccount, $historyEntries, $historySummary];
    }

    protected function resolveGlParentId(string $accountLevel, $parentId, string $accountCode): int|null|false
    {
        if ($accountLevel === 'account_id') {
            return null;
        }

        if (!$parentId) {
            return false;
        }

        $parent = GlAccount::find($parentId);
        if (!$parent) {
            return false;
        }

        $requiredParentLength = match ($accountLevel) {
            'account_category' => 1,
            'sub_account' => 3,
            'account_detail' => 5,
            default => null,
        };

        if ($requiredParentLength === null || strlen((string) $parent->account_code) !== $requiredParentLength) {
            return false;
        }

        $requiredPrefix = match ($accountLevel) {
            'account_category' => substr($accountCode, 0, 1),
            'sub_account' => substr($accountCode, 0, 3),
            'account_detail' => substr($accountCode, 0, 5),
            default => null,
        };

        if ($requiredPrefix === null || (string) $parent->account_code !== $requiredPrefix) {
            return false;
        }

        return (int) $parent->id;
    }

    protected function glHierarchyLabel(string $accountLevel): string
    {
        return match ($accountLevel) {
            'account_id' => 'Account ID',
            'account_category' => 'Account Category',
            'sub_account' => 'Sub Account',
            'account_detail' => 'Account Detail',
            default => 'GL Account',
        };
    }

    protected function validateAndPrepareGlAccount(Request $request, ?GlAccount $existing = null): array
    {
        $validated = $request->validate([
            'account_level' => 'required|in:account_id,account_category,sub_account,account_detail',
            'branch_id' => 'nullable|exists:branches,id',
            'parent_id' => 'nullable|exists:gl_accounts,id',
            'account_code' => 'required|string|max:50',
            'account_name' => 'required|string|max:255',
            'account_type' => 'nullable|in:asset,liability,equity,income,expense',
            'description' => 'nullable|string',
        ]);

        if ($this->isBranchScoped()) {
            $validated['branch_id'] = $this->branchId();
        }

        if ($validated['account_level'] === 'account_id') {
            $validated['account_code'] = preg_replace('/\D+/', '', (string) ($validated['account_code'] ?? ''));
            $validated['account_type'] = $validated['account_type'] ?: $this->inferAccountTypeFromName($validated['account_name']);
        } elseif (empty($validated['account_type'])) {
            throw ValidationException::withMessages(['account_type' => 'Account type is required.']);
        }

        $validated['account_code'] = preg_replace('/\s+/', '', strtoupper(trim($validated['account_code'])));

        if (!preg_match('/^\d+$/', (string) $validated['account_code'])) {
            throw ValidationException::withMessages(['account_code' => 'GL hierarchy codes must contain digits only.']);
        }

        $expectedLength = match ($validated['account_level']) {
            'account_id' => 1,
            'account_category' => 3,
            'sub_account' => 5,
            'account_detail' => 7,
        };

        if (strlen((string) $validated['account_code']) !== $expectedLength) {
            throw ValidationException::withMessages([
                'account_code' => "The {$this->glHierarchyLabel($validated['account_level'])} code must be {$expectedLength} digits.",
            ]);
        }

        $duplicateQuery = GlAccount::where('account_code', $validated['account_code']);
        if ($existing) {
            $duplicateQuery->where('id', '!=', $existing->id);
        }

        if ($duplicateQuery->exists()) {
            throw ValidationException::withMessages(['account_code' => 'The generated account code already exists.']);
        }

        $validated['parent_id'] = $this->resolveGlParentId($validated['account_level'], $validated['parent_id'] ?? null, $validated['account_code']);
        if ($validated['parent_id'] === false) {
            throw ValidationException::withMessages(['parent_id' => 'The selected parent account does not match this hierarchy code.']);
        }

        unset($validated['account_level']);

        return $validated;
    }

    protected function resolveEditableGlAccount(GlAccount $glAccount): GlAccount
    {
        if ($this->isBranchScoped() && $glAccount->branch_id !== null && (int) $glAccount->branch_id !== (int) $this->branchId()) {
            abort(404);
        }

        return $glAccount;
    }

    protected function inferAccountTypeFromName(string $accountName): string
    {
        $name = strtolower(trim($accountName));

        return match (true) {
            str_contains($name, 'asset'),
            str_contains($name, 'cash'),
            str_contains($name, 'bank'),
            str_contains($name, 'stock') => 'asset',

            str_contains($name, 'liability'),
            str_contains($name, 'payable'),
            str_contains($name, 'deposit') => 'liability',

            str_contains($name, 'equity'),
            str_contains($name, 'capital'),
            str_contains($name, 'reserve'),
            str_contains($name, 'fund') => 'equity',

            str_contains($name, 'income'),
            str_contains($name, 'revenue'),
            str_contains($name, 'sales'),
            str_contains($name, 'commission'),
            str_contains($name, 'interest') => 'income',

            default => 'expense',
        };
    }

    // Retrieve cash from cashier (view payments)
    public function retrieveCash()
    {
        $payments = Payment::with('patient', 'cashier')
            ->where('payment_type', 'cash')
            ->when($this->isBranchScoped(), fn ($q) => $q->where('branch_id', $this->branchId()))
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $totalCash = $payments->sum('amount');

        return view('account.cash.index', compact('payments', 'totalCash'));
    }

    public function patientWalletOverview(Request $request)
    {
        $this->syncAutoDebitIncomeRecognitions();

        $search = trim((string) $request->get('search'));
        $balanceFilter = $request->get('balance') === 'negative' ? 'negative' : 'all';
        $perPage = 15;
        $page = LengthAwarePaginator::resolveCurrentPage();

        $patientCollection = Patient::with(['wallet', 'branch', 'activeAdmission'])
            ->where('is_active', true)
            ->when($this->isBranchScoped(), fn ($q) => $q->where('branch_id', $this->branchId()))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('patient_name', 'like', '%' . $search . '%')
                        ->orWhere('card_number', 'like', '%' . $search . '%');
                });
            })
            ->orderBy('patient_name')
            ->get()
            ->when($balanceFilter === 'negative', fn ($patients) => $patients->filter(fn ($patient) => $patient->walletNetBalance() < 0)->values());

        $patients = new LengthAwarePaginator(
            $patientCollection->forPage($page, $perPage)->values(),
            $patientCollection->count(),
            $perPage,
            $page,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        return view('accounting.reports.patient-wallet-overview', compact('patients', 'search', 'balanceFilter'));
    }

    public function patientLedger(Request $request)
    {
        $this->syncAutoDebitIncomeRecognitions();

        $search = trim((string) $request->get('search'));
        $patients = $this->buildPatientLedgerPatientQuery($search)
            ->paginate(15)
            ->withQueryString();

        $this->hydratePatientLedgerData($patients->getCollection());

        return view('accounting.reports.patient-ledger', compact('patients', 'search'));
    }

    public function exportPatientLedgerExcel(Request $request): StreamedResponse
    {
        $this->syncAutoDebitIncomeRecognitions();

        $search = trim((string) $request->get('search'));
        $patients = $this->buildPatientLedgerPatientQuery($search)->get();
        $this->hydratePatientLedgerData($patients);

        $filename = 'patient-ledger-transactions-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($patients, $search) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, ['Recent Time-Based Transactions']);
            fputcsv($handle, ['Search Filter', $search !== '' ? $search : 'All patients']);
            fputcsv($handle, ['Exported At', now()->format('Y-m-d H:i:s')]);
            fputcsv($handle, []);
            fputcsv($handle, [
                'Patient Name',
                'Card Number',
                'Branch',
                'Patient Type',
                'Transaction Date',
                'Transaction Label',
                'Channel',
                'Reference',
                'Deposit',
                'Withdrawal',
                'Running Balance',
            ]);

            foreach ($patients as $patient) {
                foreach ($patient->ledger_transactions as $transaction) {
                    fputcsv($handle, [
                        $patient->patient_name,
                        $patient->card_number ?: 'No card number',
                        $patient->branch->branch_name ?? 'Central Office',
                        str_replace('_', '-', $patient->patient_type),
                        $transaction->transaction_at->format('Y-m-d H:i:s'),
                        $transaction->label,
                        $transaction->channel ? strtoupper(str_replace('_', '-', $transaction->channel)) : 'SYSTEM GENERATED',
                        $transaction->reference ?: '00.00',
                        number_format((float) $transaction->deposit, 2, '.', ''),
                        number_format((float) $transaction->withdrawal, 2, '.', ''),
                        number_format((float) $transaction->running_balance, 2, '.', ''),
                    ]);
                }
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function exportPatientLedgerPdf(Request $request)
    {
        $this->syncAutoDebitIncomeRecognitions();

        $search = trim((string) $request->get('search'));
        $patients = $this->buildPatientLedgerPatientQuery($search)->get();
        $this->hydratePatientLedgerData($patients);

        return view('account.reports.patient-ledger-pdf', [
            'patients' => $patients,
            'search' => $search,
            'generatedAt' => now(),
        ]);
    }

    protected function buildPatientLedgerPatientQuery(string $search)
    {
        return Patient::with(['branch', 'activeAdmission', 'payments' => function ($query) {
                $query->where('status', 'completed')->orderBy('created_at');
            }])
            ->where('is_active', true)
            ->when($this->isBranchScoped(), fn ($q) => $q->where('branch_id', $this->branchId()))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('patient_name', 'like', '%' . $search . '%')
                        ->orWhere('card_number', 'like', '%' . $search . '%');
                });
            })
            ->orderBy('patient_name');
    }

    protected function syncAutoDebitIncomeRecognitions(): void
    {
        $patients = Patient::with([
            'wallet',
            'branch',
            'payments' => fn ($query) => $query
                ->where('status', 'completed')
                ->orderBy('created_at'),
        ])
            ->where('is_active', true)
            ->when($this->isBranchScoped(), fn ($q) => $q->where('branch_id', $this->branchId()))
            ->get();

        foreach ($patients as $patient) {
            $wallet = $patient->wallet;
            $startDate = $patient->ledgerStartDate();

            if (!$wallet || !$startDate) {
                continue;
            }

            $dailyDebit = $patient->dailyDebitAmount();

            if ($dailyDebit <= 0) {
                continue;
            }

            $incomeAccount = $this->resolveOtherIncomeAccount($patient);
            $liabilityAccount = Payment::ensurePatientDepositLiabilityAccount($patient->branch_id);
            $receivableAccount = $this->resolvePatientReceivableAccount($patient);

            if ($incomeAccount && (int) $wallet->income_gl_account_id !== (int) $incomeAccount->id) {
                $wallet->income_gl_account_id = $incomeAccount->id;
                $wallet->save();
            }

            if ($liabilityAccount && (int) $wallet->liability_gl_account_id !== (int) $liabilityAccount->id) {
                $wallet->liability_gl_account_id = $liabilityAccount->id;
                $wallet->save();
            }

            $existingDates = PatientWalletTransaction::query()
                ->where('patient_wallet_id', $wallet->id)
                ->where('transaction_type', 'daily_debit')
                ->pluck('transaction_date')
                ->map(fn ($date) => Carbon::parse($date)->toDateString())
                ->all();

            $existingDateMap = array_flip($existingDates);
            $recognizedTotal = 0.0;
            $paymentsByDate = $patient->payments
                ->groupBy(fn ($payment) => optional($payment->created_at)->toDateString() ?? now()->toDateString())
                ->map(fn ($group) => round((float) $group->sum('amount'), 2))
                ->all();
            $availableDepositBalance = round((float) $patient->payments
                ->filter(function ($payment) use ($startDate) {
                    if (!$payment->created_at) {
                        return false;
                    }

                    return Carbon::parse($payment->created_at)
                        ->startOfDay()
                        ->lt($startDate->copy()->startOfDay());
                })
                ->sum('amount'), 2);

            foreach (CarbonPeriod::create($startDate->copy()->startOfDay(), now()->startOfDay()) as $date) {
                $dateKey = $date->toDateString();
                $availableDepositBalance = round($availableDepositBalance + (float) ($paymentsByDate[$dateKey] ?? 0), 2);
                $recognizedTotal += $dailyDebit;

                $reference = sprintf(
                    'AD/%s/%07d',
                    $date->format('y'),
                    ((int) $patient->id * 1000) + ((int) $date->dayOfYear)
                );

                $liabilityPortion = round(min($dailyDebit, max($availableDepositBalance, 0)), 2);
                $receivablePortion = round(max($dailyDebit - $liabilityPortion, 0), 2);
                $availableDepositBalance = round(max($availableDepositBalance - $liabilityPortion, 0), 2);

                if (!isset($existingDateMap[$dateKey])) {
                    PatientWalletTransaction::create([
                        'patient_wallet_id' => $wallet->id,
                        'patient_id' => $patient->id,
                        'branch_id' => $patient->branch_id,
                        'liability_gl_account_id' => $wallet->liability_gl_account_id,
                        'income_gl_account_id' => $incomeAccount?->id,
                        'transaction_date' => $date->toDateString(),
                        'transaction_type' => 'daily_debit',
                        'source' => 'auto_debit',
                        'reference' => $reference,
                        'description' => 'Auto debit recognition for patient wallet ledger.',
                        'deposit_amount' => 0,
                        'withdrawal_amount' => $dailyDebit,
                        'net_effect' => -$dailyDebit,
                    ]);
                }

                JournalEntry::updateOrCreate([
                    'reference' => $reference,
                    'account_type' => 'income',
                ], [
                    'branch_id' => $patient->branch_id,
                    'user_id' => auth()->id(),
                    'gl_account_id' => $incomeAccount?->id,
                    'entry_date' => $date->toDateString(),
                    'description' => 'Patient auto debit recognized as Other Income for ' . $patient->patient_name,
                    'debit' => 0,
                    'credit' => $dailyDebit,
                    'status' => 'posted',
                ]);

                if ($liabilityPortion > 0 && $liabilityAccount) {
                    JournalEntry::updateOrCreate([
                        'reference' => $reference,
                        'account_type' => 'liability',
                    ], [
                        'branch_id' => $patient->branch_id,
                        'user_id' => auth()->id(),
                        'gl_account_id' => $liabilityAccount->id,
                        'entry_date' => $date->toDateString(),
                        'description' => 'Patient deposit liability consumed for ' . $patient->patient_name,
                        'debit' => $liabilityPortion,
                        'credit' => 0,
                        'status' => 'posted',
                    ]);
                } else {
                    JournalEntry::query()
                        ->where('reference', $reference)
                        ->where('account_type', 'liability')
                        ->delete();
                }

                if ($receivablePortion > 0 && $receivableAccount) {
                    JournalEntry::updateOrCreate([
                        'reference' => $reference,
                        'account_type' => 'asset',
                    ], [
                        'branch_id' => $patient->branch_id,
                        'user_id' => auth()->id(),
                        'gl_account_id' => $receivableAccount->id,
                        'entry_date' => $date->toDateString(),
                        'description' => 'Patient receivable recognized for negative wallet balance of ' . $patient->patient_name,
                        'debit' => $receivablePortion,
                        'credit' => 0,
                        'status' => 'posted',
                    ]);
                } else {
                    JournalEntry::query()
                        ->where('reference', $reference)
                        ->where('account_type', 'asset')
                        ->delete();
                }
            }

            if (round((float) $wallet->recognized_debit_amount, 2) !== round($recognizedTotal, 2)) {
                $wallet->recognized_debit_amount = $recognizedTotal;
                $wallet->save();
            }
        }
    }

    protected function syncPatientDepositLiabilityRecognitions(): void
    {
        $payments = Payment::with(['patient.wallet', 'branch', 'bankAccount.glAccount'])
            ->where('status', 'completed')
            ->when($this->isBranchScoped(), fn ($q) => $q->where('branch_id', $this->branchId()))
            ->orderBy('created_at')
            ->get();

        foreach ($payments as $payment) {
            Payment::syncAccountingEntriesForPayment($payment);
        }
    }

    protected function resolveOtherIncomeAccount(Patient $patient): ?GlAccount
    {
        $account = GlAccount::query()
            ->where('account_type', 'income')
            ->where('account_name', 'Other Income')
            ->where(function ($query) use ($patient) {
                $query->where('branch_id', $patient->branch_id)->orWhereNull('branch_id');
            })
            ->orderByRaw('CASE WHEN branch_id IS NULL THEN 1 ELSE 0 END')
            ->first();

        if ($account) {
            return $account;
        }

        $branch = $patient->branch_id ? Branch::find($patient->branch_id) : null;
        $baseCode = $branch ? strtoupper($branch->branch_code) . '-OTHER-INCOME' : 'OTHER-INCOME';
        $accountCode = $baseCode;
        $suffix = 1;

        while (GlAccount::where('account_code', $accountCode)->exists()) {
            $suffix++;
            $accountCode = $baseCode . '-' . $suffix;
        }

        return GlAccount::create([
            'branch_id' => $patient->branch_id,
            'account_code' => $accountCode,
            'account_name' => 'Other Income',
            'account_type' => 'income',
            'description' => 'Auto-generated income account for patient auto debit recognition.',
            'is_active' => true,
        ]);
    }

    protected function resolvePatientReceivableAccount(Patient $patient): ?GlAccount
    {
        $account = GlAccount::query()
            ->where('account_code', '1020903')
            ->where('account_type', 'asset')
            ->first();

        if ($account) {
            return $account;
        }

        $account = GlAccount::query()
            ->where('account_type', 'asset')
            ->where('account_name', 'Patient Receivable')
            ->where(function ($query) use ($patient) {
                $query->where('branch_id', $patient->branch_id)->orWhereNull('branch_id');
            })
            ->orderByRaw('CASE WHEN branch_id IS NULL THEN 1 ELSE 0 END')
            ->first();

        if ($account) {
            return $account;
        }

        $parentAccount = GlAccount::query()
            ->where('account_type', 'asset')
            ->whereIn('account_code', ['10209', '102'])
            ->where(function ($query) use ($patient) {
                $query->where('branch_id', $patient->branch_id)->orWhereNull('branch_id');
            })
            ->orderByRaw("CASE account_code WHEN '10209' THEN 0 ELSE 1 END")
            ->orderByRaw('CASE WHEN branch_id IS NULL THEN 1 ELSE 0 END')
            ->first();

        return GlAccount::create([
            'branch_id' => $patient->branch_id,
            'parent_id' => $parentAccount?->id,
            'account_code' => '1020903',
            'account_name' => 'Patient Receivable',
            'account_type' => 'asset',
            'description' => 'Auto-generated receivable account for negative patient wallet balances.',
            'is_active' => true,
        ]);
    }

    protected function hydratePatientLedgerData(Collection $patients): void
    {
        $patients->load('wallet');

        $patients->transform(function ($patient) {
            $pricing = $patient->resolveClientPricing();
            $amount = $patient->configuredBillingAmount();
            $billingCycleDays = $patient->billingCycleDays();
            $dailyDebit = $patient->dailyDebitAmount();
            $startDate = $patient->ledgerStartDate();
            $daysOnLedger = $patient->ledgerDays();
            $accruedDebit = $patient->accruedDebitAmount();
            $totalPaid = $patient->walletDepositedAmount();
            $balance = $patient->walletNetBalance();
            $dailyCredit = $daysOnLedger > 0 ? round($totalPaid / $daysOnLedger, 2) : 0.0;

            $patient->ledger_summary = (object) [
                'configured_amount' => $amount,
                'billing_cycle_days' => $billingCycleDays,
                'daily_debit' => $dailyDebit,
                'daily_credit' => $dailyCredit,
                'days_on_ledger' => $daysOnLedger,
                'accrued_debit' => $accruedDebit,
                'total_paid' => $totalPaid,
                'balance' => $balance,
                'start_date' => $startDate,
                'last_payment_at' => optional($patient->payments->first())->created_at,
                'pricing_found' => (bool) $pricing,
            ];

            $transactions = $this->buildPatientLedgerTransactions($patient);
            $patient->ledger_transactions = $transactions->take(30)->values();
            $patient->ledger_transaction_count = $transactions->count();

            return $patient;
        });
    }

    protected function buildPatientLedgerTransactions(Patient $patient): Collection
    {
        $startDate = $patient->ledgerStartDate();

        if (!$startDate) {
            return collect();
        }

        $today = now()->startOfDay();
        $dailyDebit = $patient->dailyDebitAmount();
        $payments = $patient->payments->sortBy('created_at')->values();
        $entries = collect();
        $debitSequence = 1;

        foreach (CarbonPeriod::create($startDate->copy()->startOfDay(), $today) as $date) {
            $entries->push((object) [
                'transaction_at' => $date->copy()->endOfDay(),
                'transaction_date' => $date->copy(),
                'type' => 'daily_debit',
                'label' => 'Daily debit',
                'reference' => $this->generateDebitReference($patient, $date, $debitSequence),
                'deposit' => 0.0,
                'withdrawal' => $dailyDebit,
                'net_effect' => -$dailyDebit,
                'channel' => null,
            ]);

            $debitSequence++;
        }

        foreach ($payments as $payment) {
            $entries->push((object) [
                'transaction_at' => $payment->created_at instanceof Carbon ? $payment->created_at->copy() : Carbon::parse($payment->created_at),
                'transaction_date' => $payment->created_at instanceof Carbon ? $payment->created_at->copy()->startOfDay() : Carbon::parse($payment->created_at)->startOfDay(),
                'type' => 'payment',
                'label' => 'Payment received',
                'reference' => $this->normalizeLedgerReference($payment->payment_reference),
                'deposit' => (float) $payment->amount,
                'withdrawal' => 0.0,
                'net_effect' => (float) $payment->amount,
                'channel' => $payment->payment_type,
            ]);
        }

        $sortedEntries = $entries
            ->sortBy(fn ($entry) => $entry->transaction_at->timestamp)
            ->values();

        $runningBalance = 0.0;

        $sortedEntries = $sortedEntries->map(function ($entry) use (&$runningBalance) {
            $runningBalance += $entry->net_effect;
            $entry->running_balance = round($runningBalance, 2);

            return $entry;
        });

        return $sortedEntries->sortByDesc(fn ($entry) => $entry->transaction_at->timestamp)->values();
    }

    protected function generateDebitReference(Patient $patient, Carbon $date, int $sequence): string
    {
        $year = $date->format('y');
        $patientSegment = str_pad((string) ($patient->id % 1000), 3, '0', STR_PAD_LEFT);
        $sequenceSegment = str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);

        return "DB/{$year}/{$patientSegment}{$sequenceSegment}";
    }

    protected function normalizeLedgerReference(?string $reference): string
    {
        $reference = trim((string) $reference);

        return $reference !== '' ? $reference : '00.00';
    }

    protected function buildChartOfAccountsData(string $search = '', string $accountClass = ''): array
    {
        $legacyAccountClassMap = [
            'assets' => ['asset'],
            'liabilities' => ['liability', 'equity'],
            'income' => ['income'],
            'expenses' => ['expense'],
        ];

        $baseQuery = GlAccount::with(['branch', 'parent'])
            ->when($this->isBranchScoped(), fn ($q) => $q->where(function ($sub) {
                $sub->where('branch_id', $this->branchId())->orWhereNull('branch_id');
            }))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('account_code', 'like', '%' . $search . '%')
                        ->orWhere('account_name', 'like', '%' . $search . '%')
                        ->orWhere('description', 'like', '%' . $search . '%');
                });
            })
            ->orderByRaw('CASE WHEN parent_id IS NULL THEN 0 ELSE 1 END')
            ->orderBy('account_code')
            ->get();

        $allScopedAccounts = GlAccount::with(['branch', 'parent'])
            ->when($this->isBranchScoped(), fn ($q) => $q->where(function ($sub) {
                $sub->where('branch_id', $this->branchId())->orWhereNull('branch_id');
            }))
            ->orderBy('account_code')
            ->get();

        $accountIdOptions = $allScopedAccounts
            ->filter(fn ($account) => $account->hierarchy_level === 1)
            ->map(fn ($account) => [
                'code' => (string) $account->account_code,
                'label' => $account->account_code . ' - ' . $account->account_name,
            ])
            ->values();

        $glAccounts = $baseQuery;

        if ($accountClass !== '' && array_key_exists($accountClass, $legacyAccountClassMap)) {
            $glAccounts = $glAccounts
                ->filter(fn ($account) => in_array($account->account_type, $legacyAccountClassMap[$accountClass], true))
                ->values();
        } elseif ($accountClass !== '') {
            $glAccounts = $glAccounts
                ->filter(fn ($account) => str_starts_with((string) $account->account_code, $accountClass))
                ->values();
        }

        $glAccounts = $glAccounts->map(function ($account) use ($allScopedAccounts) {
            $accountCode = preg_replace('/\D+/', '', (string) $account->account_code);
            $accountIdCode = substr($accountCode, 0, 1);
            $branchCode = $account->branch_code ?: ($account->branch->branch_code ?? null);
            $accountIdAccount = $this->resolveScopedGlHierarchyAccount($allScopedAccounts, $accountIdCode, $branchCode);
            $controlCode = strlen($accountCode) >= 3 ? substr($accountCode, 0, 3) : null;
            $controlAccount = $this->resolveScopedGlHierarchyAccount($allScopedAccounts, $controlCode, $branchCode);

            $account->setAttribute('report_account_id_code', $accountIdCode);
            $account->setAttribute('report_account_id_label', $accountIdAccount?->account_name ?? $account->account_name);
            $account->setAttribute('report_control_code', $controlCode ?: $accountCode);
            $account->setAttribute('report_control_label', $controlAccount?->account_name ?? ($account->hierarchy_level === 1 ? $account->account_name : 'Unclassified'));

            return $account;
        })->values();

        $groupedAccounts = $glAccounts
            ->groupBy(fn ($account) => (string) $account->report_account_id_code)
            ->map(function ($accounts) {
                return $accounts
                    ->groupBy(fn ($account) => (string) $account->report_control_code)
                    ->map(function ($controlAccounts) {
                        return $controlAccounts->sortBy([
                            fn ($account) => $account->hierarchy_level,
                            fn ($account) => $account->account_code,
                        ])->values();
                    })
                    ->sortBy(fn ($controlAccounts) => $controlAccounts->first()?->report_control_code)
                    ->all();
            })
            ->sortBy(fn ($accounts, $class) => (int) $class);

        $totals = [
            'all' => GlAccount::when($this->isBranchScoped(), fn ($q) => $q->where(function ($sub) {
                $sub->where('branch_id', $this->branchId())->orWhereNull('branch_id');
            }))->count(),
            'active' => GlAccount::where('is_active', true)
                ->when($this->isBranchScoped(), fn ($q) => $q->where(function ($sub) {
                    $sub->where('branch_id', $this->branchId())->orWhereNull('branch_id');
                }))->count(),
            'branch' => GlAccount::whereNotNull('branch_id')
                ->when($this->isBranchScoped(), fn ($q) => $q->where('branch_id', $this->branchId()))
                ->count(),
            'central' => GlAccount::whereNull('branch_id')->count(),
            'main' => $glAccounts->whereNull('parent_id')->count(),
            'sub' => $glAccounts->whereNotNull('parent_id')->count(),
        ];

        return compact('glAccounts', 'groupedAccounts', 'search', 'accountClass', 'totals', 'accountIdOptions');
    }

    public function chartOfAccounts(Request $request)
    {
        $search = trim((string) $request->get('search'));
        $accountClass = trim((string) $request->get('account_class'));

        return view('account.reports.chart-of-accounts', $this->buildChartOfAccountsData($search, $accountClass));
    }

    public function exportChartOfAccountsExcel(Request $request): StreamedResponse
    {
        $search = trim((string) $request->get('search'));
        $accountClass = trim((string) $request->get('account_class'));
        $data = $this->buildChartOfAccountsData($search, $accountClass);
        $filename = 'chart-of-accounts-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($data) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, ['Chart of Account']);
            fputcsv($handle, ['Search Filter', $data['search'] !== '' ? $data['search'] : 'All accounts']);
            fputcsv($handle, ['Account ID', $data['accountClass'] !== '' ? $data['accountClass'] : 'All account IDs']);
            fputcsv($handle, ['Exported At', now()->format('Y-m-d H:i:s')]);
            fputcsv($handle, []);
            fputcsv($handle, [
                'Account Code',
                'Account Name',
                'Hierarchy',
                'Parent Account',
                'Account ID Code',
                'Account ID Name',
                'Control Account ID',
                'Control Account',
                'Account Type',
                'Branch',
                'Description',
                'Status',
            ]);

            foreach ($data['glAccounts'] as $account) {
                fputcsv($handle, [
                    $account->account_code,
                    $account->account_name,
                    $account->hierarchy_label,
                    $account->parent ? ($account->parent->account_code . ' - ' . $account->parent->account_name) : 'Top Level',
                    $account->report_account_id_code,
                    $account->report_account_id_label,
                    $account->report_control_code,
                    $account->report_control_label,
                    ucfirst(str_replace('_', ' ', $account->account_type)),
                    $account->branch->branch_name ?? 'Central Office',
                    $account->description ?: 'No description',
                    $account->is_active ? 'Active' : 'Inactive',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function exportChartOfAccountsPdf(Request $request)
    {
        $search = trim((string) $request->get('search'));
        $accountClass = trim((string) $request->get('account_class'));

        return view('account.reports.chart-of-accounts-pdf', $this->buildChartOfAccountsData($search, $accountClass) + [
            'generatedAt' => now(),
        ]);
    }

    public function accountIdReport()
    {
        $glAccounts = GlAccount::query()
            ->with('parent')
            ->when($this->isBranchScoped(), fn ($q) => $q->where(function ($sub) {
                $sub->where('branch_id', $this->branchId())->orWhereNull('branch_id');
            }))
            ->orderBy('account_code')
            ->get();

        $accountIdAccounts = $glAccounts->filter(fn ($account) => $account->hierarchy_level === 1)->values();
        $categoryAccounts = $glAccounts->filter(fn ($account) => $account->hierarchy_level === 2)->values();

        $accountClasses = $accountIdAccounts->map(function ($accountIdAccount) use ($glAccounts) {
            $prefix = (string) $accountIdAccount->account_code;
            $accounts = $glAccounts->filter(fn ($account) => str_starts_with((string) $account->account_code, $prefix));

            return [
                'id' => $accountIdAccount->account_code,
                'code' => strtoupper($accountIdAccount->account_name),
                'label' => $accountIdAccount->account_name,
                'account_type' => $accountIdAccount->account_type,
                'description' => $accountIdAccount->description ?: 'Registered Account ID from the GL hierarchy setup.',
                'category_count' => $accounts->filter(fn ($account) => $account->hierarchy_level === 2)->count(),
                'detail_count' => $accounts->filter(fn ($account) => in_array($account->hierarchy_level, [3, 4], true))->count(),
                'total_count' => $accounts->count(),
            ];
        })->values();

        $controlAccounts = $categoryAccounts->map(function ($controlAccount) use ($glAccounts, $accountIdAccounts) {
            $prefix = (string) $controlAccount->account_code;
            $accounts = $glAccounts->filter(fn ($account) => str_starts_with((string) $account->account_code, $prefix));
            $accountIdCode = substr($prefix, 0, 1);
            $accountIdAccount = $accountIdAccounts->first(fn ($account) => (string) $account->account_code === $accountIdCode);

            return [
                'id' => $controlAccount->account_code,
                'label' => $controlAccount->account_name,
                'account_class_id' => $accountIdCode,
                'account_class_label' => $accountIdAccount?->account_name ?? 'Account ID ' . $accountIdCode,
                'description' => $controlAccount->description ?: 'Registered Account Category from the GL hierarchy setup.',
                'sub_count' => $accounts->filter(fn ($account) => $account->hierarchy_level === 3)->count(),
                'detail_count' => $accounts->filter(fn ($account) => $account->hierarchy_level === 4)->count(),
                'total_count' => $accounts->count(),
            ];
        })->values();

        return view('account.reports.account-id', compact('accountClasses', 'controlAccounts'));
    }

    // Balance sheet
    protected function buildBalanceSheetData(string $date, ?int $reportBranchId = null, bool $isConsolidated = false): array
    {
        $this->syncPatientDepositLiabilityRecognitions();

        // Assets
        $cashPayments = Payment::where('payment_type', 'cash')
            ->when($reportBranchId, fn ($q) => $q->where('branch_id', $reportBranchId))
            ->when(!$reportBranchId && !$isConsolidated && $this->isBranchScoped(), fn ($q) => $q->where('branch_id', $this->branchId()))
            ->whereDate('created_at', '<=', $date)
            ->sum('amount');

        $bankPayments = Payment::where('payment_type', 'bank_transfer')
            ->when($reportBranchId, fn ($q) => $q->where('branch_id', $reportBranchId))
            ->when(!$reportBranchId && !$isConsolidated && $this->isBranchScoped(), fn ($q) => $q->where('branch_id', $this->branchId()))
            ->whereDate('created_at', '<=', $date)
            ->sum('amount');

        $totalAssets = $cashPayments + $bankPayments;

        $patientDepositLiability = Payment::where('status', 'completed')
            ->when($reportBranchId, fn ($q) => $q->where('branch_id', $reportBranchId))
            ->when(!$reportBranchId && !$isConsolidated && $this->isBranchScoped(), fn ($q) => $q->where('branch_id', $this->branchId()))
            ->whereDate('created_at', '<=', $date)
            ->sum('amount');

        $netPosition = $totalAssets - $patientDepositLiability;
        $branchSnapshots = Payment::query()
            ->selectRaw('branch_id, SUM(CASE WHEN payment_type = "cash" THEN amount ELSE 0 END) as cash_total, SUM(CASE WHEN payment_type = "bank_transfer" THEN amount ELSE 0 END) as bank_total, SUM(CASE WHEN status = "completed" THEN amount ELSE 0 END) as liability_total')
            ->whereDate('created_at', '<=', $date)
            ->when($reportBranchId, fn ($q) => $q->where('branch_id', $reportBranchId))
            ->when(!$reportBranchId && !$isConsolidated && $this->isBranchScoped(), fn ($q) => $q->where('branch_id', $this->branchId()))
            ->groupBy('branch_id')
            ->get()
            ->map(function ($row) {
                $branch = $row->branch_id ? Branch::find($row->branch_id) : null;
                $cash = (float) $row->cash_total;
                $bank = (float) $row->bank_total;
                $liability = (float) $row->liability_total;

                return (object) [
                    'branch_name' => $branch?->branch_name ?? 'Central Office',
                    'cash_payments' => $cash,
                    'bank_payments' => $bank,
                    'total_assets' => $cash + $bank,
                    'patient_deposit_liability' => $liability,
                    'net_position' => ($cash + $bank) - $liability,
                ];
            })
            ->sortBy('branch_name')
            ->values();

        return compact('totalAssets', 'patientDepositLiability', 'cashPayments', 'bankPayments', 'netPosition', 'branchSnapshots', 'date');
    }

    public function balanceSheet(Request $request)
    {
        $date = $request->filled('as_of_date') ? $request->as_of_date : now()->toDateString();
        $scope = $this->resolveReportScope($request);

        return view('account.reports.balance-sheet', $this->buildBalanceSheetData(
            $date,
            $scope['selectedBranchId'],
            $scope['isConsolidated']
        ) + $scope);
    }

    // Trial balance
    public function trialBalance(Request $request)
    {
        $date = $request->filled('as_of_date') ? $request->as_of_date : now()->toDateString();
        $accountType = trim((string) $request->get('account_type'));
        $scope = $this->resolveReportScope($request);

        return view('account.reports.trial-balance', $this->buildTrialBalanceData(
            $date,
            $accountType,
            $scope['selectedBranchId'],
            $scope['isConsolidated']
        ) + $scope);
    }

    public function exportTrialBalanceExcel(Request $request): StreamedResponse
    {
        $date = $request->filled('as_of_date') ? $request->as_of_date : now()->toDateString();
        $accountType = trim((string) $request->get('account_type'));
        $scope = $this->resolveReportScope($request);
        $data = $this->buildTrialBalanceData($date, $accountType, $scope['selectedBranchId'], $scope['isConsolidated']) + $scope;
        $filename = 'trial-balance-' . $date . '.csv';

        return response()->streamDownload(function () use ($data) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, ['Trial Balance']);
            fputcsv($handle, ['As Of Date', $data['date']]);
            fputcsv($handle, ['Report Scope', $data['scopeLabel']]);
            fputcsv($handle, ['Account Type Filter', $data['accountType'] ?: 'All']);
            fputcsv($handle, []);
            fputcsv($handle, ['Account Code', 'Account Name', 'Type', 'Branch', 'Opening', 'Debit', 'Credit', 'Balance']);

            foreach ($data['rows'] as $row) {
                fputcsv($handle, [
                    $row->account_code,
                    $row->account_name,
                    ucfirst($row->account_type),
                    $row->branch_label ?? $row->branch_name,
                    number_format($row->opening_balance, 2, '.', ''),
                    number_format($row->debit, 2, '.', ''),
                    number_format($row->credit, 2, '.', ''),
                    number_format($row->final_balance, 2, '.', ''),
                ]);
            }

            fputcsv($handle, []);
            fputcsv($handle, ['Totals', '', '', '', number_format($data['openingDebits'] - $data['openingCredits'], 2, '.', ''), number_format($data['debits'], 2, '.', ''), number_format($data['credits'], 2, '.', ''), number_format($data['balanceDebits'] - $data['balanceCredits'], 2, '.', '')]);

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function exportTrialBalancePdf(Request $request)
    {
        $date = $request->filled('as_of_date') ? $request->as_of_date : now()->toDateString();
        $accountType = trim((string) $request->get('account_type'));
        $scope = $this->resolveReportScope($request);

        return view('account.reports.trial-balance-pdf', $this->buildTrialBalanceData(
            $date,
            $accountType,
            $scope['selectedBranchId'],
            $scope['isConsolidated']
        ) + $scope);
    }

    protected function buildProfitLossData(string $startDate, string $endDate, ?int $reportBranchId = null, bool $isConsolidated = false): array
    {
        $this->syncAutoDebitIncomeRecognitions();

        $incomeEntries = JournalEntry::with('glAccount')
            ->where('status', 'posted')
            ->where('account_type', 'income')
            ->when($reportBranchId, fn ($q) => $q->where('branch_id', $reportBranchId))
            ->when(!$reportBranchId && !$isConsolidated && $this->isBranchScoped(), fn ($q) => $q->where('branch_id', $this->branchId()))
            ->whereBetween('entry_date', [$startDate, $endDate])
            ->get();

        $income = $incomeEntries->sum(fn ($entry) => (float) $entry->credit - (float) $entry->debit);
        $otherIncome = $incomeEntries
            ->filter(function ($entry) {
                return ($entry->glAccount->account_name ?? null) === 'Other Income'
                    || str_starts_with((string) $entry->reference, 'AD/');
            })
            ->sum(fn ($entry) => (float) $entry->credit - (float) $entry->debit);
        $incomeBreakdown = $incomeEntries
            ->groupBy(function ($entry) {
                if (($entry->glAccount->account_name ?? null) === 'Other Income' || str_starts_with((string) $entry->reference, 'AD/')) {
                    return 'Other Income';
                }

                return $entry->glAccount->account_name
                    ?? ucfirst(str_replace('_', ' ', (string) $entry->reference))
                    ?: 'Unassigned Income';
            })
            ->map(fn ($entries, $label) => (object) [
                'label' => $label,
                'total' => $entries->sum(fn ($entry) => (float) $entry->credit - (float) $entry->debit),
            ])
            ->sortByDesc('total')
            ->values();
        $incomeDetails = $incomeEntries
            ->sortByDesc('entry_date')
            ->map(function ($entry) {
                $lineName = (($entry->glAccount->account_name ?? null) === 'Other Income' || str_starts_with((string) $entry->reference, 'AD/'))
                    ? 'Other Income'
                    : ($entry->glAccount->account_name ?? 'Unassigned Income');

                return (object) [
                    'entry_date' => $entry->entry_date,
                    'reference' => $entry->reference,
                    'line_name' => $lineName,
                    'description' => $entry->description,
                    'credit' => (float) $entry->credit,
                ];
            })
            ->values();

        $expenses = Expense::where('status', 'posted')
            ->when($reportBranchId, fn ($q) => $q->where('branch_id', $reportBranchId))
            ->when(!$reportBranchId && !$isConsolidated && $this->isBranchScoped(), fn ($q) => $q->where('branch_id', $this->branchId()))
            ->whereBetween('expense_date', [$startDate, $endDate])
            ->sum('amount');

        $netProfit = $income - $expenses;

        $expensesByCategory = Expense::where('status', 'posted')
            ->when($reportBranchId, fn ($q) => $q->where('branch_id', $reportBranchId))
            ->when(!$reportBranchId && !$isConsolidated && $this->isBranchScoped(), fn ($q) => $q->where('branch_id', $this->branchId()))
            ->whereBetween('expense_date', [$startDate, $endDate])
            ->groupBy('category')
            ->selectRaw('category, SUM(amount) as total')
            ->get();

        $incomeByBranch = $incomeEntries->groupBy('branch_id')->map(function ($entries, $branchId) {
            $branch = $branchId ? Branch::find($branchId) : null;

            return (object) [
                'branch_name' => $branch?->branch_name ?? 'Central Office',
                'income' => $entries->sum(fn ($entry) => (float) $entry->credit - (float) $entry->debit),
            ];
        });

        $expenseByBranch = Expense::where('status', 'posted')
            ->when($reportBranchId, fn ($q) => $q->where('branch_id', $reportBranchId))
            ->when(!$reportBranchId && !$isConsolidated && $this->isBranchScoped(), fn ($q) => $q->where('branch_id', $this->branchId()))
            ->whereBetween('expense_date', [$startDate, $endDate])
            ->get()
            ->groupBy('branch_id')
            ->map(fn ($entries) => (float) $entries->sum('amount'));

        $branchPerformance = collect($incomeByBranch->keys())
            ->merge($expenseByBranch->keys())
            ->unique()
            ->map(function ($branchId) use ($incomeByBranch, $expenseByBranch) {
                $branch = $branchId ? Branch::find($branchId) : null;
                $income = (float) ($incomeByBranch[$branchId]->income ?? 0);
                $expenses = (float) ($expenseByBranch[$branchId] ?? 0);

                return (object) [
                    'branch_name' => $incomeByBranch[$branchId]->branch_name ?? ($branch?->branch_name ?? 'Central Office'),
                    'income' => $income,
                    'expenses' => $expenses,
                    'net_profit' => $income - $expenses,
                ];
            })
            ->sortBy('branch_name')
            ->values();

        return compact(
            'income',
            'otherIncome',
            'incomeBreakdown',
            'incomeDetails',
            'expenses',
            'netProfit',
            'expensesByCategory',
            'branchPerformance',
            'startDate',
            'endDate'
        );
    }

    // Profit and loss report
    public function profitLossReport(Request $request)
    {
        $startDate = $request->filled('start_date') ? $request->start_date : now()->startOfYear()->toDateString();
        $endDate = $request->filled('end_date') ? $request->end_date : now()->toDateString();
        $scope = $this->resolveReportScope($request);

        return view('account.reports.profit-loss', $this->buildProfitLossData(
            $startDate,
            $endDate,
            $scope['selectedBranchId'],
            $scope['isConsolidated']
        ) + $scope);
    }

    public function exportProfitLossExcel(Request $request): StreamedResponse
    {
        $startDate = $request->filled('start_date') ? $request->start_date : now()->startOfYear()->toDateString();
        $endDate = $request->filled('end_date') ? $request->end_date : now()->toDateString();
        $scope = $this->resolveReportScope($request);
        $data = $this->buildProfitLossData($startDate, $endDate, $scope['selectedBranchId'], $scope['isConsolidated']) + $scope;
        $filename = 'profit-loss-' . $startDate . '-to-' . $endDate . '.csv';

        return response()->streamDownload(function () use ($data) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, ['Profit & Loss']);
            fputcsv($handle, ['Start Date', $data['startDate']]);
            fputcsv($handle, ['End Date', $data['endDate']]);
            fputcsv($handle, ['Report Scope', $data['scopeLabel']]);
            fputcsv($handle, ['Total Income', number_format($data['income'], 2, '.', '')]);
            fputcsv($handle, ['Other Income', number_format($data['otherIncome'], 2, '.', '')]);
            fputcsv($handle, ['Total Expenses', number_format($data['expenses'], 2, '.', '')]);
            fputcsv($handle, ['Net Profit', number_format($data['netProfit'], 2, '.', '')]);
            fputcsv($handle, []);

            fputcsv($handle, ['Income Breakdown']);
            fputcsv($handle, ['Income Line', 'Total']);
            foreach ($data['incomeBreakdown'] as $line) {
                fputcsv($handle, [$line->label, number_format($line->total, 2, '.', '')]);
            }

            fputcsv($handle, []);
            fputcsv($handle, ['Expense Breakdown']);
            fputcsv($handle, ['Expense Category', 'Total']);
            foreach ($data['expensesByCategory'] as $category) {
                fputcsv($handle, [$category->category, number_format($category->total, 2, '.', '')]);
            }

            fputcsv($handle, []);
            fputcsv($handle, ['Credit Detail']);
            fputcsv($handle, ['Date', 'Reference', 'Income Line', 'Description', 'Credit']);
            foreach ($data['incomeDetails'] as $detail) {
                fputcsv($handle, [
                    optional($detail->entry_date)->format('Y-m-d'),
                    $detail->reference,
                    $detail->line_name,
                    $detail->description,
                    number_format($detail->credit, 2, '.', ''),
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function exportProfitLossPdf(Request $request)
    {
        $startDate = $request->filled('start_date') ? $request->start_date : now()->startOfYear()->toDateString();
        $endDate = $request->filled('end_date') ? $request->end_date : now()->toDateString();
        $scope = $this->resolveReportScope($request);

        return view('account.reports.profit-loss-pdf', $this->buildProfitLossData(
            $startDate,
            $endDate,
            $scope['selectedBranchId'],
            $scope['isConsolidated']
        ) + $scope);
    }

    // Cash flow report
    public function cashFlowReport(Request $request)
    {
        $startDate = $request->filled('start_date') ? $request->start_date : now()->startOfYear()->toDateString();
        $endDate = $request->filled('end_date') ? $request->end_date : now()->toDateString();

        // Inflows
        $cashInflows = Payment::where('status', 'completed')
            ->when($this->isBranchScoped(), fn ($q) => $q->where('branch_id', $this->branchId()))
            ->whereBetween('created_at', [$startDate, $endDate])
            ->sum('amount');

        // Outflows
        $cashOutflows = Expense::where('status', 'posted')
            ->when($this->isBranchScoped(), fn ($q) => $q->where('branch_id', $this->branchId()))
            ->whereBetween('expense_date', [$startDate, $endDate])
            ->sum('amount');

        $netCashFlow = $cashInflows - $cashOutflows;

        $dailyFlow = Payment::selectRaw('DATE(created_at) as date, SUM(amount) as inflow')
            ->where('status', 'completed')
            ->when($this->isBranchScoped(), fn ($q) => $q->where('branch_id', $this->branchId()))
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        return view('account.reports.cash-flow', compact('cashInflows', 'cashOutflows', 'netCashFlow', 'dailyFlow', 'startDate', 'endDate'));
    }
}
