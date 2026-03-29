<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Patient extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'branch_id',
        'patient_name',
        'age',
        'sex',
        'address',
        'card_number',
        'date_opened',
        'birthday',
        'profile_picture',
        'phone_number',
        'email',
        'referrer_name',
        'referrer_phone',
        'diagnosis',
        'next_of_kin_name',
        'next_of_kin_address',
        'next_of_kin_phone',
        'next_of_kin_email',
        'patient_type',
        'has_discount_override',
        'discount_override_amount',
        'discount_override_note',
        'preferred_billing_mode',
        'preferred_billing_range_id',
        'receive_sms',
        'receive_email',
        'notes',
        'is_active',
    ];

    protected $casts = [
        'date_opened' => 'date',
        'birthday' => 'date',
        'has_discount_override' => 'boolean',
        'discount_override_amount' => 'decimal:2',
        'receive_sms' => 'boolean',
        'receive_email' => 'boolean',
        'is_active' => 'boolean',
    ];

    // Relationships
    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function wallet()
    {
        return $this->hasOne(PatientWallet::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function admissions()
    {
        return $this->hasMany(Admission::class);
    }

    public function activeAdmission()
    {
        return $this->hasOne(Admission::class)->where('status', 'active');
    }

    public function physiotherapyAssessment()
    {
        return $this->hasOne(PhysiotherapyAssessment::class);
    }

    public function preferredBillingRange()
    {
        return $this->belongsTo(BillingRange::class, 'preferred_billing_range_id');
    }

    public function owedAmount()
    {
        return max($this->accruedDebitAmount() - $this->walletDepositedAmount(), 0);
    }

    public function resolveClientPricing()
    {
        $clientPricings = ClientPricing::where('is_active', true)
            ->where('patient_type', $this->patient_type)
            ->where(function ($query) {
                $query->where('branch_id', $this->branch_id)->orWhereNull('branch_id');
            })
            ->orderByRaw('CASE WHEN branch_id IS NULL THEN 1 ELSE 0 END')
            ->get();

        return $clientPricings->first(function ($pricing) {
            return (int) $pricing->branch_id === (int) $this->branch_id;
        }) ?: $clientPricings->firstWhere('branch_id', null);
    }

    public function configuredBillingAmount()
    {
        if ($this->has_discount_override && $this->discount_override_amount !== null) {
            return (float) $this->discount_override_amount;
        }

        return (float) optional($this->resolveClientPricing())->price;
    }

    public function billingCycleDays()
    {
        return max((int) optional($this->resolveClientPricing())->billing_cycle_days, 1);
    }

    public function dailyDebitAmount()
    {
        return round($this->configuredBillingAmount() / $this->billingCycleDays(), 2);
    }

    public function ledgerStartDate()
    {
        $activeAdmission = $this->relationLoaded('activeAdmission')
            ? $this->activeAdmission
            : $this->activeAdmission()->first();

        if ($this->patient_type === 'in_patient' && $activeAdmission && $activeAdmission->admission_date) {
            return $activeAdmission->admission_date instanceof Carbon
                ? $activeAdmission->admission_date
                : Carbon::parse($activeAdmission->admission_date);
        }

        if ($this->date_opened) {
            return $this->date_opened instanceof Carbon
                ? $this->date_opened
                : Carbon::parse($this->date_opened);
        }

        return null;
    }

    public function ledgerDays()
    {
        $startDate = $this->ledgerStartDate();

        if (!$startDate) {
            return 0;
        }

        return max($startDate->copy()->startOfDay()->diffInDays(now()->startOfDay()) + 1, 1);
    }

    public function accruedDebitAmount()
    {
        return round($this->dailyDebitAmount() * $this->ledgerDays(), 2);
    }

    public function walletDepositedAmount()
    {
        $wallet = $this->relationLoaded('wallet') ? $this->wallet : $this->wallet()->first();

        if (!$wallet) {
            return 0;
        }

        return round((float) $wallet->balance + (float) $wallet->bank_balance, 2);
    }

    public function walletNetBalance()
    {
        return round($this->walletDepositedAmount() - $this->accruedDebitAmount(), 2);
    }

    public function getInPatientPriceAttribute()
    {
        return (float) optional($this->resolvePricingForType('in_patient'))->price;
    }

    public function getOutPatientPriceAttribute()
    {
        return (float) optional($this->resolvePricingForType('out_patient'))->price;
    }

    public function getActivePriceAttribute()
    {
        return $this->configuredBillingAmount();
    }

    protected function resolvePricingForType(string $patientType)
    {
        $clientPricings = ClientPricing::where('is_active', true)
            ->where('patient_type', $patientType)
            ->where(function ($query) {
                $query->where('branch_id', $this->branch_id)->orWhereNull('branch_id');
            })
            ->orderByRaw('CASE WHEN branch_id IS NULL THEN 1 ELSE 0 END')
            ->get();

        return $clientPricings->first(function ($pricing) {
            return (int) $pricing->branch_id === (int) $this->branch_id;
        }) ?: $clientPricings->firstWhere('branch_id', null);
    }

    protected static function boot()
    {
        parent::boot();

        static::created(function ($patient) {
            PatientWallet::create(['patient_id' => $patient->id]);
            AuditTrail::logCreate('Patient', $patient->id, auth()->user());
        });

        static::updating(function ($patient) {
            AuditTrail::logUpdate('Patient', $patient->id, auth()->user(), $patient->getChanges());
        });

        static::deleting(function ($patient) {
            AuditTrail::logDelete('Patient', $patient->id, auth()->user());
        });
    }
}
