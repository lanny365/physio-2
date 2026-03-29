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
use Illuminate\Support\Collection;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AccountController extends Controller
{
    protected function buildTrialBalanceData(string $date, string $accountType = ''): array
    {
        $this->syncAutoDebitIncomeRecognitions();
        $this->syncPatientDepositLiabilityRecognitions();

        $accountQuery = GlAccount::with('branch')
            ->when($this->isBranchScoped(), fn ($q) => $q->where(function ($sub) {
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
            ->when($this->isBranchScoped(), fn ($q) => $q->where('branch_id', $this->branchId()))
            ->whereDate('entry_date', '<', $date)
            ->groupBy('gl_account_id')
            ->get()
            ->keyBy('gl_account_id');

        $movementSummary = JournalEntry::selectRaw('gl_account_id, SUM(debit) as total_debit, SUM(credit) as total_credit')
            ->where('status', 'posted')
            ->whereIn('gl_account_id', $accountIds)
            ->when($this->isBranchScoped(), fn ($q) => $q->where('branch_id', $this->branchId()))
            ->whereDate('entry_date', '<=', $date)
            ->groupBy('gl_account_id')
            ->get()
            ->keyBy('gl_account_id');

        $rows = $accounts->map(function ($account) use ($openingSummary, $movementSummary) {
            $opening = $openingSummary->get($account->id);
            $movement = $movementSummary->get($account->id);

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
                'branch_name' => $account->branch->branch_name ?? 'Central Office',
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

    public function glSetup()
    {
        $branches = Branch::where('is_active', true)
            ->when($this->isBranchScoped(), fn ($q) => $q->where('id', $this->branchId()))
            ->orderBy('branch_name')
            ->get();

        $glAccounts = GlAccount::with('branch')
            ->when($this->isBranchScoped(), fn ($q) => $q->where(function ($sub) {
                $sub->where('branch_id', $this->branchId())->orWhereNull('branch_id');
            }))
            ->orderBy('account_code')
            ->get();

        return view('accounting.gl-accounts.index', compact('branches', 'glAccounts'));
    }

    public function storeGlAccount(Request $request)
    {
        $validated = $request->validate([
            'branch_id' => 'nullable|exists:branches,id',
            'account_code' => 'required|string|max:50',
            'account_name' => 'required|string|max:255',
            'account_type' => 'required|in:asset,liability,equity,income,expense',
            'description' => 'nullable|string',
        ]);

        if ($this->isBranchScoped()) {
            $validated['branch_id'] = $this->branchId();
        }

        if (!empty($validated['branch_id'])) {
            $branch = Branch::findOrFail($validated['branch_id']);
            $prefix = strtoupper($branch->branch_code);
            $normalizedCode = strtoupper(trim($validated['account_code']));
            $validated['account_code'] = str_starts_with($normalizedCode, $prefix . '-')
                ? $normalizedCode
                : $prefix . '-' . ltrim($normalizedCode, '-');
        } else {
            $validated['account_code'] = strtoupper(trim($validated['account_code']));
        }

        if (GlAccount::where('account_code', $validated['account_code'])->exists()) {
            return back()
                ->withErrors(['account_code' => 'The generated account code already exists.'])
                ->withInput();
        }

        GlAccount::create($validated);

        return redirect()->route('account.gl-setup.index')->with('success', 'GL account saved successfully.');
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

        $patients = Patient::with(['wallet', 'branch', 'activeAdmission'])
            ->where('is_active', true)
            ->when($this->isBranchScoped(), fn ($q) => $q->where('branch_id', $this->branchId()))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('patient_name', 'like', '%' . $search . '%')
                        ->orWhere('card_number', 'like', '%' . $search . '%');
                });
            })
            ->orderBy('patient_name')
            ->paginate(15);

        return view('accounting.reports.patient-wallet-overview', compact('patients', 'search'));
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
        $patients = Patient::with(['wallet', 'branch'])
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

            if ($incomeAccount && (int) $wallet->income_gl_account_id !== (int) $incomeAccount->id) {
                $wallet->income_gl_account_id = $incomeAccount->id;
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

            foreach (CarbonPeriod::create($startDate->copy()->startOfDay(), now()->startOfDay()) as $date) {
                $dateKey = $date->toDateString();
                $recognizedTotal += $dailyDebit;

                if (isset($existingDateMap[$dateKey])) {
                    continue;
                }

                $reference = sprintf(
                    'AD/%s/%07d',
                    $date->format('y'),
                    ((int) $patient->id * 1000) + ((int) $date->dayOfYear)
                );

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

                JournalEntry::firstOrCreate([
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
            }

            if (round((float) $wallet->recognized_debit_amount, 2) !== round($recognizedTotal, 2)) {
                $wallet->recognized_debit_amount = $recognizedTotal;
                $wallet->save();
            }
        }
    }

    protected function syncPatientDepositLiabilityRecognitions(): void
    {
        $payments = Payment::with(['patient.wallet', 'branch'])
            ->where('status', 'completed')
            ->when($this->isBranchScoped(), fn ($q) => $q->where('branch_id', $this->branchId()))
            ->orderBy('created_at')
            ->get();

        foreach ($payments as $payment) {
            $wallet = $payment->patient?->wallet;

            if (!$wallet) {
                continue;
            }

            $liabilityAccount = Payment::ensurePatientDepositLiabilityAccount($payment->branch_id);

            if ($liabilityAccount && (int) $wallet->liability_gl_account_id !== (int) $liabilityAccount->id) {
                $wallet->liability_gl_account_id = $liabilityAccount->id;
                $wallet->save();
            }

            JournalEntry::updateOrCreate([
                'reference' => $payment->payment_reference,
                'account_type' => 'liability',
            ], [
                'branch_id' => $payment->branch_id,
                'user_id' => $payment->cashier_id ?: auth()->id(),
                'gl_account_id' => $liabilityAccount?->id,
                'entry_date' => ($payment->created_at ?? now())->toDateString(),
                'description' => 'Patient deposit liability recognized for ' . ($payment->patient->patient_name ?? 'patient'),
                'debit' => 0,
                'credit' => $payment->amount,
                'status' => 'posted',
            ]);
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

    public function chartOfAccounts(Request $request)
    {
        $search = trim((string) $request->get('search'));
        $accountType = trim((string) $request->get('account_type'));

        $glAccounts = GlAccount::with('branch')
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
            ->when($accountType !== '', fn ($q) => $q->where('account_type', $accountType))
            ->orderBy('account_type')
            ->orderBy('account_code')
            ->paginate(20)
            ->withQueryString();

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
        ];

        return view('account.reports.chart-of-accounts', compact('glAccounts', 'search', 'accountType', 'totals'));
    }

    // Balance sheet
    public function balanceSheet(Request $request)
    {
        $this->syncPatientDepositLiabilityRecognitions();

        $date = $request->filled('as_of_date') ? $request->as_of_date : now()->toDateString();

        // Assets
        $cashPayments = Payment::where('payment_type', 'cash')
            ->when($this->isBranchScoped(), fn ($q) => $q->where('branch_id', $this->branchId()))
            ->whereDate('created_at', '<=', $date)
            ->sum('amount');

        $bankPayments = Payment::where('payment_type', 'bank_transfer')
            ->when($this->isBranchScoped(), fn ($q) => $q->where('branch_id', $this->branchId()))
            ->whereDate('created_at', '<=', $date)
            ->sum('amount');

        $totalAssets = $cashPayments + $bankPayments;

        $patientDepositLiability = Payment::where('status', 'completed')
            ->when($this->isBranchScoped(), fn ($q) => $q->where('branch_id', $this->branchId()))
            ->whereDate('created_at', '<=', $date)
            ->sum('amount');

        return view('account.reports.balance-sheet', compact('totalAssets', 'patientDepositLiability', 'cashPayments', 'bankPayments', 'date'));
    }

    // Trial balance
    public function trialBalance(Request $request)
    {
        $date = $request->filled('as_of_date') ? $request->as_of_date : now()->toDateString();
        $accountType = trim((string) $request->get('account_type'));
        return view('account.reports.trial-balance', $this->buildTrialBalanceData($date, $accountType));
    }

    public function exportTrialBalanceExcel(Request $request): StreamedResponse
    {
        $date = $request->filled('as_of_date') ? $request->as_of_date : now()->toDateString();
        $accountType = trim((string) $request->get('account_type'));
        $data = $this->buildTrialBalanceData($date, $accountType);
        $filename = 'trial-balance-' . $date . '.csv';

        return response()->streamDownload(function () use ($data) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, ['Trial Balance']);
            fputcsv($handle, ['As Of Date', $data['date']]);
            fputcsv($handle, ['Account Type Filter', $data['accountType'] ?: 'All']);
            fputcsv($handle, []);
            fputcsv($handle, ['Account Code', 'Account Name', 'Type', 'Branch', 'Opening', 'Debit', 'Credit', 'Balance']);

            foreach ($data['rows'] as $row) {
                fputcsv($handle, [
                    $row->account_code,
                    $row->account_name,
                    ucfirst($row->account_type),
                    $row->branch_name,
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

        return view('account.reports.trial-balance-pdf', $this->buildTrialBalanceData($date, $accountType));
    }

    protected function buildProfitLossData(string $startDate, string $endDate): array
    {
        $this->syncAutoDebitIncomeRecognitions();

        $incomeEntries = JournalEntry::with('glAccount')
            ->where('status', 'posted')
            ->where('account_type', 'income')
            ->when($this->isBranchScoped(), fn ($q) => $q->where('branch_id', $this->branchId()))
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
            ->when($this->isBranchScoped(), fn ($q) => $q->where('branch_id', $this->branchId()))
            ->whereBetween('expense_date', [$startDate, $endDate])
            ->sum('amount');

        $netProfit = $income - $expenses;

        $expensesByCategory = Expense::where('status', 'posted')
            ->when($this->isBranchScoped(), fn ($q) => $q->where('branch_id', $this->branchId()))
            ->whereBetween('expense_date', [$startDate, $endDate])
            ->groupBy('category')
            ->selectRaw('category, SUM(amount) as total')
            ->get();

        return compact(
            'income',
            'otherIncome',
            'incomeBreakdown',
            'incomeDetails',
            'expenses',
            'netProfit',
            'expensesByCategory',
            'startDate',
            'endDate'
        );
    }

    // Profit and loss report
    public function profitLossReport(Request $request)
    {
        $startDate = $request->filled('start_date') ? $request->start_date : now()->startOfYear()->toDateString();
        $endDate = $request->filled('end_date') ? $request->end_date : now()->toDateString();

        return view('account.reports.profit-loss', $this->buildProfitLossData($startDate, $endDate));
    }

    public function exportProfitLossExcel(Request $request): StreamedResponse
    {
        $startDate = $request->filled('start_date') ? $request->start_date : now()->startOfYear()->toDateString();
        $endDate = $request->filled('end_date') ? $request->end_date : now()->toDateString();
        $data = $this->buildProfitLossData($startDate, $endDate);
        $filename = 'profit-loss-' . $startDate . '-to-' . $endDate . '.csv';

        return response()->streamDownload(function () use ($data) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, ['Profit & Loss']);
            fputcsv($handle, ['Start Date', $data['startDate']]);
            fputcsv($handle, ['End Date', $data['endDate']]);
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

        return view('account.reports.profit-loss-pdf', $this->buildProfitLossData($startDate, $endDate));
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
