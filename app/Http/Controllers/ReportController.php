<?php

namespace App\Http\Controllers;

use App\Models\Admission;
use App\Models\Patient;
use App\Models\Ward;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    protected function branchId()
    {
        return auth()->user()->branch_id;
    }

    protected function isBranchScoped()
    {
        return !auth()->user()->isSuperAdmin() && !auth()->user()->isAdmin() && $this->branchId();
    }

    public function index()
    {
        $patientQuery = Patient::query()
            ->when($this->isBranchScoped(), fn ($q) => $q->where('branch_id', $this->branchId()));

        $admissionQuery = Admission::query()
            ->when($this->isBranchScoped(), fn ($q) => $q->where('branch_id', $this->branchId()));

        $paymentQuery = \App\Models\Payment::where('status', 'completed')
            ->when($this->isBranchScoped(), fn ($q) => $q->where('branch_id', $this->branchId()));

        $expenseQuery = \App\Models\Expense::where('status', 'posted')
            ->when($this->isBranchScoped(), fn ($q) => $q->where('branch_id', $this->branchId()));

        return view('reports.index', [
            'totalPatients' => (clone $patientQuery)->count(),
            'activeAdmissions' => (clone $admissionQuery)->where('status', 'active')->count(),
            'totalRevenue' => (clone $paymentQuery)->sum('amount'),
            'totalExpenses' => (clone $expenseQuery)->sum('amount'),
        ]);
    }

    // Comprehensive admissions report
    public function admissionsReport(Request $request)
    {
        $query = Admission::with('patient', 'ward')
            ->when($this->isBranchScoped(), fn ($q) => $q->where('branch_id', $this->branchId()));

        if ($request->filled('start_date')) {
            $query->whereDate('admission_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('admission_date', '<=', $request->end_date);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('ward_id')) {
            $query->where('ward_id', $request->ward_id);
        }

        $admissions = $query->orderBy('admission_date', 'desc')->paginate(20);

        // Summary statistics
        $totalAdmissions = $query->count();
        $activeAdmissions = (clone $query)->where('status', 'active')->count();
        $dischargedAdmissions = (clone $query)->where('status', 'discharged')->count();
        $totalCharges = 0;

        foreach ($admissions as $admission) {
            $totalCharges += $admission->charge;
        }

        $wards = Ward::all();

        return view('reports.admissions', compact(
            'admissions',
            'totalAdmissions',
            'activeAdmissions',
            'dischargedAdmissions',
            'totalCharges',
            'wards'
        ));
    }

    // Patient demographics report
    public function patientDemographicsReport(Request $request)
    {
        $query = Patient::query()
            ->when($this->isBranchScoped(), fn ($q) => $q->where('branch_id', $this->branchId()));

        if ($request->filled('sex')) {
            $query->where('sex', $request->sex);
        }

        if ($request->filled('age_from')) {
            $query->where('age', '>=', $request->age_from);
        }

        if ($request->filled('age_to')) {
            $query->where('age', '<=', $request->age_to);
        }

        $patients = $query->orderBy('patient_name')->paginate(20)->withQueryString();

        // Calculate statistics
        $statsQuery = Patient::query()
            ->when($this->isBranchScoped(), fn ($q) => $q->where('branch_id', $this->branchId()));
        $totalPatients = (clone $statsQuery)->count();
        $malePatients = (clone $statsQuery)->where('sex', 'M')->count();
        $femalePatients = (clone $statsQuery)->where('sex', 'F')->count();
        $otherPatients = (clone $statsQuery)->whereNotIn('sex', ['M', 'F'])->count();
        $averageAge = (clone $statsQuery)->avg('age');

        return view('reports.patient-demographics', compact(
            'patients',
            'totalPatients',
            'malePatients',
            'femalePatients',
            'otherPatients',
            'averageAge'
        ));
    }

    // Ward occupancy report
    public function wardOccupancyReport()
    {
        $wards = Ward::with(['branch', 'activeAdmissions' => function ($q) {
                if ($this->isBranchScoped()) {
                    $q->where('branch_id', $this->branchId());
                }
            }])
            ->when($this->isBranchScoped(), fn ($q) => $q->where('branch_id', $this->branchId()))
            ->orderBy('ward_name')
            ->get();

        $wardData = $wards->map(function ($ward) {
            $capacity = max((int) $ward->capacity, 0);
            $occupied = $this->isBranchScoped()
                ? $ward->activeAdmissions->count()
                : $ward->activeAdmissions()->count();
            $available = max($capacity - $occupied, 0);
            $occupancyRate = $capacity > 0 ? round(($occupied / $capacity) * 100, 2) : 0;

            return [
                'ward' => $ward,
                'capacity' => $capacity,
                'occupied' => $occupied,
                'available' => $available,
                'occupancy_rate' => $occupancyRate,
            ];
        });

        return view('reports.ward-occupancy', compact('wardData'));
    }

    // Revenue report
    public function revenueReport(Request $request)
    {
        $startDate = $request->filled('start_date') ? $request->start_date : now()->startOfMonth();
        $endDate = $request->filled('end_date') ? $request->end_date : now();

        $paymentsQuery = \App\Models\Payment::where('status', 'completed')
            ->when($this->isBranchScoped(), fn ($q) => $q->where('branch_id', $this->branchId()))
            ->whereBetween('created_at', [$startDate, $endDate])
            ->with(['patient', 'cashier'])
            ->orderBy('created_at', 'desc');

        $payments = (clone $paymentsQuery)->paginate(20);
        $allPayments = (clone $paymentsQuery)->get();

        $totalRevenue = $allPayments->sum('amount');
        $cashRevenue = $allPayments->where('payment_type', 'cash')->sum('amount');
        $bankRevenue = $allPayments->where('payment_type', 'bank_transfer')->sum('amount');
        $chequeRevenue = $allPayments->where('payment_type', 'check')->sum('amount');

        $dailyRevenue = $allPayments
            ->groupBy(fn ($payment) => $payment->created_at->format('Y-m-d'))
            ->map(fn ($dayPayments) => [
                'total' => $dayPayments->sum('amount'),
                'count' => $dayPayments->count(),
            ]);

        $recentPayments = $payments;

        return view('reports.revenue', compact(
            'payments',
            'totalRevenue',
            'cashRevenue',
            'bankRevenue',
            'chequeRevenue',
            'dailyRevenue',
            'recentPayments',
            'startDate',
            'endDate'
        ));
    }
}
