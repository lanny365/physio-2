<?php

namespace App\Http\Controllers;

use App\Models\Admission;
use App\Models\Patient;
use App\Models\Role;
use App\Models\User;
use App\Models\Ward;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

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
        $query = Admission::with(['patient.branch', 'ward', 'branch'])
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

        if ($request->filled('patient')) {
            $patientSearch = trim((string) $request->patient);
            $query->whereHas('patient', function ($patientQuery) use ($patientSearch) {
                $patientQuery->where('patient_name', 'like', '%' . $patientSearch . '%')
                    ->orWhere('card_number', 'like', '%' . $patientSearch . '%');
            });
        }

        $summaryQuery = clone $query;
        $admissions = (clone $query)->orderBy('admission_date', 'desc')->paginate(20)->withQueryString();

        // Summary statistics
        $totalAdmissions = (clone $summaryQuery)->count();
        $activeAdmissions = (clone $summaryQuery)->where('status', 'active')->count();
        $dischargedAdmissions = (clone $summaryQuery)->where('status', 'discharged')->count();
        $cancelledAdmissions = (clone $summaryQuery)->where('status', 'cancelled')->count();

        $wards = Ward::when($this->isBranchScoped(), fn ($q) => $q->where('branch_id', $this->branchId()))
            ->orderBy('ward_name')
            ->get();

        return view('reports.admissions', compact(
            'admissions',
            'totalAdmissions',
            'activeAdmissions',
            'dischargedAdmissions',
            'cancelledAdmissions',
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

    public function trainingManual()
    {
        return view('reports.training-manual', $this->buildTrainingManualData() + [
            'isPdf' => false,
        ]);
    }

    public function exportTrainingManualPdf()
    {
        @set_time_limit(300);
        @ini_set('max_execution_time', '300');

        $data = $this->buildTrainingManualData() + [
            'isPdf' => true,
        ];

        if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class) && class_exists(\Dompdf\Dompdf::class)) {
            $path = $this->ensureTrainingManualPdfCache($data);

            return response()->download(
                $path,
                basename($path),
                ['Content-Type' => 'application/pdf']
            );
        }

        return view('reports.training-manual-pdf', $data);
    }

    protected function ensureTrainingManualPdfCache(array $data): string
    {
        $user = auth()->user();
        $directory = storage_path('app/training-manuals');

        if (! File::isDirectory($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        $signature = substr(md5(json_encode([
            'user_id' => $user?->id,
            'role' => $data['roleSummary']['role_label'] ?? null,
            'branch' => $data['roleSummary']['branch_label'] ?? null,
            'scope' => $data['roleSummary']['scope_label'] ?? null,
            'permissions' => $data['roleSummary']['can_do'] ?? [],
            'version' => $data['manualMeta']['version'] ?? '1.0',
            'date' => now()->format('Y-m-d'),
        ])), 0, 12);

        $path = $directory . DIRECTORY_SEPARATOR . 'physio-fit-training-manual-user-' . ($user?->id ?? 'guest') . '-' . $signature . '.pdf';
        $fallbackPath = base_path('physio-fit-training-manual-' . now()->format('Y-m-d') . '.pdf');

        if (File::exists($path) && File::size($path) > 0) {
            return $path;
        }

        if (File::exists($fallbackPath) && File::size($fallbackPath) > 0) {
            File::copy($fallbackPath, $path);
            return $path;
        }

        $content = \Barryvdh\DomPDF\Facade\Pdf::loadView('reports.training-manual-pdf', $data)
            ->setPaper('a4')
            ->output();

        File::put($path, $content);

        return $path;
    }

    protected function buildTrainingManualData(): array
    {
        $user = auth()->user();
        $roleProfile = User::permissionMatrix()[optional($user->role)->name] ?? [];
        $roleLabel = $roleProfile['label'] ?? str(optional($user->role)->name ?? 'User')->replace('_', ' ')->title();
        $allowedPermissions = $this->orderedPermissionLabels($user->effectiveAllowedPermissions());
        $sectionDefinitions = $this->trainingManualSectionDefinitions();
        $roleManuals = $this->buildRoleTrainingManuals();
        $scopeLabel = $this->isBranchScoped()
            ? (($user->branch?->branch_name ?? 'Current Branch') . ' operating scope')
            : 'full organization operating scope';

        $manualSections = collect($sectionDefinitions)
            ->filter(fn ($section) => $this->userMatchesManualSection($user, $section['required_permissions'] ?? []))
            ->map(function ($section) {
                return [
                    'title' => $section['title'],
                    'summary' => $section['summary'],
                    'steps' => $section['steps'],
                    'tips' => $section['tips'],
                ];
            })
            ->values()
            ->all();

        $snapshotCards = collect($sectionDefinitions)
            ->filter(fn ($section) => !empty($section['snapshot']) && $this->userMatchesManualSection($user, $section['required_permissions'] ?? []))
            ->map(fn ($section) => $section['snapshot'])
            ->prepend(
                collect($roleManuals)
                    ->map(fn ($manual) => $manual['snapshot'])
                    ->first()
                ?? [
                    'title' => 'Role Snapshot',
                    'caption' => 'Role-based access snapshot.',
                    'items' => ['Role access', 'Assigned modules', 'Daily controls', 'Expected outputs'],
                ]
            )
            ->prepend([
                'title' => 'Your Access Snapshot',
                'caption' => "This manual is prepared for the {$roleLabel} role and only highlights the workflows this user can perform within {$scopeLabel}.",
                'items' => collect($allowedPermissions)->take(4)->values()->all() ?: ['No active permissions assigned'],
            ])
            ->take(6)
            ->values()
            ->all();

        return [
            'manualMeta' => [
                'title' => 'Physio Fit Training Manual',
                'subtitle' => 'Detailed role-based guide explaining what Super Admin, Super User, Admin, Care Staff, and Cashier users can access and what each role is expected to do in the software.',
                'generated_on' => now()->format('F d, Y'),
                'scope' => $scopeLabel,
                'version' => '1.0',
            ],
            'beginnerOverview' => [
                'heading' => 'Beginner Software Guide',
                'intro' => 'This page is written for first-time users. It explains what each major function in Physio Fit does, where to find it, when to use it, and the basic steps to follow so staff can work correctly without guessing.',
                'download_note' => 'Use the download button on this page whenever you need an offline copy for training, handover, supervision, or printing.',
            ],
            'quickStartChecklist' => [
                'Start with the role chapter that matches the staff member being trained.',
                'Use the snapshot panel under each role to recognize the key screen layout before live work begins.',
                'Review the access list first so each person understands what menus and cards should appear for them.',
                'Walk the trainee through the daily tasks for that role before moving into reports or exception handling.',
                'Use the current account profile section to confirm whether a live user has been configured correctly.',
            ],
            'roleSummary' => [
                'role_label' => $roleLabel,
                'branch_label' => $user->branch?->branch_name ?? 'All Branches',
                'scope_label' => $scopeLabel,
                'can_do' => $allowedPermissions,
                'restricted' => $this->orderedPermissionLabels(array_values(array_diff(User::allPermissionLabels(), $allowedPermissions))),
            ],
            'applicationModules' => $this->buildApplicationModuleGuide(),
            'softwareFunctions' => $this->buildSoftwareFunctionGuide(),
            'roleManuals' => $roleManuals,
            'snapshotCards' => $snapshotCards,
            'manualSections' => array_merge($manualSections, [$this->buildTrainingManualClosingSection($user)]),
        ];
    }

    protected function orderedPermissionLabels(array $permissions): array
    {
        return array_values(array_intersect(User::allPermissionLabels(), array_values(array_unique($permissions))));
    }

    protected function userMatchesManualSection(User $user, array $requiredPermissions): bool
    {
        return empty($requiredPermissions) || $user->hasAnyPermission($requiredPermissions);
    }

    protected function buildTrainingManualChecklist(User $user, array $sectionDefinitions): array
    {
        return collect($sectionDefinitions)
            ->filter(fn ($section) => $this->userMatchesManualSection($user, $section['required_permissions'] ?? []))
            ->flatMap(fn ($section) => $section['checklist'] ?? [])
            ->unique()
            ->take(5)
            ->values()
            ->all();
    }

    protected function buildTrainingManualClosingSection(User $user): array
    {
        $steps = ['Review your dashboard cards and close the day only after the items related to your role are complete.'];

        if ($user->hasAnyPermission(['Make payment', 'Patient wallets', 'Payment report'])) {
            $steps[] = 'Confirm every cashier transaction is posted to the correct branch bank or POS GL before ending your shift.';
        }

        if ($user->hasAnyPermission(['Journal entry', 'Expenses', 'Budgets', 'GL setup', 'Cash and accounting reports'])) {
            $steps[] = 'Run patient wallet, trial balance, profit and loss, and any branch reconciliation checks required for your office.';
        }

        if ($user->hasAnyPermission(['Manage patients', 'Admissions', 'Patient report'])) {
            $steps[] = 'Review new registrations, active admissions, and patients with negative balances or urgent follow-up needs.';
        }

        if ($user->hasAnyPermission(['System setup', 'Full system setup', 'User management', 'All user management', 'Branch user management'])) {
            $steps[] = 'Check setup changes, user status changes, and communication dispatch failures before handover.';
        }

        $steps[] = 'Escalate any missing setup records, failed messages, unmatched balances, or blocked screens immediately.';

        return [
            'title' => 'Daily Control Checklist',
            'summary' => 'This close-out section is tailored to the workflows available to the current user, so staff only review controls tied to their actual responsibilities.',
            'steps' => $steps,
            'tips' => [
                'Use the PDF version when you need a handover copy, audit pack, or printed training reference.',
                'If a task appears here but the menu is missing, review the user role, branch, and permission settings before processing live work.',
            ],
        ];
    }

    protected function buildRoleTrainingManuals(): array
    {
        $definitions = [
            Role::SUPER_ADMIN => [
                'scope' => 'Works across the full organization and can control setup, users, branches, reports, and operational oversight.',
                'navigation_paths' => [
                    'Dashboard -> clickable control cards for users, patients, admissions, owing patients, accounting, and training',
                    'Sidebar -> User Management',
                    'Sidebar -> Ward Management',
                    'Sidebar -> System Setup',
                    'Sidebar -> Financial Reports -> Chart of Account, Balance Sheet, Trial Balance, Profit & Loss, Cash Flow',
                    'Sidebar -> Reports -> Reports & Analytics or Training Manual',
                    'Sidebar -> Audit Trail',
                ],
                'daily_tasks' => [
                    'Complete branch, pricing, bank or POS, cashier, SMS or email, range billing, and GL setup before transactions go live.',
                    'Create users, assign branches and roles, grant or restrict permissions, and deactivate accounts when staff should no longer sign in.',
                    'Monitor consolidated dashboards, owing-patient cards, communication dispatches, and major exception reports.',
                    'Review branch and consolidated financial reports such as chart of accounts, trial balance, balance sheet, profit and loss, and cash flow.',
                ],
                'screen_access' => [
                    'Dashboard and all clickable control cards',
                    'System Setup including GL hierarchy and communication templates',
                    'User Directory, user control access, and edit permission cards',
                    'Patient, cashier, physiotherapy, and accounting modules across branches',
                    'Reports, PDF exports, and communication dispatch log',
                ],
                'snapshot' => [
                    'title' => 'Super Admin Snapshot',
                    'caption' => 'Super Admin users work from the widest control view, combining setup, users, operations, accounting, and monitoring.',
                    'items' => ['Full setup cards', 'User access control', 'Consolidated reports', 'Exception monitoring'],
                ],
            ],
            Role::SUPER_USER => [
                'scope' => 'Works as a high-level branch operations controller with access to users, care, cashier, physiotherapy, and accounting tools.',
                'navigation_paths' => [
                    'Dashboard -> branch operations cards and exception cards',
                    'Sidebar -> User Management',
                    'Sidebar -> Manage Patients',
                    'Sidebar -> Admissions',
                    'Sidebar -> Physio Assessments or Patient Medical History or Physio Billing',
                    'Sidebar -> Make Payment or Patient Wallets or Payment Report',
                    'Sidebar -> Financial Reports',
                    'Sidebar -> Reports -> Reports & Analytics',
                ],
                'daily_tasks' => [
                    'Manage branch-level users and confirm staff are attached to the right branch and role.',
                    'Coordinate patient registration, admissions, cashier activity, and physiotherapy flow for the branch.',
                    'Review accounting tools and branch reports to catch funding or operational issues early.',
                    'Escalate setup or organization-wide changes to Admin or Super Admin when they exceed branch authority.',
                ],
                'screen_access' => [
                    'Dashboard and branch operations cards',
                    'Branch user management and permission review',
                    'Patient registration, admissions, cashier, physiotherapy, and accounting tools',
                    'Wallet, ledger, trial balance, profit and loss, and related branch reports',
                ],
                'snapshot' => [
                    'title' => 'Super User Snapshot',
                    'caption' => 'Super User combines branch supervision with operational access across care, cashier, physiotherapy, and accounting.',
                    'items' => ['Branch user control', 'Patient operations', 'Cashier flow', 'Accounting tools'],
                ],
            ],
            Role::ADMIN => [
                'scope' => 'Works as an administrative controller with user management, ward management, system setup, accounting reports, and physio oversight.',
                'navigation_paths' => [
                    'Dashboard -> admin cards for wards, accounting, physio, and reports',
                    'Sidebar -> User Management',
                    'Sidebar -> Ward Management',
                    'Sidebar -> System Setup',
                    'Sidebar -> Physio Assessments or Patient Medical History or Physio Billing',
                    'Sidebar -> Financial Reports',
                    'Sidebar -> Reports -> Reports & Analytics',
                    'Sidebar -> Audit Trail',
                ],
                'daily_tasks' => [
                    'Maintain ward structure, user records, and the setup items needed for the branch or organization to operate correctly.',
                    'Review physiotherapy access and operational exceptions that need management follow-up.',
                    'Use accounting and report screens to monitor revenue, expenses, balances, and branch performance.',
                    'Support Super Admin with compliance checks, report preparation, and user access reviews.',
                ],
                'screen_access' => [
                    'User Directory and role assignment screens',
                    'Ward management and system setup screens',
                    'Accounting reports, dashboards, and financial exports',
                    'Physio module access and operational report pages',
                ],
                'snapshot' => [
                    'title' => 'Admin Snapshot',
                    'caption' => 'Admin users combine people management, ward control, setup maintenance, and report review from one working space.',
                    'items' => ['User directory', 'Ward control', 'System setup', 'Accounting reports'],
                ],
            ],
            Role::CARE_STAFF => [
                'scope' => 'Works mainly on patient onboarding, admissions, and patient reporting within the assigned branch.',
                'navigation_paths' => [
                    'Dashboard -> patient and admission cards',
                    'Sidebar -> Manage Patients',
                    'Sidebar -> Admissions',
                    'Sidebar -> Patient Report',
                    'Sidebar -> Reports -> Admitted & Discharged Patients, Patient Demographics, or Ward Occupancy',
                ],
                'daily_tasks' => [
                    'Register patients with the correct identity details, referrer information, and notification preferences.',
                    'Create admissions, update ward placement, and change patient status when a case is active, discharged, or cancelled.',
                    'Use patient reports to track operational follow-up, missing information, and cases needing escalation.',
                    'Coordinate with cashier or physiotherapy staff when a patient cannot proceed because of account or treatment issues.',
                ],
                'screen_access' => [
                    'Patient registration and patient profile screens',
                    'Admissions and ward assignment workflows',
                    'Patient report and operational follow-up views',
                ],
                'snapshot' => [
                    'title' => 'Care Staff Snapshot',
                    'caption' => 'Care Staff focus on patient onboarding, admission handling, and patient reporting for daily clinical operations.',
                    'items' => ['Patient registration', 'Admissions', 'Ward assignment', 'Patient report'],
                ],
            ],
            Role::CASHIER => [
                'scope' => 'Works on payment collection, branch bank or POS posting, wallet control, receipts, and payment reporting.',
                'navigation_paths' => [
                    'Dashboard -> Make Payment or owing-patient related cards',
                    'Sidebar -> Make Payment',
                    'Sidebar -> Patient Wallets',
                    'Sidebar -> Payment Report',
                    'Receipt flow -> open saved payment and print receipt',
                ],
                'daily_tasks' => [
                    'Select the patient, collect the deposit, choose the correct branch bank or POS GL, and save the payment.',
                    'Print receipts and re-open payment records when proof of collection is required.',
                    'Review patient wallet balances, especially negative balances or owing patients that need urgent attention.',
                    'Use payment reports to confirm all collections were posted to the correct branch channel before close of day.',
                ],
                'screen_access' => [
                    'Make Payment and payment history screens',
                    'Patient wallet overview and payment report',
                    'Receipt printing and collection review pages',
                    'Dashboard cards related to owing patients or cashier monitoring',
                ],
                'snapshot' => [
                    'title' => 'Cashier Snapshot',
                    'caption' => 'Cashier users work from the payment workflow, wallet checks, receipts, and end-of-day collection control.',
                    'items' => ['Make payment', 'Branch bank or POS', 'Receipt output', 'Wallet and payment report'],
                ],
            ],
        ];

        return collect($definitions)
            ->map(function (array $definition, string $roleKey) {
                $roleProfile = User::permissionMatrix()[$roleKey] ?? ['label' => str($roleKey)->replace('_', ' ')->title(), 'allowed' => []];
                $allowed = $this->orderedPermissionLabels(User::defaultExpandedAllowedPermissionsForRole($roleKey));
                $restricted = $this->orderedPermissionLabels(array_values(array_diff(User::allPermissionLabels(), $allowed)));

                return [
                    'role_label' => $roleProfile['label'],
                    'scope' => $definition['scope'],
                    'access_labels' => $this->orderedPermissionLabels($roleProfile['allowed'] ?? []),
                    'allowed_permissions' => $allowed,
                    'restricted_permissions' => $restricted,
                    'navigation_paths' => $definition['navigation_paths'],
                    'screen_access' => $definition['screen_access'],
                    'daily_tasks' => $definition['daily_tasks'],
                    'snapshot' => $definition['snapshot'],
                ];
            })
            ->values()
            ->all();
    }

    protected function buildApplicationModuleGuide(): array
    {
        return [
            [
                'title' => 'Dashboard',
                'navigation' => 'Sidebar -> Dashboard',
                'summary' => 'The dashboard is the daily launch point. It shows role-based cards, live totals, alerts, and direct links to the pages people use most.',
                'beginner_use' => 'Start here after login to confirm your branch, review alerts, and open the task you need without searching through menus.',
                'items' => [
                    'Users, wards, patients, admissions, accounting, and physiotherapy cards open their detailed screens.',
                    'The Patients Owing card highlights patients with negative wallet balances.',
                    'Training and report shortcuts help users move quickly into guidance or analysis.',
                ],
            ],
            [
                'title' => 'User Management',
                'navigation' => 'Sidebar -> User Management',
                'summary' => 'User Management controls account status, branch assignment, role assignment, and permission restrictions or grants.',
                'beginner_use' => 'Use this area only when you are responsible for staff setup or access control.',
                'items' => [
                    'User Control Access is used to activate, deactivate, or delete a user.',
                    'User Permission is used to assign branch and role.',
                    'Edit Permission is used to allow or restrict specific access items per user.',
                ],
            ],
            [
                'title' => 'System Setup',
                'navigation' => 'Sidebar -> System Setup',
                'summary' => 'System Setup stores the master records the application needs before live transactions can work correctly.',
                'beginner_use' => 'Use this before live work starts or whenever core setup records change, such as a new branch, cashier point, price list, or GL mapping.',
                'items' => [
                    'Branch Setup defines the operating locations.',
                    'Client Price Setup controls billing rules and pricing windows.',
                    'Bank / POS Setup links collection points to GL accounts.',
                    'Cashier Setup attaches cashier users to the right setup records.',
                    'SMS / Email Setup holds provider details and standard message templates.',
                    'Range Billing Setup and GL Account Setup define billing ranges and the chart structure.',
                ],
            ],
            [
                'title' => 'Patient Management',
                'navigation' => 'Sidebar -> Manage Patients',
                'summary' => 'Patient Management creates and maintains patient bio-data, contact details, referrer information, and notification preferences.',
                'beginner_use' => 'Use this whenever a new patient is being registered or when an existing patient record needs correction.',
                'items' => [
                    'New patient registration captures the details needed for care, cashier, and reporting workflows.',
                    'Birthday and referral message information is taken from patient and referrer fields.',
                    'Patient records feed wallet, admission, and reporting processes across the app.',
                ],
            ],
            [
                'title' => 'Admissions and Care',
                'navigation' => 'Sidebar -> Admissions or Sidebar -> Patient Report',
                'summary' => 'Admissions and Care pages track ward use, admission status, patient movement, and operational follow-up items.',
                'beginner_use' => 'Use this after patient registration when the patient is being admitted, moved, discharged, or reviewed operationally.',
                'items' => [
                    'Care staff can admit, discharge, or cancel patient cases as workflow changes.',
                    'Ward occupancy and admitted versus discharged reports support operations review.',
                    'Patient report screens help the team follow up on missing or exception cases.',
                ],
            ],
            [
                'title' => 'Physiotherapy',
                'navigation' => 'Sidebar -> Physio Assessments or Patient Medical History or Physio Billing',
                'summary' => 'The physiotherapy area groups assessment entry, patient history review, and billing review into one clinical workflow.',
                'beginner_use' => 'Use this when treatment staff need to record assessments, review clinical background, or confirm billing linked to physiotherapy work.',
                'items' => [
                    'Assessment screens capture treatment information.',
                    'Medical history gives clinical background before treatment decisions.',
                    'Physio Billing helps staff confirm the billing side of treatment activity.',
                ],
            ],
            [
                'title' => 'Cashier and Wallets',
                'navigation' => 'Sidebar -> Make Payment or Patient Wallets or Payment Report',
                'summary' => 'Cashier workflows handle patient deposits, bank or POS selection, receipt generation, wallet review, and payment reporting.',
                'beginner_use' => 'Use this whenever money is collected, a receipt is needed, or a patient balance must be reviewed.',
                'items' => [
                    'Every cashier deposit debits the selected branch bank or POS GL.',
                    'The credit side posts to the branch deposit liability account under 20101.',
                    'Patient Wallets and Payment Report are used for funding review and collection reconciliation.',
                ],
            ],
            [
                'title' => 'Accounting and Financial Reports',
                'navigation' => 'Sidebar -> Post Journal or Post Expense or Budgets or GL Setup or Financial Reports',
                'summary' => 'Accounting tools manage journals, expenses, budgets, GL setup, wallet review, and branch or consolidated financial reports.',
                'beginner_use' => 'Use this area for finance control, reconciliations, journal postings, expenses, and management reporting.',
                'items' => [
                    'Financial Reports includes Account Category Report, Patient Ledger, Chart of Account, Balance Sheet, Trial Balance, Profit & Loss, and Cash Flow.',
                    'Trial Balance supports branch office and consolidated views.',
                    'Patient wallets and negative balances help accounting track funding risk quickly.',
                ],
            ],
            [
                'title' => 'Reports and Training',
                'navigation' => 'Sidebar -> Reports -> Reports & Analytics or Training Manual',
                'summary' => 'The reports area combines operational reporting with user guidance so staff can analyze activity and learn the software from one place.',
                'beginner_use' => 'Use this when you need management reports or when you want staff to learn the system with guided instructions.',
                'items' => [
                    'Reports & Analytics gives operational reports like demographics, admissions, ward occupancy, and revenue.',
                    'Training Manual gives role-based and application-wide operating guidance.',
                    'The PDF download provides a portable copy for training and handover.',
                ],
            ],
            [
                'title' => 'Communication and Audit Monitoring',
                'navigation' => 'System Setup -> Open Dispatch Log or Sidebar -> Audit Trail',
                'summary' => 'Communication and audit tools help management confirm what messages were prepared or sent and what major user changes happened in the system.',
                'beginner_use' => 'Use this when reviewing follow-up messages, monitoring exceptions, or checking important system changes.',
                'items' => [
                    'Communication Dispatch Log tracks birthday and referral appreciation messages.',
                    'Audit Trail supports user and setup monitoring for control purposes.',
                    'These pages are useful for compliance review, follow-up, and end-of-day checks.',
                ],
            ],
        ];
    }

    protected function buildSoftwareFunctionGuide(): array
    {
        return [
            [
                'name' => 'Dashboard',
                'navigation' => 'Sidebar -> Dashboard',
                'purpose' => 'This is the home page after login. It helps users confirm where they are working and opens the most common tasks quickly.',
                'when_to_use' => 'Use it first at the start of the day and any time you need to return to the main control area.',
                'steps' => [
                    'Sign in and wait for the dashboard to load.',
                    'Check the branch and the cards visible on the screen.',
                    'Open the card or menu that matches the task you want to perform.',
                ],
                'beginner_tip' => 'If the card you expect is missing, your role or permissions may need review.',
            ],
            [
                'name' => 'Manage Patients',
                'navigation' => 'Sidebar -> Manage Patients',
                'purpose' => 'This function stores patient identity, contact details, referrer information, and the basic record needed for later billing and care.',
                'when_to_use' => 'Use it when creating a new patient or correcting an existing patient profile.',
                'steps' => [
                    'Open Manage Patients and choose to add or review a patient.',
                    'Enter the patient bio-data carefully, including contact and referral details.',
                    'Save the record and confirm the patient can now be used in admission, payment, and reports.',
                ],
                'beginner_tip' => 'Wrong patient details cause errors later in billing, communication, and reporting.',
            ],
            [
                'name' => 'Admissions',
                'navigation' => 'Sidebar -> Admissions',
                'purpose' => 'Admissions controls when a patient is admitted, moved between statuses, discharged, or cancelled.',
                'when_to_use' => 'Use it after a patient has been registered and needs ward or case management.',
                'steps' => [
                    'Find the correct patient record.',
                    'Create or update the admission using the current ward and status.',
                    'Save and review the result so reports and occupancy records stay correct.',
                ],
                'beginner_tip' => 'Always confirm ward and status before saving because these affect care tracking and reports.',
            ],
            [
                'name' => 'Patient Report',
                'navigation' => 'Sidebar -> Patient Report',
                'purpose' => 'Patient Report helps staff review patient records, exceptions, and follow-up items from one reporting screen.',
                'when_to_use' => 'Use it when checking patient activity, missing information, or patients needing operational attention.',
                'steps' => [
                    'Open the report and search or filter by the patient details you know.',
                    'Review the listed records and identify what needs action.',
                    'Move back into the patient or admission screen if an update is required.',
                ],
                'beginner_tip' => 'Use reports to review work, not to guess the next action without checking the actual record.',
            ],
            [
                'name' => 'Make Payment',
                'navigation' => 'Sidebar -> Make Payment',
                'purpose' => 'Make Payment records patient deposits and posts them to the selected branch bank or POS setup.',
                'when_to_use' => 'Use it whenever a patient pays cash or staff need to record a collection.',
                'steps' => [
                    'Search and select the correct patient.',
                    'Enter the amount and choose the correct branch bank or POS option.',
                    'Save the transaction and print or review the receipt if needed.',
                ],
                'beginner_tip' => 'Selecting the wrong bank or POS setup sends the payment to the wrong accounting location.',
            ],
            [
                'name' => 'Patient Wallets',
                'navigation' => 'Sidebar -> Patient Wallets',
                'purpose' => 'Patient Wallets shows available balances, owing patients, and funding history linked to each patient.',
                'when_to_use' => 'Use it before treatment, before discharge, and during payment review to confirm a patient balance.',
                'steps' => [
                    'Open Patient Wallets and find the patient.',
                    'Review current balance and recent wallet activity.',
                    'Escalate or collect payment if the balance is negative or insufficient.',
                ],
                'beginner_tip' => 'A negative wallet balance usually means the patient needs urgent payment review.',
            ],
            [
                'name' => 'Payment Report',
                'navigation' => 'Sidebar -> Payment Report',
                'purpose' => 'Payment Report lists collections so staff can review receipts, totals, and branch posting accuracy.',
                'when_to_use' => 'Use it during end-of-day checks or when a collection record needs confirmation.',
                'steps' => [
                    'Open the report and filter by date or patient if needed.',
                    'Review the transaction list and compare it with receipts or expected collections.',
                    'Investigate any missing, duplicated, or wrongly posted item immediately.',
                ],
                'beginner_tip' => 'This is one of the best screens for checking whether cashier work was completed correctly.',
            ],
            [
                'name' => 'Physio Assessments',
                'navigation' => 'Sidebar -> Physio Assessments',
                'purpose' => 'This function records treatment assessment details for physiotherapy work.',
                'when_to_use' => 'Use it when a therapist needs to document findings, treatment direction, or progress.',
                'steps' => [
                    'Open the assessment screen for the right patient.',
                    'Complete the required clinical fields carefully.',
                    'Save and review the record so future treatment staff can follow the case history.',
                ],
                'beginner_tip' => 'Good assessment records reduce confusion during follow-up treatment sessions.',
            ],
            [
                'name' => 'Patient Medical History',
                'navigation' => 'Sidebar -> Patient Medical History',
                'purpose' => 'This area shows background clinical information that helps treatment staff understand patient context before working.',
                'when_to_use' => 'Use it before treatment, reassessment, or billing review where clinical background matters.',
                'steps' => [
                    'Search for the patient.',
                    'Read the previous assessment and history details.',
                    'Use the information to guide the next treatment or review step.',
                ],
                'beginner_tip' => 'Reading history first prevents avoidable mistakes during treatment or case review.',
            ],
            [
                'name' => 'Physio Billing',
                'navigation' => 'Sidebar -> Physio Billing',
                'purpose' => 'Physio Billing connects treatment activity with the billing side of physiotherapy operations.',
                'when_to_use' => 'Use it when checking whether a physiotherapy service has been billed correctly.',
                'steps' => [
                    'Open the billing screen and find the patient or treatment entry.',
                    'Review the billed item and compare it with the clinical activity performed.',
                    'Escalate or correct the case if the billing does not match the treatment work.',
                ],
                'beginner_tip' => 'Billing review is safest when done together with the assessment and patient history.',
            ],
            [
                'name' => 'User Management',
                'navigation' => 'Sidebar -> User Management',
                'purpose' => 'User Management controls staff sign-in access, role assignment, branch assignment, and permission changes.',
                'when_to_use' => 'Use it when onboarding staff, changing access, or disabling accounts.',
                'steps' => [
                    'Select the user you want to review.',
                    'Set the right status, branch, and role.',
                    'Adjust permissions only if the role alone does not match the work required.',
                ],
                'beginner_tip' => 'Permission changes should be deliberate because they directly change what the user can see and post.',
            ],
            [
                'name' => 'System Setup',
                'navigation' => 'Sidebar -> System Setup',
                'purpose' => 'System Setup stores the master records that power branches, pricing, cashier points, communication templates, and GL structures.',
                'when_to_use' => 'Use it before go-live, during branch expansion, or when a core setup record changes.',
                'steps' => [
                    'Open the setup card that matches what you need to maintain.',
                    'Create, update, or review the master record carefully.',
                    'Confirm the record is correct before users start live transactions.',
                ],
                'beginner_tip' => 'Incorrect setup causes repeated errors in operations, cashier work, and reports.',
            ],
            [
                'name' => 'Ward Management',
                'navigation' => 'Sidebar -> Ward Management',
                'purpose' => 'Ward Management stores the ward list and capacity structure used for admission and occupancy tracking.',
                'when_to_use' => 'Use it when adding or maintaining wards or checking admission capacity structure.',
                'steps' => [
                    'Open Ward Management.',
                    'Create or update the ward details and capacity information.',
                    'Save and confirm the ward is available for admission workflows.',
                ],
                'beginner_tip' => 'Ward settings affect occupancy reporting, so changes should be checked carefully.',
            ],
            [
                'name' => 'Post Journal',
                'navigation' => 'Sidebar -> Post Journal',
                'purpose' => 'Post Journal records accounting entries that are not created automatically by cashier or operational workflows.',
                'when_to_use' => 'Use it for manual accounting adjustments, reclassifications, or finance corrections.',
                'steps' => [
                    'Open the journal screen and enter the transaction details.',
                    'Select the correct debit and credit accounts.',
                    'Review both sides and save only when the entry balances correctly.',
                ],
                'beginner_tip' => 'A journal should never be posted until the accounting reason is clear and the entry balances.',
            ],
            [
                'name' => 'Post Expense',
                'navigation' => 'Sidebar -> Post Expense',
                'purpose' => 'Post Expense records branch or organization expenses for reporting and control.',
                'when_to_use' => 'Use it when an approved expense needs to enter the accounting records.',
                'steps' => [
                    'Open the expense form and enter the expense details.',
                    'Choose the correct accounts, amount, and branch context.',
                    'Save and confirm the expense appears in the expected reports.',
                ],
                'beginner_tip' => 'Choose the correct expense category so management reports stay meaningful.',
            ],
            [
                'name' => 'Budgets',
                'navigation' => 'Sidebar -> Budgets',
                'purpose' => 'Budgets helps finance teams set and review planned spending or financial targets.',
                'when_to_use' => 'Use it when preparing a budget period or comparing planned activity with actual performance.',
                'steps' => [
                    'Open the budget area for the period you need.',
                    'Enter or review planned values by account or category.',
                    'Use reports later to compare actual activity against the budget.',
                ],
                'beginner_tip' => 'Budgets are planning tools, so they work best when account setup is already clean.',
            ],
            [
                'name' => 'Financial Reports',
                'navigation' => 'Sidebar -> Financial Reports',
                'purpose' => 'Financial Reports helps management review balances, profitability, cash movement, account structure, and patient ledger activity.',
                'when_to_use' => 'Use it for daily finance review, month-end checks, audits, and management reporting.',
                'steps' => [
                    'Open the report you need, such as Trial Balance, Profit & Loss, or Patient Ledger.',
                    'Set the date, scope, or branch filters if required.',
                    'Review the totals and export PDF when a portable copy is needed.',
                ],
                'beginner_tip' => 'Start with Trial Balance when checking whether finance data looks complete before opening deeper reports.',
            ],
            [
                'name' => 'Reports & Analytics',
                'navigation' => 'Sidebar -> Reports -> Reports & Analytics',
                'purpose' => 'Reports & Analytics gives operational views such as admissions, demographics, ward occupancy, and revenue.',
                'when_to_use' => 'Use it when supervisors or staff need to review operational performance and trends.',
                'steps' => [
                    'Choose the report that matches the question you want answered.',
                    'Apply date or record filters if needed.',
                    'Use the results to decide what operational follow-up is required.',
                ],
                'beginner_tip' => 'Reports answer questions best when the source transactions were entered correctly earlier in the workflow.',
            ],
            [
                'name' => 'Training Manual',
                'navigation' => 'Sidebar -> Reports -> Training Manual',
                'purpose' => 'Training Manual gives new or existing staff a guided explanation of the software, roles, and workflows.',
                'when_to_use' => 'Use it during onboarding, refresher training, supervision, or handover.',
                'steps' => [
                    'Open the manual from the Reports area.',
                    'Read the role and function sections that match your work.',
                    'Download the PDF when you need a printable or shareable version.',
                ],
                'beginner_tip' => 'This should be the first reference point for new users before they begin live posting.',
            ],
            [
                'name' => 'Audit Trail and Dispatch Log',
                'navigation' => 'Sidebar -> Audit Trail or System Setup -> Open Dispatch Log',
                'purpose' => 'These tools help supervisors check important user changes and confirm whether scheduled messages were prepared or sent.',
                'when_to_use' => 'Use them during review, follow-up, compliance checking, or exception investigation.',
                'steps' => [
                    'Open the log you need to review.',
                    'Search for the user action or communication record in question.',
                    'Use the information to confirm what happened and whether follow-up is required.',
                ],
                'beginner_tip' => 'These screens are mainly for checking and monitoring rather than day-to-day transaction entry.',
            ],
        ];
    }

    protected function trainingManualSectionDefinitions(): array
    {
        return [
            [
                'title' => '1. Access, Roles, and Navigation',
                'summary' => 'Each user sees a role-based dashboard. The cards, menus, and reports shown to the signed-in user are controlled by role, branch scope, and permission settings.',
                'required_permissions' => [],
                'checklist' => [
                    'Review the dashboard cards and confirm they match the work assigned to your role.',
                ],
                'snapshot' => [
                    'title' => 'Dashboard Snapshot',
                    'caption' => 'The dashboard is the first control point for every user. It shows role-based cards, quick totals, and direct links to detailed screens.',
                    'items' => ['Role-based cards', 'Clickable shortcuts', 'Quick totals', 'Alerts and exceptions'],
                ],
                'steps' => [
                    'Sign in with your assigned email address and password.',
                    'Confirm the branch context shown on the dashboard before processing any transaction or setup activity.',
                    'Use the left navigation menu for the modules your role has been allowed to open.',
                    'Use the dashboard cards for faster access to the most frequent workflows assigned to your user account.',
                ],
                'tips' => [
                    'If a screen is missing, check the role and permission setup instead of trying to work around it.',
                    'Branch-scoped users should always confirm they are working inside the correct branch before posting.',
                ],
            ],
            [
                'title' => '2. System Setup and Master Configuration',
                'summary' => 'System Setup is the master control area for branch records, client pricing, bank and POS setup, cashier attachment, communication templates, range billing, and GL hierarchy.',
                'required_permissions' => ['System setup', 'Full system setup'],
                'checklist' => [
                    'Open System Setup and confirm that branch, price, bank/POS, cashier, communication, billing, and GL records are current.',
                ],
                'snapshot' => [
                    'title' => 'System Setup Snapshot',
                    'caption' => 'The setup page is arranged as compact cards so authorized users can create, edit, or delete setup records from one place.',
                    'items' => ['Branch setup', 'Pricing setup', 'Cashier setup', 'GL hierarchy'],
                ],
                'steps' => [
                    'Open System Setup and select the card you want to maintain.',
                    'Use Branch Setup, Client Price Setup, Bank / POS Setup, Cashier Setup, SMS / Email Setup, and Range Billing Setup to keep branch controls current.',
                    'Use GL Account Setup to maintain Account ID, Category, Sub Account, and Detail Account records by branch scope.',
                    'Use the edit selector on each setup card when you need to update or delete an existing record instead of creating a duplicate.',
                ],
                'tips' => [
                    'GL codes remain the same across branches, while branch code keeps Ajah, Head Office, and other branches separate operationally.',
                    'Setup should be reviewed before live transactions begin for a new branch or new cashier point.',
                ],
            ],
            [
                'title' => '3. User Directory, Control Access, and Permission Management',
                'summary' => 'User administration controls who can sign in, what branch they belong to, and what permission changes have been granted or restricted for that user.',
                'required_permissions' => ['User management', 'All user management', 'Branch user management', 'Full system setup'],
                'checklist' => [
                    'Review User Directory and confirm active staff have the correct role, branch, and account status.',
                ],
                'snapshot' => [
                    'title' => 'User Access Snapshot',
                    'caption' => 'User management is split into control access, permission editing, and permission review cards so access changes stay clear and auditable.',
                    'items' => ['User selector', 'Activate or deactivate', 'Branch and role assignment', 'Permission checkboxes'],
                ],
                'steps' => [
                    'Open User Directory and select the staff member you want to review.',
                    'Use User Control Access to activate, deactivate, or remove the account where appropriate.',
                    'Use User Permission to assign the branch and role, then use Edit Permission to grant or restrict specific permission items.',
                    'Review the user status and permission result before saving changes.',
                ],
                'tips' => [
                    'Deactivate unused accounts quickly to protect transaction quality and data security.',
                    'Permission edits should follow role and branch assignment so the effective access stays predictable.',
                ],
            ],
            [
                'title' => '4. Patient Registration and Account Opening',
                'summary' => 'Patient registration creates the patient profile and the account foundation used by billing, cashier, communication, and reporting workflows.',
                'required_permissions' => ['Manage patients'],
                'checklist' => [
                    'Register patient bio-data, referrer details, and notification preferences before the patient starts live billing.',
                ],
                'snapshot' => [
                    'title' => 'Patient Registration Snapshot',
                    'caption' => 'The patient registration form captures identity, contact details, birthday, diagnosis, next of kin, referrer, and communication preferences in one screen.',
                    'items' => ['Patient identity', 'Birthday and age', 'Referrer details', 'SMS and email options'],
                ],
                'steps' => [
                    'Open Patient Registration and enter patient name, sex, address, birthday, phone number, diagnosis, and patient type.',
                    'Capture referrer name and referrer phone whenever the patient came through a referral source.',
                    'Enable Receive SMS and Receive Email only where the patient has agreed to those notifications.',
                    'Save the record and confirm the patient profile opens correctly with the right branch assignment.',
                ],
                'tips' => [
                    'Referral appreciation is prepared immediately after account opening when referrer details are available.',
                    'Birthday communication uses the patient phone or email only when the related preference is enabled.',
                ],
            ],
            [
                'title' => '5. Admission and Care Staff Workflow',
                'summary' => 'Care staff use admissions and patient reporting tools to track who is active, discharged, cancelled, or still awaiting operational follow-up.',
                'required_permissions' => ['Admissions', 'Patient report'],
                'checklist' => [
                    'Review admissions, ward assignment, and patient reports for the cases currently under your care.',
                ],
                'snapshot' => [
                    'title' => 'Admission Snapshot',
                    'caption' => 'Admissions and patient reports help care staff track ward placement, patient status, and operational follow-up items.',
                    'items' => ['Admission status', 'Ward assignment', 'Patient report', 'Operational follow-up'],
                ],
                'steps' => [
                    'Create an admission for in-patient cases and assign the correct ward and status.',
                    'Update discharge or cancellation status promptly so reports remain accurate.',
                    'Use patient and admissions reports to monitor active, discharged, and cancelled cases.',
                    'Escalate patients with missing profile data, unresolved billing issues, or negative wallet balances where appropriate.',
                ],
                'tips' => [
                    'Ward occupancy and admissions reports are useful for operational review and handover meetings.',
                    'Patient report screens should be reviewed alongside wallet or cashier concerns when funding problems appear.',
                ],
            ],
            [
                'title' => '6. Physiotherapy Workflow and Clinical Documentation',
                'summary' => 'Physiotherapy users work from the assessment, medical history, and billing review screens to document care and monitor the treatment path.',
                'required_permissions' => ['Physio assessments', 'Medical history', 'Physio billing'],
                'checklist' => [
                    'Review assessments, medical history, and physio billing entries for the patients assigned to you.',
                ],
                'snapshot' => [
                    'title' => 'Physio Snapshot',
                    'caption' => 'The physiotherapy workspace groups assessment capture, history review, and billing review into one clinical workflow.',
                    'items' => ['Assessment entry', 'Medical history', 'Treatment notes', 'Billing review'],
                ],
                'steps' => [
                    'Open the physiotherapy module and select the patient assigned to your treatment list.',
                    'Capture assessments, update medical history, and maintain treatment notes where required by your process.',
                    'Review physio billing status where clinical treatment depends on funding confirmation.',
                    'Coordinate with care staff or cashier teams when a treatment plan is blocked by missing records or unpaid balance issues.',
                ],
                'tips' => [
                    'Keep medical history and assessment notes current before moving to new treatment sessions.',
                    'Use the patient profile and wallet information together when you need to confirm a patient is ready for the next stage of care.',
                ],
            ],
            [
                'title' => '7. Cashier Operations and Receipt Control',
                'summary' => 'Cashier workflows manage patient funding, collection posting, branch bank or POS selection, and receipt generation.',
                'required_permissions' => ['Make payment', 'Patient wallets', 'Payment report'],
                'checklist' => [
                    'Process patient payments through the correct branch bank or POS and confirm the receipt is generated.',
                ],
                'snapshot' => [
                    'title' => 'Cashier Payment Snapshot',
                    'caption' => 'The cashier payment screen guides patient selection, amount entry, payment channel selection, branch bank or POS choice, and receipt output.',
                    'items' => ['Patient search', 'Payment type', 'Branch bank or POS', 'Receipt output'],
                ],
                'steps' => [
                    'Open Make Payment and select the patient whose deposit you are posting.',
                    'Choose the payment type, enter the amount, and complete any payment reference fields required by the channel used.',
                    'Select the branch bank or POS account so the debit posts to the correct asset GL account.',
                    'Save the transaction and print or re-open the receipt from the payment history when needed.',
                ],
                'tips' => [
                    'Every cashier deposit debits the selected branch bank or POS GL and credits the branch deposit liability account under 20101, such as 2010101 for Head Office.',
                    'Use patient wallets and payment reports to confirm the funding position after posting.',
                ],
            ],
            [
                'title' => '8. Accounting Control, Wallet Review, and Financial Reporting',
                'summary' => 'Accounting users reconcile patient funding, monitor GL activity, and review branch or consolidated performance using the accounting reports suite.',
                'required_permissions' => ['Journal entry', 'Expenses', 'Budgets', 'GL setup', 'Cash and accounting reports'],
                'checklist' => [
                    'Review wallet negatives, patient ledger entries, and core financial reports for your branch or consolidated scope.',
                ],
                'snapshot' => [
                    'title' => 'Accounting Reports Snapshot',
                    'caption' => 'Reports provide wallet control, patient ledger, chart of accounts, trial balance, balance sheet, profit and loss, cash flow, and branch filtering tools.',
                    'items' => ['Wallet view', 'Trial balance', 'Branch filtering', 'PDF export'],
                ],
                'steps' => [
                    'Open Patient Wallet Overview to review deposits, withdrawals, and balances by patient.',
                    'Use the Negative Only filter to isolate patients currently owing or operating with negative wallet balances.',
                    'Open Patient Ledger for transaction-level review and running balance analysis.',
                    'Use Chart of Accounts, Trial Balance, Balance Sheet, Profit and Loss, and Cash Flow reports for branch office or consolidated review.',
                ],
                'tips' => [
                    'The trial balance supports branch office and consolidated views while keeping the same GL code structure across branches.',
                    'Opening and closing balances now show as one balance column each, while movement remains split between debit and credit.',
                ],
            ],
            [
                'title' => '9. Communication Templates and Dispatch Monitoring',
                'summary' => 'Communication setup stores the standard birthday and referral appreciation templates, while the dispatch log tracks what has been queued, sent, or failed.',
                'required_permissions' => ['System setup', 'Full system setup'],
                'checklist' => [
                    'Review birthday and referral message templates, then monitor the communication dispatch log for send results.',
                ],
                'snapshot' => [
                    'title' => 'Communication Snapshot',
                    'caption' => 'The communication area combines message template setup with a dispatch log for birthday and referral messages.',
                    'items' => ['Birthday template', 'Referral template', 'Dispatch status', 'Search and filters'],
                ],
                'steps' => [
                    'Open SMS / Email Setup and create or edit the provider record used by your branch.',
                    'Save the Birthday Subject and Birthday Message using the placeholders shown in the setup card.',
                    'Save the Referral Appreciation Subject and Referral Appreciation Message using the same placeholder system.',
                    'Use Communication Dispatch Log to monitor queued, sent, pending, and failed communication activity.',
                ],
                'tips' => [
                    'Birthday messages are scheduled daily at 8:00 AM.',
                    'SMS dispatches are logged and ready for gateway integration, while email can send through Laravel mail when mail settings are configured.',
                ],
            ],
        ];
    }
}
