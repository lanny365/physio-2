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

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone_number',
        'address',
        'profile_picture',
        'role_id',
        'branch_id',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_active' => 'boolean',
        'last_login' => 'datetime',
    ];

    // Relationships
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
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

    // Scope to check if user is superadmin
    public function scopeSuperAdmin($query)
    {
        return $query->whereHas('role', function ($q) {
            $q->where('name', Role::SUPER_ADMIN);
        });
    }

    // Scope to check if user is admin
    public function scopeAdmin($query)
    {
        return $query->whereHas('role', function ($q) {
            $q->whereIn('name', [Role::ADMIN, Role::SUPER_USER]);
        });
    }

    // Scope to check if user is care staff
    public function scopeCareStaff($query)
    {
        return $query->whereHas('role', function ($q) {
            $q->where('name', Role::CARE_STAFF);
        });
    }

    // Scope to check if user is cashier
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

    // Scope to check if user is account staff
    public function scopeAccountStaff($query)
    {
        return $query->whereHas('role', function ($q) {
            $q->where('name', Role::ACCOUNT);
        });
    }

    // Check if user has specific role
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

    // Check if user is superadmin
    public function isSuperAdmin()
    {
        return $this->hasRole(Role::SUPER_ADMIN);
    }

    // Check if user is admin
    public function isAdmin()
    {
        return $this->hasAnyRole([Role::ADMIN, Role::SUPER_USER]);
    }

    public function isSuperUser()
    {
        return $this->hasRole(Role::SUPER_USER);
    }

    // Check if user is care staff
    public function isCareStaff()
    {
        return $this->hasRole(Role::CARE_STAFF);
    }

    // Check if user is cashier
    public function isCashier()
    {
        return $this->hasRole(Role::CASHIER);
    }

    public function isPhysiotherapist()
    {
        return $this->hasRole(Role::PHYSIOTHERAPIST);
    }

    // Check if user is account staff
    public function isAccountStaff()
    {
        return $this->hasRole(Role::ACCOUNT);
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
