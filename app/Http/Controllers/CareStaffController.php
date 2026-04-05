<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Patient;
use App\Models\AuditTrail;
use App\Services\PatientCommunicationService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CareStaffController extends Controller
{
    protected function branchId()
    {
        return auth()->user()->branch_id;
    }

    protected function isBranchScoped()
    {
        return !auth()->user()->isSuperAdmin() && !auth()->user()->isAdmin() && $this->branchId();
    }

    // Index - list all patients
    public function indexPatients()
    {
        $patients = Patient::with('wallet', 'admissions', 'branch')
            ->when($this->isBranchScoped(), fn ($q) => $q->where('branch_id', $this->branchId()))
            ->paginate(15);
        AuditTrail::logView('Patient', 0, auth()->user());
        return view('care.patients.index', compact('patients'));
    }

    // Create - show form
    public function createPatient()
    {
        $user = auth()->user();
        $branches = Branch::where('is_active', true)
            ->when($this->isBranchScoped(), fn ($q) => $q->where('id', $this->branchId()))
            ->orderBy('branch_name')
            ->get();
        $selectedBranchId = old('branch_id', $user->branch_id);

        return view('care.patients.create', compact('branches', 'selectedBranchId', 'user'));
    }

    // Store - save patient
    public function storePatient(Request $request)
    {
        $validated = $request->validate([
            'patient_name' => 'required|string|max:255',
            'branch_id' => 'nullable|exists:branches,id',
            'sex' => 'required|in:M,F,Other',
            'address' => 'required|string',
            'card_number' => 'nullable|string|unique:patients',
            'birthday' => 'required|date',
            'phone_number' => 'required|string',
            'email' => 'nullable|email',
            'referrer_name' => 'nullable|string|max:255',
            'referrer_phone' => 'nullable|string|max:255',
            'diagnosis' => 'required|string',
            'next_of_kin_name' => 'required|string',
            'next_of_kin_address' => 'required|string',
            'next_of_kin_phone' => 'required|string',
            'next_of_kin_email' => 'nullable|email',
            'patient_type' => 'required|in:in_patient,out_patient',
            'receive_sms' => 'nullable|boolean',
            'receive_email' => 'nullable|boolean',
        ]);

        if ($this->isBranchScoped()) {
            $validated['branch_id'] = $this->branchId();
        } elseif (!empty($validated['branch_id'])) {
            Branch::where('is_active', true)->findOrFail($validated['branch_id']);
        }

        $validated['date_opened'] = now()->toDateString();
        $validated['branch_id'] = $validated['branch_id'] ?? auth()->user()->branch_id;
        $validated['age'] = Carbon::parse($validated['birthday'])->age;
        $validated['receive_sms'] = $request->boolean('receive_sms');
        $validated['receive_email'] = $request->boolean('receive_email');

        if ($request->hasFile('profile_picture')) {
            $path = $request->file('profile_picture')->store('patients', 'public');
            $validated['profile_picture'] = $path;
        }

        $patient = Patient::create($validated);
        AuditTrail::logCreate('Patient', $patient->id, auth()->user());
        $patient->load('branch');
        app(PatientCommunicationService::class)->dispatchReferralAppreciationForPatient($patient);

        return redirect()->route('care.patients.show', $patient)->with('success', 'Patient added successfully');
    }

    // Show - view patient details
    public function showPatient(Patient $patient)
    {
        abort_if($this->isBranchScoped() && $patient->branch_id !== $this->branchId(), 403);

        $patient->load('wallet', 'admissions', 'payments');
        AuditTrail::logView('Patient', $patient->id, auth()->user());
        return view('care.patients.show', compact('patient'));
    }

    // Edit - show edit form
    public function editPatient(Patient $patient)
    {
        abort_if($this->isBranchScoped() && $patient->branch_id !== $this->branchId(), 403);

        $branches = Branch::where('is_active', true)
            ->when($this->isBranchScoped(), fn ($q) => $q->where('id', $this->branchId()))
            ->orderBy('branch_name')
            ->get();
        return view('care.patients.edit', compact('patient', 'branches'));
    }

    // Update - save patient changes
    public function updatePatient(Request $request, Patient $patient)
    {
        $validated = $request->validate([
            'patient_name' => 'required|string|max:255',
            'branch_id' => 'nullable|exists:branches,id',
            'sex' => 'required|in:M,F,Other',
            'address' => 'required|string',
            'card_number' => 'nullable|string|unique:patients,card_number,' . $patient->id,
            'birthday' => 'required|date',
            'phone_number' => 'required|string',
            'email' => 'nullable|email',
            'referrer_name' => 'nullable|string|max:255',
            'referrer_phone' => 'nullable|string|max:255',
            'diagnosis' => 'required|string',
            'next_of_kin_name' => 'required|string',
            'next_of_kin_address' => 'required|string',
            'next_of_kin_phone' => 'required|string',
            'next_of_kin_email' => 'nullable|email',
            'patient_type' => 'required|in:in_patient,out_patient',
            'receive_sms' => 'nullable|boolean',
            'receive_email' => 'nullable|boolean',
            'notes' => 'nullable|string',
        ]);

        abort_if($this->isBranchScoped() && $patient->branch_id !== $this->branchId(), 403);

        $validated['age'] = Carbon::parse($validated['birthday'])->age;
        $validated['receive_sms'] = $request->boolean('receive_sms');
        $validated['receive_email'] = $request->boolean('receive_email');
        $validated['branch_id'] = $this->isBranchScoped() ? $this->branchId() : ($validated['branch_id'] ?? $patient->branch_id);

        if ($request->hasFile('profile_picture')) {
            $path = $request->file('profile_picture')->store('patients', 'public');
            $validated['profile_picture'] = $path;
        }

        $patient->update($validated);
        AuditTrail::logUpdate('Patient', $patient->id, auth()->user(), $validated);

        return redirect()->route('care.patients.show', $patient)->with('success', 'Patient updated successfully');
    }

    // Report - patients by date opened
    public function patientReport(Request $request)
    {
        $query = Patient::query()
            ->when($this->isBranchScoped(), fn ($q) => $q->where('branch_id', $this->branchId()));

        if ($request->filled('start_date')) {
            $query->whereDate('date_opened', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('date_opened', '<=', $request->end_date);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('patient_name', 'like', "%$search%")
                  ->orWhere('card_number', 'like', "%$search%")
                  ->orWhere('phone_number', 'like', "%$search%");
        }

        $patients = $query->orderBy('date_opened', 'desc')->paginate(20);

        return view('care.reports.patient-report', compact('patients'));
    }
}
