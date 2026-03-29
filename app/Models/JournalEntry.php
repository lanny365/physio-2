<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JournalEntry extends Model
{
    use HasFactory;

    protected $fillable = [
        'branch_id',
        'user_id',
        'gl_account_id',
        'entry_date',
        'reference',
        'description',
        'debit',
        'credit',
        'account_type',
        'status',
    ];

    protected $casts = [
        'entry_date' => 'date',
        'debit' => 'decimal:2',
        'credit' => 'decimal:2',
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

        static::created(function ($entry) {
            AuditTrail::logCreate('JournalEntry', $entry->id, auth()->user());
        });

        static::updating(function ($entry) {
            AuditTrail::logUpdate('JournalEntry', $entry->id, auth()->user(), $entry->getChanges());
        });
    }
}
