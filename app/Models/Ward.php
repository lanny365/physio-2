<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ward extends Model
{
    use HasFactory;

    protected $fillable = [
        'branch_id',
        'ward_name',
        'ward_type',
        'description',
        'capacity',
        'inward_charge',
        'outward_charge',
        'discount_rate',
        'is_active',
    ];

    protected $casts = [
        'inward_charge' => 'decimal:2',
        'outward_charge' => 'decimal:2',
        'discount_rate' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function admissions()
    {
        return $this->hasMany(Admission::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function activeAdmissions()
    {
        return $this->admissions()->where('status', 'active');
    }

    public function getAvailableBedsAttribute()
    {
        return $this->capacity - $this->activeAdmissions()->count();
    }

    protected static function boot()
    {
        parent::boot();

        static::created(function ($ward) {
            AuditTrail::logCreate('Ward', $ward->id, auth()->user());
        });
    }
}
