<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Models\Call;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

final class SendIvrWebhookJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public int $tries = 3;

    public function __construct(public int $callId)
    {
    }

    public function handle(): void
    {
        $call = Call::withoutGlobalScopes()
            ->with(['ivrCampaign', 'user'])
            ->find($this->callId);

        if (! $call || ! $call->ivrCampaign || empty($call->ivrCampaign->webhook_url)) {
            return;
        }

        $campaign = $call->ivrCampaign;
        $url = $campaign->webhook_url;

        $payload = [
            'event' => 'ivr.response',
            'call_id' => $call->id,
            'ivr_campaign_id' => $campaign->id,
            'campaign_title' => $campaign->title,
            'phone_number' => (string) $call->phone_number,
            'dtmf_digit' => (string) $call->dtmf_digit,
            'dtmf_label' => (string) $call->dtmf_label,
            'duration' => (int) $call->duration,
            'status' => $call->status?->value ?? (string) $call->status,
            'timestamp' => now()->toIso8601String(),
        ];

        $jsonPayload = json_encode($payload);
        $headers = [
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
            'User-Agent' => 'WhiteInfo-IVR-Webhook/1.0',
        ];

        if (! empty($campaign->webhook_secret)) {
            $headers['X-Webhook-Signature'] = hash_hmac('sha256', $jsonPayload, $campaign->webhook_secret);
        }

        try {
            $response = Http::timeout(10)
                ->withHeaders($headers)
                ->withBody($jsonPayload, 'application/json')
                ->post($url);

            $call->updateQuietly([
                'webhook_sent_at' => now(),
                'webhook_response_code' => $response->status(),
            ]);

            Log::info("IVR Webhook delivered for Call #{$call->id} to {$url}", [
                'status_code' => $response->status(),
            ]);
        } catch (Exception $e) {
            Log::warning("Failed to deliver IVR Webhook for Call #{$call->id} to {$url}: {$e->getMessage()}");
            $call->updateQuietly([
                'webhook_sent_at' => now(),
                'webhook_response_code' => 500,
            ]);
        }
    }
}
