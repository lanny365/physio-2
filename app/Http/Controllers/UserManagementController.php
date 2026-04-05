<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use App\Models\Branch;
use App\Models\AuditTrail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserManagementController extends Controller
{
    protected function buildUserSuccessPopup(string $title, string $message, string $note, string $icon = 'fas fa-user-check'): array
    {
        return [
            'badge' => 'User Directory',
            'badge_icon' => 'fas fa-users',
            'title' => $title,
            'icon' => $icon,
            'message' => $message,
            'note' => $note,
            'button_label' => 'Continue',
        ];
    }

    // Index - list users
    public function index(Request $request)
    {
        $this->authorize('viewAny', User::class);

        $query = User::with('role', 'branch');

        if (auth()->user()->isSuperUser() && auth()->user()->branch_id) {
            $query->where('branch_id', auth()->user()->branch_id);
        }

        $directoryUsers = (clone $query)->orderBy('name')->get();
        $filteredUsers = $directoryUsers->filter(function ($user) use ($request) {
            if ($request->filled('role') && (int) $user->role_id !== (int) $request->role) {
                return false;
            }

            if ($request->filled('branch_id') && (int) $user->branch_id !== (int) $request->branch_id) {
                return false;
            }

            return true;
        })->values();

        $selectedUserId = $request->integer('user_id');
        $selectedUser = $selectedUserId
            ? $filteredUsers->firstWhere('id', $selectedUserId)
            : $filteredUsers->first();

        if ($selectedUser) {
            $this->authorize('view', $selectedUser);
        }

        $branches = Branch::where('is_active', true)->orderBy('branch_name')->get();
        $roles = Role::all();

        return view('users.index', compact('directoryUsers', 'branches', 'roles', 'selectedUser'));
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
        $validated['password_changed_at'] = now();
        
        $user = User::create($validated);
        AuditTrail::logCreate('User', $user->id, auth()->user());

        return redirect()
            ->route('users.show', $user)
            ->with('success', 'User created successfully')
            ->with('success_popup', $this->buildUserSuccessPopup(
                'User Created',
                $user->name . ' was created successfully.',
                'The new user account is ready for assignment and access control.',
                'fas fa-user-plus'
            ));
    }

    // Show - view single user
    public function show(User $user)
    {
        $this->authorize('view', $user);
        
        AuditTrail::logView('User', $user->id, auth()->user());
        $roles = Role::all();
        $branches = Branch::where('is_active', true)->orderBy('branch_name')->get();

        return view('users.show', compact('user', 'roles', 'branches'));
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

        $targetRole = Role::find($validated['role_id']);
        $currentEffectiveAllowed = $user->effectiveAllowedPermissions();
        $currentEffectiveRestricted = $user->effectiveRestrictedPermissions();
        $validated['permission_grants'] = array_values(array_intersect(
            $currentEffectiveAllowed,
            User::defaultExpandedRestrictedPermissionsForRole($targetRole?->name)
        ));
        $validated['permission_restrictions'] = array_values(array_intersect(
            $currentEffectiveRestricted,
            User::defaultExpandedAllowedPermissionsForRole($targetRole?->name)
        ));

        if ($request->filled('password')) {
            $validated['password'] = Hash::make($request->password);
            $validated['password_changed_at'] = now();
        }

        $user->update($validated);
        AuditTrail::logUpdate('User', $user->id, auth()->user(), $validated);

        if ($request->boolean('return_to_directory')) {
            return redirect()
                ->route('users.index', [
                    'role' => $request->input('directory_role'),
                    'branch_id' => $request->input('directory_branch_id'),
                    'user_id' => $user->id,
                ])
                ->with('success', 'User updated successfully')
                ->with('success_popup', $this->buildUserSuccessPopup(
                    'User Updated',
                    $user->name . ' was updated successfully.',
                    'The user directory card now reflects the latest saved details.',
                    'fas fa-user-pen'
                ));
        }

        return redirect()
            ->route('users.show', $user)
            ->with('success', 'User updated successfully')
            ->with('success_popup', $this->buildUserSuccessPopup(
                'User Updated',
                $user->name . ' was updated successfully.',
                'The user profile has been saved and is ready for further changes.',
                'fas fa-user-pen'
            ));
    }

    // Deactivate user
    public function deactivate(User $user)
    {
        $this->authorize('deactivate', $user);
        
        $user->update(['is_active' => false]);
        AuditTrail::logUpdate('User', $user->id, auth()->user(), ['is_active' => false]);

        return back()
            ->with('success', 'User deactivated successfully')
            ->with('success_popup', $this->buildUserSuccessPopup(
                'User Deactivated',
                $user->name . ' has been deactivated successfully.',
                'This account can no longer sign in until it is activated again.',
                'fas fa-user-slash'
            ));
    }

    public function updatePermissions(Request $request, User $user)
    {
        $this->authorize('update', $user);

        $allPermissions = User::allPermissionLabels();
        $validated = $request->validate([
            'permission_grants' => ['nullable', 'array'],
            'permission_grants.*' => ['string', Rule::in($allPermissions)],
            'permission_restrictions' => ['nullable', 'array'],
            'permission_restrictions.*' => ['string', Rule::in($allPermissions)],
            'directory_role' => ['nullable'],
            'directory_branch_id' => ['nullable'],
        ]);

        $requestedGrants = User::sanitizePermissionList($validated['permission_grants'] ?? []);
        $requestedRestrictions = User::sanitizePermissionList($validated['permission_restrictions'] ?? []);
        $currentAllowed = $user->effectiveAllowedPermissions();
        $currentRestricted = $user->effectiveRestrictedPermissions();

        $grantsToAdd = array_values(array_intersect($requestedGrants, $currentRestricted));
        $restrictionsToApply = array_values(array_intersect($requestedRestrictions, $currentAllowed));
        $finalAllowed = array_values(array_unique(array_merge(
            array_diff($currentAllowed, $restrictionsToApply),
            $grantsToAdd
        )));
        $finalRestricted = array_values(array_diff(User::allPermissionLabels(), $finalAllowed));

        $permissionGrants = array_values(array_intersect(
            $finalAllowed,
            $user->defaultExpandedRestrictedPermissions()
        ));
        $permissionRestrictions = array_values(array_intersect(
            $finalRestricted,
            $user->defaultExpandedAllowedPermissions()
        ));

        $user->update([
            'permission_grants' => $permissionGrants,
            'permission_restrictions' => $permissionRestrictions,
        ]);
        AuditTrail::logUpdate('User', $user->id, auth()->user(), [
            'permission_grants' => $permissionGrants,
            'permission_restrictions' => $permissionRestrictions,
        ]);

        return redirect()
            ->route('users.index', [
                'role' => $request->input('directory_role'),
                'branch_id' => $request->input('directory_branch_id'),
                'user_id' => $user->id,
            ])
            ->with('success', 'User permissions updated successfully')
            ->with('success_popup', $this->buildUserSuccessPopup(
                'Permissions Updated',
                $user->name . ' permission settings were saved successfully.',
                'The selected allow and restrict permission changes have been applied for this user.',
                'fas fa-user-shield'
            ));
    }

    // Activate user
    public function activate(User $user)
    {
        $this->authorize('activate', $user);
        
        $user->update(['is_active' => true]);
        AuditTrail::logUpdate('User', $user->id, auth()->user(), ['is_active' => true]);

        return back()
            ->with('success', 'User activated successfully')
            ->with('success_popup', $this->buildUserSuccessPopup(
                'User Activated',
                $user->name . ' has been activated successfully.',
                'This account can sign in again and continue using the application.',
                'fas fa-user-check'
            ));
    }

    // Delete user
    public function destroy(User $user)
    {
        $this->authorize('delete', $user);
        
        AuditTrail::logDelete('User', $user->id, auth()->user());
        $user->forceDelete();

        return redirect()
            ->route('users.index')
            ->with('success', 'User deleted successfully')
            ->with('success_popup', $this->buildUserSuccessPopup(
                'User Deleted',
                $user->name . ' was removed successfully.',
                'The user directory has been updated and the account is no longer available.',
                'fas fa-trash'
            ));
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


