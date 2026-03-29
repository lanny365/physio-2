<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    use HasFactory;

    protected $fillable = [
        'branch_id',
        'user_id',
        'gl_account_id',
        'expense_name',
        'description',
        'amount',
        'category',
        'expense_date',
        'payment_method',
        'reference_number',
        'status',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'expense_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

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

        static::created(function ($expense) {
            AuditTrail::logCreate('Expense', $expense->id, auth()->user());
        });

        static::updating(function ($expense) {
            AuditTrail::logUpdate('Expense', $expense->id, auth()->user(), $expense->getChanges());
        });
    }
}
