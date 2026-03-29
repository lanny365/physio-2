<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PatientWalletTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_wallet_id',
        'patient_id',
        'branch_id',
        'payment_id',
        'liability_gl_account_id',
        'income_gl_account_id',
        'transaction_date',
        'transaction_type',
        'source',
        'reference',
        'channel',
        'description',
        'deposit_amount',
        'withdrawal_amount',
        'net_effect',
    ];

    protected $casts = [
        'transaction_date' => 'date',
        'deposit_amount' => 'decimal:2',
        'withdrawal_amount' => 'decimal:2',
        'net_effect' => 'decimal:2',
    ];

    public function wallet()
    {
        return $this->belongsTo(PatientWallet::class, 'patient_wallet_id');
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function incomeGlAccount()
    {
        return $this->belongsTo(GlAccount::class, 'income_gl_account_id');
    }
}
