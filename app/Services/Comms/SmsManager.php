<?php

namespace App\Services\Comms;

use App\Models\AuditLog;
use App\Services\Settings\SiteSettingsService;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SmsManager implements SmsProviderInterface
{
    public function __construct(private readonly SiteSettingsService $settings)
    {
    }

    public function send(string $to, string $message): array
    {
        $cfg = $this->settings->all();
        $provider = $cfg['sms_provider'] ?? 'log';
        $sender = $cfg['sms_sender_id'] ?? 'LIVINGWORD';
        $apiKey = $cfg['sms_api_key'] ?? '';
        $apiSecret = $cfg['sms_api_secret'] ?? '';
        $endpoint = $cfg['sms_endpoint_url'] ?? '';

        if (($cfg['sms_enabled'] ?? '0') !== '1' || $provider === 'log') {
            Log::info("[SMS:{$provider}] To: {$to} | Sender: {$sender} | Message: {$message}");
            AuditLog::record('comms.sms_sent', null, ['provider' => 'log', 'to' => $to]);
            return ['ok' => true, 'provider' => 'log', 'detail' => 'Logged locally (SMS sending disabled or set to Log).'];
        }

        $response = match ($provider) {
            'arkesel' => Http::withHeaders(['api-key' => $apiKey])
                ->post($endpoint ?: 'https://sms.arkesel.com/api/v2/sms/send', [
                    'sender' => $sender,
                    'message' => $message,
                    'recipients' => [$to],
                ]),
            'hubtel' => Http::withBasicAuth($apiKey, $apiSecret)
                ->post($endpoint ?: 'https://smsc.hubtel.com/v1/messages/send', [
                    'From' => $sender,
                    'To' => $to,
                    'Content' => $message,
                ]),
            'mnotify' => Http::post(($endpoint ?: 'https://api.mnotify.com/api/sms/quick') . '?key=' . urlencode($apiKey), [
                'recipient' => [$to],
                'sender' => $sender,
                'message' => $message,
            ]),
            'twilio' => Http::withBasicAuth($apiKey, $apiSecret)
                ->asForm()
                ->post($endpoint ?: "https://api.twilio.com/2010-04-01/Accounts/{$apiKey}/Messages.json", [
                    'From' => $sender,
                    'To' => $to,
                    'Body' => $message,
                ]),
            default => Http::withToken($apiKey)->post($endpoint, [
                'sender' => $sender,
                'to' => $to,
                'message' => $message,
            ]),
        };

        AuditLog::record('comms.sms_sent', null, [
            'provider' => $provider,
            'to' => $to,
            'status' => $response->status(),
        ]);

        return [
            'ok' => $response->successful(),
            'provider' => $provider,
            'status' => $response->status(),
            'detail' => $response->successful() ? 'SMS dispatched successfully.' : $response->body(),
        ];
    }
}
