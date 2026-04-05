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
