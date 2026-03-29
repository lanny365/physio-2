<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Budget extends Model
{
    use HasFactory;

    protected $fillable = [
        'branch_id',
        'gl_account_id',
        'budget_name',
        'category',
        'amount',
        'period_start',
        'period_end',
        'notes',
        'status',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'period_start' => 'date',
        'period_end' => 'date',
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function glAccount()
    {
        return $this->belongsTo(GlAccount::class);
    }

    protected static function boot()
    {
        parent::boot();

        static::created(function ($budget) {
            AuditTrail::logCreate('Budget', $budget->id, auth()->user());
        });

        static::updating(function ($budget) {
            AuditTrail::logUpdate('Budget', $budget->id, auth()->user(), $budget->getChanges());
        });
    }
}
