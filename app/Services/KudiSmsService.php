<?php

namespace App\Services;

use App\Models\CommunicationSetup;
use Illuminate\Support\Str;
use InvalidArgumentException;
use RuntimeException;

class KudiSmsService
{
    public function send(CommunicationSetup $setup, string $recipient, string $message): array
    {
        $config = $this->parseConfiguration($setup->configuration);
        $kudiConfig = (array) config('physio.sms.kudisms', []);
        $token = $kudiConfig['token'] ?? $config['token'] ?? $config['api_key'] ?? $config['apikey'] ?? null;
        $endpoint = $kudiConfig['endpoint'] ?? $config['endpoint'] ?? 'https://my.kudisms.net/api/sms';
        $gateway = (string) ($kudiConfig['gateway'] ?? $config['gateway'] ?? '2');
        $senderId = trim((string) (($kudiConfig['sender_id'] ?? '') ?: $setup->sender_name ?: ($config['senderid'] ?? $config['sender_id'] ?? '')));
        $normalizedRecipients = $this->normalizeRecipients($recipient);

        if ($token === null || trim((string) $token) === '') {
            throw new InvalidArgumentException('KudiSMS token is missing. Add KUDISMS_TOKEN to .env or token=YOUR_API_KEY to Configuration.');
        }

        if ($senderId === '') {
            throw new InvalidArgumentException('Sender Name is required for KudiSMS and should contain your approved sender ID.');
        }

        if ($normalizedRecipients === '') {
            throw new InvalidArgumentException('Recipient phone number is missing or invalid. Use Nigerian format like 2348012345678.');
        }

        $result = $this->sendThroughGateway($endpoint, trim((string) $token), $senderId, $normalizedRecipients, $message, $gateway);

        if (!$result['successful'] && (($result['decoded']['error_code'] ?? null) === '114')) {
            $fallbackGateway = $this->alternateGateway($gateway);

            if ($fallbackGateway !== null) {
                $fallbackResult = $this->sendThroughGateway($endpoint, trim((string) $token), $senderId, $normalizedRecipients, $message, $fallbackGateway);
                $fallbackResult['attempted_gateways'] = [$gateway, $fallbackGateway];

                if ($fallbackResult['successful']) {
                    return $fallbackResult;
                }

                $fallbackResult['human_message'] = ($fallbackResult['human_message'] ?? 'KudiSMS returned an unsuccessful response.')
                    . ' The app also retried gateway ' . $fallbackGateway . ' automatically.';

                return $fallbackResult;
            }
        }

        return $result;
    }

    protected function isSuccessfulResponse(int $statusCode, string $body, $decoded): bool
    {
        if ($statusCode < 200 || $statusCode >= 300) {
            return false;
        }

        if (is_array($decoded)) {
            $status = Str::lower((string) ($decoded['status'] ?? ''));
            $errorCode = (string) ($decoded['error_code'] ?? '');

            if ($status === 'success') {
                return true;
            }

            if (in_array($errorCode, ['000', '0'], true)) {
                return true;
            }

            if ($status === 'error') {
                return false;
            }
        }

        $bodyLower = Str::lower($body);

        return !Str::contains($bodyLower, ['invalid', 'failed', 'insufficient', 'denied', 'unauthor', 'not allowed']);
    }

    protected function failureMessage(string $body, $decoded, string $gateway): string
    {
        if (is_array($decoded)) {
            $errorCode = (string) ($decoded['error_code'] ?? '');
            $providerMessage = trim((string) ($decoded['msg'] ?? ''));

            if ($errorCode === '114') {
                return 'KudiSMS error 114: no package is attached to gateway ' . $gateway . '. Buy or attach a package for this service in KudiSMS, or switch to the gateway that already has an active package.';
            }

            if ($providerMessage !== '') {
                return $providerMessage;
            }
        }

        return $body !== '' ? $body : 'KudiSMS returned an unsuccessful response.';
    }

    protected function alternateGateway(string $gateway): ?string
    {
        return match ($gateway) {
            '2' => '1',
            '1' => '2',
            default => null,
        };
    }

    protected function sendThroughGateway(string $endpoint, string $token, string $senderId, string $normalizedRecipients, string $message, string $gateway): array
    {
        $response = $this->performRequest($endpoint, [
            'token' => $token,
            'senderID' => $senderId,
            'recipients' => $normalizedRecipients,
            'message' => $message,
            'gateway' => $gateway,
        ]);

        $body = trim($response['body']);
        $decoded = json_decode($body, true);
        $successful = $this->isSuccessfulResponse($response['status_code'], $body, $decoded);

        return [
            'successful' => $successful,
            'status_code' => $response['status_code'],
            'body' => $body,
            'decoded' => is_array($decoded) ? $decoded : null,
            'provider_message' => is_array($decoded) ? (string) ($decoded['msg'] ?? '') : '',
            'human_message' => $successful ? 'Message sent successfully.' : $this->failureMessage($body, $decoded, $gateway),
            'endpoint' => $endpoint,
            'gateway' => $gateway,
            'recipients' => $normalizedRecipients,
        ];
    }

    protected function performRequest(string $endpoint, array $query): array
    {
        $url = $endpoint . (str_contains($endpoint, '?') ? '&' : '?') . http_build_query($query);
        $handle = curl_init($url);

        if ($handle === false) {
            throw new RuntimeException('Unable to initialize cURL for KudiSMS request.');
        }

        curl_setopt_array($handle, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 20,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
        ]);

        $body = curl_exec($handle);
        $statusCode = (int) curl_getinfo($handle, CURLINFO_HTTP_CODE);
        $error = curl_error($handle);
        curl_close($handle);

        if ($body === false) {
            throw new RuntimeException('KudiSMS request failed: ' . ($error !== '' ? $error : 'Unknown cURL error.'));
        }

        return [
            'status_code' => $statusCode,
            'body' => (string) $body,
        ];
    }

    protected function parseConfiguration(?string $configuration): array
    {
        $configuration = trim((string) $configuration);
        if ($configuration === '') {
            return [];
        }

        $decoded = json_decode($configuration, true);
        if (is_array($decoded)) {
            return array_change_key_case($decoded, CASE_LOWER);
        }

        $result = [];
        foreach (preg_split('/\r\n|\r|\n/', $configuration) as $line) {
            $line = trim((string) $line);
            if ($line === '' || !str_contains($line, '=')) {
                continue;
            }

            [$key, $value] = array_map('trim', explode('=', $line, 2));
            if ($key !== '') {
                $result[Str::lower($key)] = $value;
            }
        }

        return $result;
    }

    protected function normalizeRecipients(string $recipient): string
    {
        return collect(explode(',', $recipient))
            ->map(fn ($value) => $this->normalizePhoneNumber($value))
            ->filter()
            ->implode(',');
    }

    protected function normalizePhoneNumber(string $value): ?string
    {
        $digits = preg_replace('/\D+/', '', trim($value)) ?? '';

        if ($digits === '') {
            return null;
        }

        if (Str::startsWith($digits, '234') && strlen($digits) >= 13) {
            return $digits;
        }

        if (Str::startsWith($digits, '0') && strlen($digits) === 11) {
            return '234' . substr($digits, 1);
        }

        if (strlen($digits) === 10) {
            return '234' . $digits;
        }

        return $digits;
    }
}