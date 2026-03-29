<?php

namespace App\Http\Controllers;

use App\Models\Admission;
use App\Models\Patient;
use App\Models\Ward;
use App\Models\AuditTrail;
use Illuminate\Http\Request;

class AdmissionController extends Controller
{
    protected function branchId()
    {
        return auth()->user()->branch_id;
    }

    protected function isBranchScoped()
    {
        return !auth()->user()->isSuperAdmin() && !auth()->user()->isAdmin() && $this->branchId();
    }

    // Index - list admissions
    public function index(Request $request)
    {
        $query = Admission::with('patient', 'ward')
            ->when($this->isBranchScoped(), fn ($q) => $q->where('branch_id', $this->branchId()));

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('ward_id')) {
            $query->where('ward_id', $request->ward_id);
        }

        $admissions = $query->orderBy('admission_date', 'desc')->paginate(20);
        $wards = Ward::when($this->isBranchScoped(), fn ($q) => $q->where('branch_id', $this->branchId()))->get();

        return view('admissions.index', compact('admissions', 'wards'));
    }

    // Create - show form
    public function create()
    {
        $patients = Patient::where('is_active', true)
            ->where('patient_type', 'in_patient')
            ->when($this->isBranchScoped(), fn ($q) => $q->where('branch_id', $this->branchId()))
            ->get();
        $wards = Ward::where('is_active', true)
            ->when($this->isBranchScoped(), fn ($q) => $q->where('branch_id', $this->branchId()))
            ->get();
        return view('admissions.create', compact('patients', 'wards'));
    }

    // Store - save admission
    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'ward_id' => 'required|exists:wards,id',
            'admission_date' => 'required|date_format:Y-m-d\TH:i',
            'admission_notes' => 'nullable|string',
        ]);

        $patient = Patient::findOrFail($validated['patient_id']);
        $ward = Ward::findOrFail($validated['ward_id']);
        abort_if($this->isBranchScoped() && $patient->branch_id !== $this->branchId(), 403);
        abort_if($this->isBranchScoped() && $ward->branch_id !== $this->branchId(), 403);
        abort_if($patient->branch_id && $ward->branch_id && $patient->branch_id !== $ward->branch_id, 422);
        abort_if($patient->patient_type !== 'in_patient', 422, 'Only in-patient records can be admitted.');

        $validated['admission_date'] = \Carbon\Carbon::createFromFormat('Y-m-d\TH:i', $validated['admission_date']);
        $validated['admission_type'] = 'in_patient';
        $validated['status'] = 'active';
        $validated['branch_id'] = $patient->branch_id;

        $admission = Admission::create($validated);
        AuditTrail::logCreate('Admission', $admission->id, auth()->user());

        return redirect()->route('admissions.show', $admission)->with('success', 'Admission recorded successfully');
    }

    // Show - view admission details
    public function show(Admission $admission)
    {
        abort_if($this->isBranchScoped() && $admission->branch_id !== $this->branchId(), 403);

        $admission->load('patient', 'ward');
        return view('admissions.show', compact('admission'));
    }

    // Discharge - mark as discharged
    public function discharge(Admission $admission)
    {
        abort_if($this->isBranchScoped() && $admission->branch_id !== $this->branchId(), 403);

        $admission->update([
            'discharge_date' => now(),
            'status' => 'discharged',
        ]);

        AuditTrail::logUpdate('Admission', $admission->id, auth()->user(), ['status' => 'discharged']);

        return back()->with('success', 'Patient discharged successfully');
    }

    // Cancel - cancel admission
    public function cancel(Admission $admission)
    {
        abort_if($this->isBranchScoped() && $admission->branch_id !== $this->branchId(), 403);

        $admission->update(['status' => 'cancelled']);
        AuditTrail::logUpdate('Admission', $admission->id, auth()->user(), ['status' => 'cancelled']);

        return back()->with('success', 'Admission cancelled successfully');
    }
}
