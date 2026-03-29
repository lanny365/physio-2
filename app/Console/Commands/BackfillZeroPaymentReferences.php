<?php

namespace App\Console\Commands;

use App\Models\Payment;
use Illuminate\Console\Command;

class BackfillZeroPaymentReferences extends Command
{
    protected $signature = 'payments:backfill-zero-references {--dry-run : Preview how many payments will be updated}';

    protected $description = 'Backfill blank payment references with 00.';

    public function handle(): int
    {
        $query = Payment::query()->where(function ($builder) {
            $builder->whereNull('payment_reference')
                ->orWhere('payment_reference', '')
                ->orWhereRaw("TRIM(payment_reference) = ''");
        });

        $count = (clone $query)->count();

        if ($count === 0) {
            $this->info('No blank payment references found.');

            return self::SUCCESS;
        }

        if ($this->option('dry-run')) {
            $this->info("{$count} payment reference(s) will be set to 00.");

            return self::SUCCESS;
        }

        $updated = $query->update([
            'payment_reference' => '00',
        ]);

        $this->info("Backfilled {$updated} payment reference(s) with 00.");

        return self::SUCCESS;
    }
}
