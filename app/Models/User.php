<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    public const PASSWORD_MAX_AGE_DAYS = 60;

    protected $fillable = [
        'name',
        'email',
        'password',
        'password_changed_at',
        'phone_number',
        'address',
        'profile_picture',
        'role_id',
        'branch_id',
        'gl_account_id',
        'is_active',
        'permission_grants',
        'permission_restrictions',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_active' => 'boolean',
        'last_login' => 'datetime',
        'password_changed_at' => 'datetime',
        'permission_grants' => 'array',
        'permission_restrictions' => 'array',
    ];

    public static function permissionMatrix(): array
    {
        return [
            Role::SUPER_ADMIN => [
                'label' => 'Super Admin',
                'allowed' => ['Full system setup', 'All user management', 'All branch operations', 'Accounting and reports', 'Cashier, care, and physio modules'],
            ],
            Role::ADMIN => [
                'label' => 'Admin',
                'allowed' => ['User management', 'Ward management', 'System setup', 'Accounting and reports', 'Physio module access'],
            ],
            Role::SUPER_USER => [
                'label' => 'Super User',
                'allowed' => ['Branch user management', 'Care staff module', 'Cashier module', 'Physio module', 'Accounting tools'],
            ],
            Role::CARE_STAFF => [
                'label' => 'Care Staff',
                'allowed' => ['Manage patients', 'Admissions', 'Patient report'],
            ],
            Role::CASHIER => [
                'label' => 'Cashier',
                'allowed' => ['Make payment', 'Patient wallets', 'Payment report'],
            ],
            Role::PHYSIOTHERAPIST => [
                'label' => 'Physiotherapist',
                'allowed' => ['Physio assessments', 'Medical history', 'Physio billing'],
            ],
            Role::ACCOUNT => [
                'label' => 'Account Staff',
                'allowed' => ['Journal entry', 'Expenses', 'Budgets', 'GL setup', 'Cash and accounting reports'],
            ],
        ];
    }

    public static function allPermissionLabels(): array
    {
        return collect(static::permissionMatrix())
            ->flatMap(fn ($profile) => $profile['allowed'] ?? [])
            ->unique()
            ->values()
            ->all();
    }

    public static function permissionExpansionMap(): array
    {
        return [
            'Full system setup' => [
                'User management',
                'Branch user management',
                'Ward management',
                'System setup',
                'Manage patients',
                'Admissions',
                'Patient report',
                'Physio assessments',
                'Medical history',
                'Physio billing',
                'Make payment',
                'Patient wallets',
                'Payment report',
                'Journal entry',
                'Expenses',
                'Budgets',
                'GL setup',
                'Cash and accounting reports',
            ],
            'All user management' => ['User management', 'Branch user management'],
            'All branch operations' => ['Ward management', 'Manage patients', 'Admissions', 'Patient report'],
            'Accounting and reports' => ['Journal entry', 'Expenses', 'Budgets', 'GL setup', 'Cash and accounting reports'],
            'Cashier, care, and physio modules' => [
                'Manage patients',
                'Admissions',
                'Patient report',
                'Physio assessments',
                'Medical history',
                'Physio billing',
                'Make payment',
                'Patient wallets',
                'Payment report',
            ],
            'Physio module access' => ['Physio assessments', 'Medical history', 'Physio billing'],
            'Accounting tools' => ['Journal entry', 'Expenses', 'Budgets', 'GL setup', 'Cash and accounting reports'],
        ];
    }

    public static function sanitizePermissionList(array $permissions): array
    {
        $allowedPermissions = static::allPermissionLabels();

        return array_values(array_intersect($allowedPermissions, array_values(array_unique($permissions))));
    }

    public static function defaultAllowedPermissionsForRole(?string $roleName): array
    {
        $profile = static::permissionMatrix()[(new static())->normalizeRoleName($roleName)] ?? null;

        return static::sanitizePermissionList($profile['allowed'] ?? []);
    }

    public static function defaultRestrictedPermissionsForRole(?string $roleName): array
    {
        return array_values(array_diff(static::allPermissionLabels(), static::defaultAllowedPermissionsForRole($roleName)));
    }

    public static function defaultExpandedAllowedPermissionsForRole(?string $roleName): array
    {
        return (new static())->expandPermissionLabels(static::defaultAllowedPermissionsForRole($roleName));
    }

    public static function defaultExpandedRestrictedPermissionsForRole(?string $roleName): array
    {
        return array_values(array_diff(
            static::allPermissionLabels(),
            static::defaultExpandedAllowedPermissionsForRole($roleName)
        ));
    }

    public function permissionGrants(): array
    {
        return static::sanitizePermissionList($this->permission_grants ?? []);
    }

    public function permissionRestrictions(): array
    {
        return static::sanitizePermissionList($this->permission_restrictions ?? []);
    }

    public function defaultAllowedPermissions(): array
    {
        return static::defaultAllowedPermissionsForRole(optional($this->role)->name);
    }

    public function defaultRestrictedPermissions(): array
    {
        return static::defaultRestrictedPermissionsForRole(optional($this->role)->name);
    }

    public function defaultExpandedAllowedPermissions(): array
    {
        return static::defaultExpandedAllowedPermissionsForRole(optional($this->role)->name);
    }

    public function defaultExpandedRestrictedPermissions(): array
    {
        return static::defaultExpandedRestrictedPermissionsForRole(optional($this->role)->name);
    }

    public function effectiveAllowedPermissions(): array
    {
        $granted = $this->expandPermissionLabels(array_unique(array_merge(
            $this->defaultAllowedPermissions(),
            $this->permissionGrants()
        )));
        $restricted = $this->expandPermissionLabels($this->permissionRestrictions());

        return array_values(array_diff($granted, $restricted));
    }

    public function effectiveRestrictedPermissions(): array
    {
        return array_values(array_diff(static::allPermissionLabels(), $this->effectiveAllowedPermissions()));
    }

    public function hasPermission(string $permission): bool
    {
        return in_array($permission, $this->effectiveAllowedPermissions(), true);
    }

    public function hasAnyPermission(array $permissions): bool
    {
        foreach ($permissions as $permission) {
            if ($this->hasPermission($permission)) {
                return true;
            }
        }

        return false;
    }

    public function isPasswordExpiryExempt(): bool
    {
        return $this->isSuperAdmin();
    }

    public function passwordChangedAtReference()
    {
        return $this->password_changed_at ?? $this->created_at ?? now();
    }

    public function passwordExpiresAt()
    {
        if ($this->isPasswordExpiryExempt()) {
            return null;
        }

        return $this->passwordChangedAtReference()->copy()->addDays(static::PASSWORD_MAX_AGE_DAYS);
    }

    public function passwordDaysRemaining(): ?int
    {
        $expiresAt = $this->passwordExpiresAt();

        if ($expiresAt === null) {
            return null;
        }

        return now()->startOfDay()->diffInDays($expiresAt->copy()->startOfDay(), false);
    }

    public function passwordAgeDays(): ?int
    {
        if ($this->isPasswordExpiryExempt()) {
            return null;
        }

        return $this->passwordChangedAtReference()->copy()->startOfDay()->diffInDays(now()->startOfDay());
    }

    public function hasPasswordExpired(): bool
    {
        $expiresAt = $this->passwordExpiresAt();

        return $expiresAt !== null && now()->greaterThanOrEqualTo($expiresAt);
    }

    public function shouldShowPasswordCountdown(): bool
    {
        return !$this->isPasswordExpiryExempt();
    }

    protected function expandPermissionLabels(array $labels): array
    {
        $expansionMap = static::permissionExpansionMap();
        $expanded = [];

        foreach ($labels as $label) {
            $expanded[] = $label;

            foreach ($expansionMap[$label] ?? [] as $mappedPermission) {
                $expanded[] = $mappedPermission;
            }
        }

        return static::sanitizePermissionList(array_values(array_unique($expanded)));
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function glAccount()
    {
        return $this->belongsTo(GlAccount::class);
    }

    public function auditTrails()
    {
        return $this->hasMany(AuditTrail::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class, 'cashier_id');
    }

    public function journalEntries()
    {
        return $this->hasMany(JournalEntry::class);
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    public function scopeSuperAdmin($query)
    {
        return $query->whereHas('role', function ($q) {
            $q->where('name', Role::SUPER_ADMIN);
        });
    }

    public function scopeAdmin($query)
    {
        return $query->whereHas('role', function ($q) {
            $q->whereIn('name', [Role::ADMIN, Role::SUPER_USER]);
        });
    }

    public function scopeCareStaff($query)
    {
        return $query->whereHas('role', function ($q) {
            $q->where('name', Role::CARE_STAFF);
        });
    }

    public function scopeCashier($query)
    {
        return $query->whereHas('role', function ($q) {
            $q->where('name', Role::CASHIER);
        });
    }

    public function scopePhysiotherapist($query)
    {
        return $query->whereHas('role', function ($q) {
            $q->where('name', Role::PHYSIOTHERAPIST);
        });
    }

    public function scopeAccountStaff($query)
    {
        return $query->whereHas('role', function ($q) {
            $q->where('name', Role::ACCOUNT);
        });
    }

    public function hasRole($roleName)
    {
        return $this->normalizeRoleName(optional($this->role)->name) === $this->normalizeRoleName($roleName);
    }

    public function hasAnyRole(array $roleNames)
    {
        $currentRole = $this->normalizeRoleName(optional($this->role)->name);

        return in_array($currentRole, array_map([$this, 'normalizeRoleName'], $roleNames), true);
    }

    protected function normalizeRoleName($roleName)
    {
        $normalized = str_replace([' ', '-'], '_', strtolower(trim((string) $roleName)));

        return match ($normalized) {
            'superadmin' => Role::SUPER_ADMIN,
            'superuser' => Role::SUPER_USER,
            default => $normalized,
        };
    }

    public function isSuperAdmin()
    {
        return $this->hasRole(Role::SUPER_ADMIN);
    }

    public function isAdmin()
    {
        return $this->hasAnyRole([Role::ADMIN, Role::SUPER_USER]);
    }

    public function isSuperUser()
    {
        return $this->hasRole(Role::SUPER_USER);
    }

    public function isCareStaff()
    {
        return $this->hasAnyPermission(['Manage patients', 'Admissions', 'Patient report']);
    }

    public function isCashier()
    {
        return $this->hasAnyPermission(['Make payment', 'Patient wallets', 'Payment report']);
    }

    public function isPhysiotherapist()
    {
        return $this->hasAnyPermission(['Physio assessments', 'Medical history', 'Physio billing']);
    }

    public function isAccountStaff()
    {
        return $this->hasAnyPermission(['Journal entry', 'Expenses', 'Budgets', 'GL setup', 'Cash and accounting reports']);
    }

    protected static function boot()
    {
        parent::boot();

        static::updating(function ($user) {
            AuditTrail::logUpdate('User', $user->id, auth()->user(), $user->getChanges());
        });

        static::deleting(function ($user) {
            AuditTrail::logDelete('User', $user->id, auth()->user());
        });
    }
}
