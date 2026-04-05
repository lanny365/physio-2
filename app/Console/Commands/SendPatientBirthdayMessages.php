<?php

namespace App\Console\Commands;

use App\Services\PatientCommunicationService;
use Illuminate\Console\Command;

class SendPatientBirthdayMessages extends Command
{
    protected $signature = 'patients:send-birthday-messages {--date=}';

    protected $description = 'Prepare and send birthday messages for patients celebrating today.';

    public function handle(PatientCommunicationService $communicationService): int
    {
        $count = $communicationService->dispatchBirthdayMessagesForDate($this->option('date'));

        $this->info("Birthday communication run completed. Dispatches prepared: {$count}.");

        return self::SUCCESS;
    }
}
