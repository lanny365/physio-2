<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Admission extends Model
{
    use HasFactory;

    protected $fillable = [
        'branch_id',
        'patient_id',
        'ward_id',
        'admission_type',
        'admission_date',
        'discharge_date',
        'admission_notes',
        'status',
    ];

    protected $casts = [
        'admission_date' => 'datetime',
        'discharge_date' => 'datetime',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function ward()
    {
        return $this->belongsTo(Ward::class);
    }

    public function getChargeAttribute()
    {
        $rate = $this->admission_type === 'in_patient' ? $this->ward->inward_charge : $this->ward->outward_charge;

        if ($this->ward->discount_rate > 0) {
            $rate = $rate * (1 - ($this->ward->discount_rate / 100));
        }

        // Calculate days
        $discharge = $this->discharge_date ?? now();
        $days = \Carbon\Carbon::parse($this->admission_date)->diffInDays($discharge);

        return $rate * max($days, 1);
    }

    protected static function boot()
    {
        parent::boot();

        static::created(function ($admission) {
            AuditTrail::logCreate('Admission', $admission->id, auth()->user());
        });

        static::updating(function ($admission) {
            AuditTrail::logUpdate('Admission', $admission->id, auth()->user(), $admission->getChanges());
        });
    }
}
