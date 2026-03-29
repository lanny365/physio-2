<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'branch_id',
        'patient_id',
        'cashier_id',
        'bank_account_id',
        'billing_range_id',
        'amount',
        'billing_category',
        'payment_type',
        'payment_reference',
        'notes',
        'status',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function cashier()
    {
        return $this->belongsTo(User::class, 'cashier_id');
    }

    public function bankAccount()
    {
        return $this->belongsTo(BankAccount::class);
    }

    public function billingRange()
    {
        return $this->belongsTo(BillingRange::class);
    }

    public static function ensurePatientDepositLiabilityAccount(?int $branchId): ?GlAccount
    {
        $account = GlAccount::query()
            ->where('account_type', 'liability')
            ->where('account_name', 'Patient Deposit Liability')
            ->where(function ($query) use ($branchId) {
                $query->where('branch_id', $branchId)->orWhereNull('branch_id');
            })
            ->orderByRaw('CASE WHEN branch_id IS NULL THEN 1 ELSE 0 END')
            ->first();

        if ($account) {
            return $account;
        }

        $branch = $branchId ? Branch::find($branchId) : null;
        $baseCode = $branch ? strtoupper($branch->branch_code) . '-PATIENT-DEPOSIT-LIABILITY' : 'PATIENT-DEPOSIT-LIABILITY';
        $accountCode = $baseCode;
        $suffix = 1;

        while (GlAccount::where('account_code', $accountCode)->exists()) {
            $suffix++;
            $accountCode = $baseCode . '-' . $suffix;
        }

        return GlAccount::create([
            'branch_id' => $branchId,
            'account_code' => $accountCode,
            'account_name' => 'Patient Deposit Liability',
            'account_type' => 'liability',
            'description' => 'Auto-generated liability account for patient wallet deposits.',
            'is_active' => true,
        ]);
    }

    public static function resolveReferencePrefix(?string $billingCategory, bool $isDiscounted = false): string
    {
        return match (true) {
            $isDiscounted => 'DS',
            $billingCategory === 'in_ward' => 'IN',
            $billingCategory === 'out_ward' => 'OU',
            $billingCategory === 'range_billing' => 'BL',
            default => 'BL',
        };
    }

    public static function generateUniqueReference(
        ?int $branchId,
        ?int $patientId,
        ?string $billingCategory,
        bool $isDiscounted = false,
        ?CarbonInterface $timestamp = null
    ): string {
        $prefix = static::resolveReferencePrefix($billingCategory, $isDiscounted);
        $timestamp = $timestamp ?? now();
        $year = $timestamp->format('y');
        $pattern = "{$prefix}/{$year}/";

        $lastSequence = static::query()
            ->where('payment_reference', 'like', $pattern.'%')
            ->pluck('payment_reference')
            ->map(function ($reference) use ($prefix, $year) {
                if (!is_string($reference)) {
                    return null;
                }

                if (!preg_match('/^'.preg_quote($prefix, '/').'\/'.preg_quote($year, '/').'\/(\d{7})$/', $reference, $matches)) {
                    return null;
                }

                return (int) $matches[1];
            })
            ->filter()
            ->max() ?? 0;

        return sprintf('%s/%s/%07d', $prefix, $year, $lastSequence + 1);
    }

    public static function isLegacyAutoReference(?string $reference): bool
    {
        if (!is_string($reference) || trim($reference) === '') {
            return false;
        }

        return (bool) preg_match('/^(DISC|INW|OUT|RNG|PAY)-\d{14}-BR\d+-PT\d+-[A-Z0-9]{4}$/', $reference);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($payment) {
            if (filled($payment->payment_reference)) {
                $payment->payment_reference = trim((string) $payment->payment_reference);

                return;
            }

            $payment->payment_reference = static::generateUniqueReference(
                $payment->branch_id,
                $payment->patient_id,
                $payment->billing_category,
                false,
                $payment->created_at
            );
        });

        static::created(function ($payment) {
            $wallet = $payment->patient->wallet;
            $liabilityAccount = static::ensurePatientDepositLiabilityAccount($payment->branch_id);

            if ($payment->payment_type === 'cash') {
                $wallet->balance += $payment->amount;
            } elseif (in_array($payment->payment_type, ['bank_transfer', 'pos'], true)) {
                $wallet->bank_balance += $payment->amount;
            }

            if ($liabilityAccount && (int) $wallet->liability_gl_account_id !== (int) $liabilityAccount->id) {
                $wallet->liability_gl_account_id = $liabilityAccount->id;
            }

            $wallet->save();

            JournalEntry::firstOrCreate([
                'reference' => $payment->payment_reference,
                'account_type' => 'liability',
            ], [
                'branch_id' => $payment->branch_id,
                'user_id' => auth()->id(),
                'gl_account_id' => $liabilityAccount?->id,
                'entry_date' => $payment->created_at?->toDateString() ?? now()->toDateString(),
                'description' => 'Patient deposit liability recognized for ' . ($payment->patient->patient_name ?? 'patient'),
                'debit' => 0,
                'credit' => $payment->amount,
                'status' => 'posted',
            ]);

            AuditTrail::logCreate('Payment', $payment->id, auth()->user());
        });

        static::updating(function ($payment) {
            AuditTrail::logUpdate('Payment', $payment->id, auth()->user(), $payment->getChanges());
        });

        static::deleting(function ($payment) {
            AuditTrail::logDelete('Payment', $payment->id, auth()->user());
        });
    }
}
