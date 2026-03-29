<?php

namespace App\Console\Commands;

use App\Models\Payment;
use Illuminate\Console\Command;

class BackfillPaymentReferences extends Command
{
    protected $signature = 'payments:backfill-references {--dry-run : Preview the number of payments that would be updated}';

    protected $description = 'Backfill missing payment references for historical transactions.';

    public function handle(): int
    {
        $query = Payment::with('patient')
            ->where(function ($builder) {
                $builder->whereNull('payment_reference')
                    ->orWhere('payment_reference', '');
            })
            ->orderBy('id');

        $legacyIds = Payment::query()
            ->whereNotNull('payment_reference')
            ->pluck('id', 'payment_reference')
            ->filter(function ($id, $reference) {
                return Payment::isLegacyAutoReference($reference);
            })
            ->values();

        if ($legacyIds->isNotEmpty()) {
            $query->orWhereIn('id', $legacyIds->all());
        }

        $total = (clone $query)->count();

        if ($total === 0) {
            $this->info('No missing payment references found.');

            return self::SUCCESS;
        }

        if ($this->option('dry-run')) {
            $this->info("{$total} payment(s) will be normalized to the new reference format.");

            return self::SUCCESS;
        }

        $updated = 0;

        $query->chunkById(200, function ($payments) use (&$updated) {
            foreach ($payments as $payment) {
                $reference = Payment::generateUniqueReference(
                    $payment->branch_id,
                    $payment->patient_id,
                    $payment->billing_category,
                    $this->isDiscountedPayment($payment),
                    $payment->created_at
                );

                $payment->forceFill([
                    'payment_reference' => $reference,
                ])->saveQuietly();

                $updated++;
            }
        });

        $this->info("Normalized {$updated} payment reference(s) to the new format.");
        $this->line('Discount prefixes are best-effort for old records and are inferred from stored patient discount settings or discount wording in notes.');

        return self::SUCCESS;
    }

    protected function isDiscountedPayment(Payment $payment): bool
    {
        if ($payment->billing_category === 'range_billing') {
            return false;
        }

        $notes = strtolower((string) $payment->notes);
        $notesSuggestDiscount = str_contains($notes, 'discount') || str_contains($notes, 'disc');
        $patientHasDiscount = (bool) optional($payment->patient)->has_discount_override
            && optional($payment->patient)->discount_override_amount !== null;

        return $notesSuggestDiscount || $patientHasDiscount;
    }
}
