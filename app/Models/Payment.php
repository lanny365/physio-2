<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
        $parentCategory = GlAccount::query()
            ->where('account_code', '201')
            ->where('account_type', 'liability')
            ->where(function ($query) use ($branchId) {
                $query->where('branch_id', $branchId)->orWhereNull('branch_id');
            })
            ->orderByRaw('CASE WHEN branch_id IS NULL THEN 1 ELSE 0 END')
            ->first();

        if (!$parentCategory) {
            $parentCategory = GlAccount::query()
                ->where('account_type', 'liability')
                ->whereRaw('LENGTH(account_code) = 3')
                ->where(function ($query) use ($branchId) {
                    $query->where('branch_id', $branchId)->orWhereNull('branch_id');
                })
                ->orderBy('account_code')
                ->first();
        }

        $subAccount = GlAccount::query()
            ->where('account_code', '20101')
            ->where(function ($query) use ($branchId) {
                $query->where('branch_id', $branchId)->orWhereNull('branch_id');
            })
            ->orderByRaw('CASE WHEN branch_id IS NULL THEN 1 ELSE 0 END')
            ->first();

        if ($subAccount) {
            $updates = [];

            if ($subAccount->account_type !== 'liability') {
                $updates['account_type'] = 'liability';
            }

            if ($parentCategory && (int) $subAccount->parent_id !== (int) $parentCategory->id) {
                $updates['parent_id'] = $parentCategory->id;
            }

            if (($subAccount->account_name ?? '') !== 'Patient Deposit Liability') {
                $updates['account_name'] = 'Patient Deposit Liability';
            }

            if ($updates !== []) {
                $subAccount->update($updates);
                $subAccount->refresh();
            }
        }

        if (!$subAccount && $parentCategory) {
            $subAccount = GlAccount::create([
                'branch_id' => $parentCategory->branch_id,
                'parent_id' => $parentCategory->id,
                'account_code' => '20101',
                'account_name' => 'Patient Deposit Liability',
                'account_type' => 'liability',
                'description' => 'Parent liability account for patient deposits and cashier collections.',
                'is_active' => true,
            ]);
        }

        $detailAccount = GlAccount::query()
            ->where('account_code', '2010101')
            ->where(function ($query) use ($branchId) {
                $query->where('branch_id', $branchId)->orWhereNull('branch_id');
            })
            ->orderByRaw('CASE WHEN branch_id IS NULL THEN 1 ELSE 0 END')
            ->first();

        if ($detailAccount) {
            $updates = [];

            if ($detailAccount->account_type !== 'liability') {
                $updates['account_type'] = 'liability';
            }

            if ($subAccount && (int) $detailAccount->parent_id !== (int) $subAccount->id) {
                $updates['parent_id'] = $subAccount->id;
            }

            if (($detailAccount->account_name ?? '') !== 'Patient Deposit Liability') {
                $updates['account_name'] = 'Patient Deposit Liability';
            }

            if ($updates !== []) {
                $detailAccount->update($updates);
                $detailAccount->refresh();
            }

            return $detailAccount;
        }

        if ($subAccount) {
            return GlAccount::create([
                'branch_id' => $subAccount->branch_id,
                'parent_id' => $subAccount->id,
                'account_code' => '2010101',
                'account_name' => 'Patient Deposit Liability',
                'account_type' => 'liability',
                'description' => 'Deposit liability detail account for cashier collections.',
                'is_active' => true,
            ]);
        }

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

    protected static function ensureAssetSettlementAccount(?int $branchId, string $accountName, string $description): ?GlAccount
    {
        $account = GlAccount::query()
            ->where('account_type', 'asset')
            ->where('account_name', $accountName)
            ->where(function ($query) use ($branchId) {
                $query->where('branch_id', $branchId)->orWhereNull('branch_id');
            })
            ->orderByRaw('CASE WHEN branch_id IS NULL THEN 1 ELSE 0 END')
            ->first();

        if ($account) {
            return $account;
        }

        $parentCategory = GlAccount::query()
            ->where('account_type', 'asset')
            ->where('account_code', '102')
            ->where(function ($query) use ($branchId) {
                $query->where('branch_id', $branchId)->orWhereNull('branch_id');
            })
            ->orderByRaw('CASE WHEN branch_id IS NULL THEN 1 ELSE 0 END')
            ->first();

        if (!$parentCategory) {
            $parentCategory = GlAccount::query()
                ->where('account_type', 'asset')
                ->whereRaw('LENGTH(account_code) = 3')
                ->where(function ($query) use ($branchId) {
                    $query->where('branch_id', $branchId)->orWhereNull('branch_id');
                })
                ->orderBy('account_code')
                ->first();
        }

        if (!$parentCategory) {
            return null;
        }

        $prefix = (string) $parentCategory->account_code;
        $existingCodes = GlAccount::query()
            ->where('account_type', 'asset')
            ->whereRaw('LENGTH(account_code) = 5')
            ->where('account_code', 'like', $prefix . '%')
            ->pluck('account_code')
            ->map(fn ($code) => (int) substr((string) $code, strlen($prefix)))
            ->filter(fn ($suffix) => $suffix > 0)
            ->all();

        $nextSuffix = 1;
        while (in_array($nextSuffix, $existingCodes, true)) {
            $nextSuffix++;
        }

        return GlAccount::create([
            'branch_id' => $branchId,
            'parent_id' => $parentCategory->id,
            'account_code' => $prefix . str_pad((string) $nextSuffix, 2, '0', STR_PAD_LEFT),
            'account_name' => $accountName,
            'account_type' => 'asset',
            'description' => $description,
            'is_active' => true,
        ]);
    }

    public static function resolveSettlementGlAccount(self $payment): ?GlAccount
    {
        $bankAccount = $payment->relationLoaded('bankAccount')
            ? $payment->bankAccount
            : $payment->bankAccount()->first();

        if (!$bankAccount) {
            return null;
        }

        if ($bankAccount->glAccount) {
            return $bankAccount->glAccount;
        }

        if ($bankAccount->gl_account_id) {
            $attachedAccount = GlAccount::find($bankAccount->gl_account_id);
            if ($attachedAccount) {
                return $attachedAccount;
            }
        }

        $settlementAccount = static::ensureAssetSettlementAccount(
            $bankAccount->branch_id ?: $payment->branch_id,
            $bankAccount->account_name,
            'Auto-generated settlement account for bank/POS teller receipts.'
        );

        if ($settlementAccount && (int) $bankAccount->gl_account_id !== (int) $settlementAccount->id) {
            $bankAccount->gl_account_id = $settlementAccount->id;
            $bankAccount->save();
        }

        return $settlementAccount;
    }

    public static function syncAccountingEntriesForPayment(self $payment): void
    {
        $payment->loadMissing(['patient.wallet', 'bankAccount.glAccount', 'cashier.glAccount']);

        $wallet = $payment->patient?->wallet;
        if (!$wallet) {
            return;
        }

        $postingBranchId = $payment->bankAccount?->branch_id ?: $payment->branch_id;
        $liabilityAccount = static::ensurePatientDepositLiabilityAccount($postingBranchId);
        if ($liabilityAccount && (int) $wallet->liability_gl_account_id !== (int) $liabilityAccount->id) {
            $wallet->liability_gl_account_id = $liabilityAccount->id;
            $wallet->save();
        }

        JournalEntry::updateOrCreate([
            'reference' => $payment->payment_reference,
            'account_type' => 'liability',
        ], [
            'branch_id' => $postingBranchId,
            'user_id' => $payment->cashier_id ?: auth()->id(),
            'gl_account_id' => $liabilityAccount?->id,
            'entry_date' => $payment->created_at?->toDateString() ?? now()->toDateString(),
            'description' => 'Cashier collection liability recognized for ' . ($payment->patient->patient_name ?? 'patient'),
            'debit' => 0,
            'credit' => $payment->amount,
            'status' => 'posted',
        ]);

        $settlementAccount = static::resolveSettlementGlAccount($payment);
        if ($settlementAccount) {
            $settlementLabel = $payment->payment_type === 'cash'
                ? ($payment->cashier?->glAccount?->account_name ?? 'cash on hand')
                : ($payment->bankAccount->account_name ?? strtoupper(str_replace('_', ' ', (string) $payment->payment_type)));

            JournalEntry::updateOrCreate([
                'reference' => $payment->payment_reference,
                'account_type' => 'asset',
            ], [
                'branch_id' => $postingBranchId,
                'user_id' => $payment->cashier_id ?: auth()->id(),
                'gl_account_id' => $settlementAccount->id,
                'entry_date' => $payment->created_at?->toDateString() ?? now()->toDateString(),
                'description' => 'Settlement debit recognized for ' . $settlementLabel,
                'debit' => $payment->amount,
                'credit' => 0,
                'status' => 'posted',
            ]);
        }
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
            $payment->loadMissing('patient.wallet');

            $wallet = $payment->patient?->wallet;
            if ($wallet) {
                if ($payment->payment_type === 'cash') {
                    $wallet->balance = round((float) $wallet->balance + (float) $payment->amount, 2);
                } elseif (in_array($payment->payment_type, ['bank_transfer', 'pos'], true)) {
                    $wallet->bank_balance = round((float) $wallet->bank_balance + (float) $payment->amount, 2);
                }

                $wallet->save();
            }

            static::syncAccountingEntriesForPayment($payment);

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
