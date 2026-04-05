<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Patient;
use App\Models\Payment;
use App\Models\Admission;
use App\Models\Ward;
use App\Models\JournalEntry;
use App\Models\Expense;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $branchId = $user->branch_id;
        $isBranchScoped = !$user->isSuperAdmin() && !$user->isAdmin() && $branchId;

        // Common dashboard data
        $data = [];

        $usersQuery = User::query();
        $patientsQuery = Patient::query();
        $paymentsQuery = Payment::query();
        $admissionsQuery = Admission::query();
        $expensesQuery = Expense::query();
        $journalEntriesQuery = JournalEntry::query();

        if ($isBranchScoped) {
            $usersQuery->where('branch_id', $branchId);
            $patientsQuery->where('branch_id', $branchId);
            $paymentsQuery->where('branch_id', $branchId);
            $admissionsQuery->where('branch_id', $branchId);
            $expensesQuery->where('branch_id', $branchId);
            $journalEntriesQuery->where('branch_id', $branchId);
        }

        if ($user->isSuperAdmin() || $user->isAdmin()) {
            // Admin dashboard
            $data['total_users'] = $usersQuery->count();
            $data['active_users'] = (clone $usersQuery)->where('is_active', true)->count();
            $data['total_patients'] = $patientsQuery->count();
            $data['total_wards'] = Ward::count();
            [$data['patient_owing_count'], $data['patient_owing_amount']] = $this->patientOwingMetrics($patientsQuery);
        }

        if ($user->isCareStaff() || $user->isAdmin() || $user->isSuperAdmin() || $user->isSuperUser()) {
            // Care staff dashboard
            $data['total_patients'] = $patientsQuery->count();
            $data['active_admissions'] = (clone $admissionsQuery)->where('status', 'active')->count();
            $data['new_patients_today'] = (clone $patientsQuery)->whereDate('date_opened', today())->count();
        }

        if ($user->isCashier() || $user->isAdmin() || $user->isSuperAdmin() || $user->isSuperUser()) {
            // Cashier dashboard
            $data['today_payments'] = (clone $paymentsQuery)->whereDate('created_at', today())->sum('amount');
            $data['total_wallet_balance'] = \DB::table('patient_wallets')
                ->join('patients', 'patients.id', '=', 'patient_wallets.patient_id')
                ->when($isBranchScoped, fn ($q) => $q->where('patients.branch_id', $branchId))
                ->sum('patient_wallets.balance');
            [$data['patient_owing_count'], $data['patient_owing_amount']] = $this->patientOwingMetrics($patientsQuery);
            $data['occupied_beds'] = (clone $admissionsQuery)->where('status', 'active')->count();
        }

        if ($user->isAccountStaff() || $user->isAdmin() || $user->isSuperAdmin() || $user->isSuperUser()) {
            // Account dashboard
            $data['total_income'] = (clone $paymentsQuery)->where('status', 'completed')->sum('amount');
            $data['total_expenses'] = (clone $expensesQuery)->where('status', 'posted')->sum('amount');
            $data['journal_entries_count'] = (clone $journalEntriesQuery)->where('status', 'posted')->count();
            $data['net_profit'] = ($data['total_income'] ?? 0) - ($data['total_expenses'] ?? 0);
        }

        return view('dashboard', $data);
    }

    protected function patientOwingMetrics($patientsQuery): array
    {
        $patients = (clone $patientsQuery)
            ->with(['wallet', 'activeAdmission'])
            ->where('is_active', true)
            ->get();

        $negativeWallets = $patients->filter(fn ($patient) => $patient->walletNetBalance() < 0);

        return [
            $negativeWallets->count(),
            round($negativeWallets->sum(fn ($patient) => abs($patient->walletNetBalance())), 2),
        ];
    }
}
