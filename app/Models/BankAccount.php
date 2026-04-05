<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BankAccount extends Model
{
    use HasFactory;

    protected $fillable = [
        'branch_id',
        'gl_account_id',
        'payment_channel',
        'account_name',
        'bank_name',
        'account_number',
        'account_identifier',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function glAccount()
    {
        return $this->belongsTo(GlAccount::class);
    }
}
