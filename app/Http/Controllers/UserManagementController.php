<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use App\Models\Branch;
use App\Models\AuditTrail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserManagementController extends Controller
{
    // Index - list users
    public function index(Request $request)
    {
        $this->authorize('viewAny', User::class);

        $query = User::with('role', 'branch');

        if (auth()->user()->isSuperUser() && auth()->user()->branch_id) {
            $query->where('branch_id', auth()->user()->branch_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone_number', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role_id', $request->role);
        }

        if ($request->filled('branch_id')) {
            $query->where('branch_id', $request->branch_id);
        }

        if ($request->status === 'active') {
            $query->where('is_active', true);
        } elseif ($request->status === 'inactive') {
            $query->where('is_active', false);
        }

        $users = $query->orderBy('name')->paginate(15)->withQueryString();
        $branches = Branch::where('is_active', true)->orderBy('branch_name')->get();

        return view('users.index', compact('users', 'branches'));
    }

    // Create - show form
    public function create()
    {
        $this->authorize('create', User::class);
        
        $roles = Role::all();
        $branches = Branch::where('is_active', true)->orderBy('branch_name')->get();
        return view('users.create', compact('roles', 'branches'));
    }

    // Store - save to database
    public function store(Request $request)
    {
        $this->authorize('create', User::class);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
            'phone_number' => 'nullable|string',
            'address' => 'nullable|string',
            'role_id' => 'required|exists:roles,id',
            'branch_id' => 'nullable|exists:branches,id',
        ]);

        if (auth()->user()->isSuperUser()) {
            $validated['branch_id'] = auth()->user()->branch_id;
        }

        $validated['password'] = Hash::make($validated['password']);
        
        $user = User::create($validated);
        AuditTrail::logCreate('User', $user->id, auth()->user());

        return redirect()->route('users.show', $user)->with('success', 'User created successfully');
    }

    // Show - view single user
    public function show(User $user)
    {
        $this->authorize('view', $user);
        
        AuditTrail::logView('User', $user->id, auth()->user());
        return view('users.show', compact('user'));
    }

    // Edit - show edit form
    public function edit(User $user)
    {
        $this->authorize('update', $user);
        
        $roles = Role::all();
        $branches = Branch::where('is_active', true)->orderBy('branch_name')->get();
        return view('users.edit', compact('user', 'roles', 'branches'));
    }

    // Update - save changes
    public function update(Request $request, User $user)
    {
        $this->authorize('update', $user);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone_number' => 'nullable|string',
            'address' => 'nullable|string',
            'role_id' => 'required|exists:roles,id',
            'branch_id' => 'nullable|exists:branches,id',
        ]);

        if (auth()->user()->isSuperUser()) {
            $validated['branch_id'] = auth()->user()->branch_id;
        }

        if ($request->filled('password')) {
            $validated['password'] = Hash::make($request->password);
        }

        $user->update($validated);
        AuditTrail::logUpdate('User', $user->id, auth()->user(), $validated);

        return redirect()->route('users.show', $user)->with('success', 'User updated successfully');
    }

    // Deactivate user
    public function deactivate(User $user)
    {
        $this->authorize('deactivate', $user);
        
        $user->update(['is_active' => false]);
        AuditTrail::logUpdate('User', $user->id, auth()->user(), ['is_active' => false]);

        return back()->with('success', 'User deactivated successfully');
    }

    // Activate user
    public function activate(User $user)
    {
        $this->authorize('activate', $user);
        
        $user->update(['is_active' => true]);
        AuditTrail::logUpdate('User', $user->id, auth()->user(), ['is_active' => true]);

        return back()->with('success', 'User activated successfully');
    }

    // Delete user
    public function destroy(User $user)
    {
        $this->authorize('delete', $user);
        
        AuditTrail::logDelete('User', $user->id, auth()->user());
        $user->forceDelete();

        return redirect()->route('users.index')->with('success', 'User deleted successfully');
    }

    // Get audit trail for specific user
    public function auditTrail(User $user)
    {
        $this->authorize('viewAuditTrail', $user);
        
        $trails = AuditTrail::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('users.audit-trail', compact('user', 'trails'));
    }

    // Get all audit trails by date
    public function allAuditTrails(Request $request)
    {
        $this->authorize('viewAllAuditTrails');
        
        $query = AuditTrail::with('user');

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        $trails = $query->orderBy('created_at', 'desc')->paginate(30);

        return view('audit-trails.index', compact('trails'));
    }
}
