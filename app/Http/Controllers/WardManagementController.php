<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Ward;
use App\Models\AuditTrail;
use Illuminate\Http\Request;

class WardManagementController extends Controller
{
    protected function branchId()
    {
        return auth()->user()->branch_id;
    }

    protected function isBranchScoped()
    {
        return !auth()->user()->isSuperAdmin() && !auth()->user()->isAdmin() && $this->branchId();
    }

    // Only Super Admin and Admin can manage wards
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Index - list all wards
    public function index()
    {
        $wards = Ward::with('branch')
            ->when($this->isBranchScoped(), fn ($q) => $q->where('branch_id', $this->branchId()))
            ->paginate(15);
        return view('wards.index', compact('wards'));
    }

    // Create - show form
    public function create()
    {
        $branches = Branch::where('is_active', true)
            ->when($this->isBranchScoped(), fn ($q) => $q->where('id', $this->branchId()))
            ->orderBy('branch_name')
            ->get();
        return view('wards.create', compact('branches'));
    }

    // Store - save ward to database
    public function store(Request $request)
    {
        $validated = $request->validate([
            'branch_id' => 'nullable|exists:branches,id',
            'ward_name' => 'required|string|max:255|unique:wards',
            'ward_type' => 'required|in:shared,private',
            'description' => 'nullable|string',
            'capacity' => 'required|integer|min:1|max:2',
            'inward_charge' => 'required|numeric|min:0',
            'outward_charge' => 'required|numeric|min:0',
            'discount_rate' => 'nullable|numeric|min:0|max:100',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['branch_id'] = $this->isBranchScoped() ? $this->branchId() : ($validated['branch_id'] ?? null);
        $validated['capacity'] = $validated['ward_type'] === 'private' ? 1 : min($validated['capacity'], 2);
        $validated['is_active'] = $request->boolean('is_active', true);

        $ward = Ward::create($validated);
        AuditTrail::logCreate('Ward', $ward->id, auth()->user());

        return redirect()->route('wards.show', $ward)->with('success', 'Ward created successfully');
    }

    // Show - view single ward
    public function show(Ward $ward)
    {
        abort_if($this->isBranchScoped() && $ward->branch_id !== $this->branchId(), 403);

        $activeAdmissions = $ward->activeAdmissions()->count();
        return view('wards.show', compact('ward', 'activeAdmissions'));
    }

    // Edit - show edit form
    public function edit(Ward $ward)
    {
        abort_if($this->isBranchScoped() && $ward->branch_id !== $this->branchId(), 403);

        $branches = Branch::where('is_active', true)
            ->when($this->isBranchScoped(), fn ($q) => $q->where('id', $this->branchId()))
            ->orderBy('branch_name')
            ->get();
        return view('wards.edit', compact('ward', 'branches'));
    }

    // Update - save changes
    public function update(Request $request, Ward $ward)
    {
        $validated = $request->validate([
            'branch_id' => 'nullable|exists:branches,id',
            'ward_name' => 'required|string|max:255|unique:wards,ward_name,' . $ward->id,
            'ward_type' => 'required|in:shared,private',
            'description' => 'nullable|string',
            'capacity' => 'required|integer|min:1|max:2',
            'inward_charge' => 'required|numeric|min:0',
            'outward_charge' => 'required|numeric|min:0',
            'discount_rate' => 'nullable|numeric|min:0|max:100',
            'is_active' => 'nullable|boolean',
        ]);

        abort_if($this->isBranchScoped() && $ward->branch_id !== $this->branchId(), 403);

        $validated['branch_id'] = $this->isBranchScoped() ? $this->branchId() : ($validated['branch_id'] ?? $ward->branch_id);
        $validated['capacity'] = $validated['ward_type'] === 'private' ? 1 : min($validated['capacity'], 2);
        $validated['is_active'] = $request->boolean('is_active');

        $ward->update($validated);
        AuditTrail::logUpdate('Ward', $ward->id, auth()->user(), $validated);

        return redirect()->route('wards.show', $ward)->with('success', 'Ward updated successfully');
    }

    // Delete ward
    public function destroy(Ward $ward)
    {
        abort_if($this->isBranchScoped() && $ward->branch_id !== $this->branchId(), 403);

        AuditTrail::logDelete('Ward', $ward->id, auth()->user());
        $ward->delete();

        return redirect()->route('wards.index')->with('success', 'Ward deleted successfully');
    }
}
