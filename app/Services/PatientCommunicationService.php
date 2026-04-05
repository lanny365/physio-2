<?php

namespace App\Services;

use App\Models\CommunicationDispatch;
use App\Models\CommunicationSetup;
use App\Models\Patient;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;

class PatientCommunicationService
{
    public function dispatchReferralAppreciationForPatient(Patient $patient): int
    {
        if (blank($patient->referrer_phone) || blank($patient->referrer_name)) {
            return 0;
        }

        $setups = CommunicationSetup::query()
            ->where('is_active', true)
            ->where('channel_type', 'sms')
            ->get();

        $count = 0;

        foreach ($setups as $setup) {
            $alreadyLogged = CommunicationDispatch::query()
                ->where('patient_id', $patient->id)
                ->where('communication_setup_id', $setup->id)
                ->where('message_type', 'referral_appreciation')
                ->exists();

            if ($alreadyLogged) {
                continue;
            }

            $message = $this->renderTemplate($setup->referral_message ?: CommunicationSetup::defaultReferralMessage(), [
                '{app_name}' => config('app.name', 'Physio Fit'),
                '{branch_name}' => $patient->branch?->branch_name ?? 'Physio Fit',
                '{patient_name}' => $patient->patient_name,
                '{referrer_name}' => $patient->referrer_name,
                '{sender_name}' => $setup->sender_name ?: config('app.name', 'Physio Fit'),
                '{date_opened}' => optional($patient->date_opened)->format('F d, Y') ?? now()->format('F d, Y'),
            ]);

            $dispatch = CommunicationDispatch::create([
                'communication_setup_id' => $setup->id,
                'patient_id' => $patient->id,
                'channel_type' => 'sms',
                'message_type' => 'referral_appreciation',
                'recipient_name' => $patient->referrer_name,
                'recipient_contact' => $patient->referrer_phone,
                'subject' => $setup->referral_subject ?: CommunicationSetup::defaultReferralSubject(),
                'message' => $message,
                'status' => 'queued',
                'payload' => [
                    'patient_name' => $patient->patient_name,
                    'referrer_name' => $patient->referrer_name,
                    'branch_name' => $patient->branch?->branch_name,
                ],
            ]);

            $this->attemptSmsDelivery($dispatch, $setup, $patient->referrer_phone);
            $count++;
        }

        return $count;
    }

    public function dispatchBirthdayMessagesForDate($date = null): int
    {
        $targetDate = $date ? Carbon::parse($date) : now();
        $month = $targetDate->month;
        $day = $targetDate->day;

        $patients = Patient::with('branch')
            ->where('is_active', true)
            ->whereMonth('birthday', $month)
            ->whereDay('birthday', $day)
            ->get();

        $setups = CommunicationSetup::query()
            ->where('is_active', true)
            ->get();

        $count = 0;

        foreach ($patients as $patient) {
            foreach ($setups as $setup) {
                $recipient = $this->resolveBirthdayRecipient($patient, $setup->channel_type);
                if (!$recipient) {
                    continue;
                }

                $alreadyLogged = CommunicationDispatch::query()
                    ->where('patient_id', $patient->id)
                    ->where('communication_setup_id', $setup->id)
                    ->where('message_type', 'birthday')
                    ->whereDate('created_at', $targetDate->toDateString())
                    ->exists();

                if ($alreadyLogged) {
                    continue;
                }

                $subject = $setup->birthday_subject ?: CommunicationSetup::defaultBirthdaySubject();
                $message = $this->renderTemplate($setup->birthday_message ?: CommunicationSetup::defaultBirthdayMessage(), [
                    '{app_name}' => config('app.name', 'Physio Fit'),
                    '{branch_name}' => $patient->branch?->branch_name ?? 'Physio Fit',
                    '{patient_name}' => $patient->patient_name,
                    '{sender_name}' => $setup->sender_name ?: config('app.name', 'Physio Fit'),
                    '{birthday}' => optional($patient->birthday)->format('F d'),
                ]);

                $dispatch = CommunicationDispatch::create([
                    'communication_setup_id' => $setup->id,
                    'patient_id' => $patient->id,
                    'channel_type' => $setup->channel_type,
                    'message_type' => 'birthday',
                    'recipient_name' => $patient->patient_name,
                    'recipient_contact' => $recipient,
                    'subject' => $subject,
                    'message' => $message,
                    'status' => $setup->channel_type === 'email' ? 'pending' : 'queued',
                    'payload' => [
                        'birthday' => optional($patient->birthday)->toDateString(),
                        'branch_name' => $patient->branch?->branch_name,
                    ],
                ]);

                if ($setup->channel_type === 'email') {
                    $this->attemptEmailDelivery($dispatch, $recipient, $patient->patient_name, $subject, $message, $setup->sender_name);
                }

                if ($setup->channel_type === 'sms') {
                    $this->attemptSmsDelivery($dispatch, $setup, $recipient);
                }

                $count++;
            }
        }

        return $count;
    }

    protected function resolveBirthdayRecipient(Patient $patient, string $channelType): ?string
    {
        return match ($channelType) {
            'sms' => $patient->receive_sms ? $patient->phone_number : null,
            'email' => $patient->receive_email ? $patient->email : null,
            default => null,
        };
    }

    protected function attemptEmailDelivery(
        CommunicationDispatch $dispatch,
        string $recipient,
        string $recipientName,
        string $subject,
        string $message,
        ?string $senderName = null
    ): void {
        try {
            Mail::raw($message, function ($mail) use ($recipient, $recipientName, $subject, $senderName) {
                $mail->to($recipient, $recipientName)
                    ->subject($subject);

                if ($senderName) {
                    $mail->from(config('mail.from.address'), $senderName);
                }
            });

            $dispatch->update([
                'status' => 'sent',
                'sent_at' => now(),
            ]);
        } catch (\Throwable $exception) {
            $dispatch->update([
                'status' => 'failed',
                'error_message' => $exception->getMessage(),
            ]);
        }
    }

    protected function attemptSmsDelivery(CommunicationDispatch $dispatch, CommunicationSetup $setup, string $recipient): void
    {
        try {
            $result = app(KudiSmsService::class)->send($setup, $recipient, $dispatch->message);

            $dispatch->update([
                'status' => $result['successful'] ? 'sent' : 'failed',
                'sent_at' => $result['successful'] ? now() : null,
                'error_message' => $result['successful'] ? null : ($result['human_message'] ?? ($result['body'] !== '' ? $result['body'] : 'KudiSMS returned an unsuccessful response.')),
                'payload' => array_merge($dispatch->payload ?? [], [
                    'sms_response' => $result,
                ]),
            ]);
        } catch (\Throwable $exception) {
            $dispatch->update([
                'status' => 'failed',
                'error_message' => $exception->getMessage(),
            ]);
        }
    }

    protected function renderTemplate(string $template, array $variables): string
    {
        return strtr($template, $variables);
    }
}
