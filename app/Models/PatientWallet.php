<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PatientWallet extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'liability_gl_account_id',
        'income_gl_account_id',
        'balance',
        'bank_balance',
        'recognized_debit_amount',
    ];

    protected $casts = [
        'balance' => 'decimal:2',
        'bank_balance' => 'decimal:2',
        'recognized_debit_amount' => 'decimal:2',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function incomeGlAccount()
    {
        return $this->belongsTo(GlAccount::class, 'income_gl_account_id');
    }

    public function liabilityGlAccount()
    {
        return $this->belongsTo(GlAccount::class, 'liability_gl_account_id');
    }

    public function transactions()
    {
        return $this->hasMany(PatientWalletTransaction::class, 'patient_wallet_id');
    }

    public function getTotalBalanceAttribute()
    {
        return $this->balance + $this->bank_balance;
    }

    public function getAccruedDebitAttribute()
    {
        return $this->patient ? $this->patient->accruedDebitAmount() : 0;
    }

    public function getNetBalanceAttribute()
    {
        return $this->patient ? $this->patient->walletNetBalance() : $this->total_balance;
    }
}
