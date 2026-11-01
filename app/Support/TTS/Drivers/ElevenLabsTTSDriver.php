<?php

declare(strict_types=1);

namespace App\Support\TTS\Drivers;

use App\Support\TTS\Contracts\TTSDriver;
use Illuminate\Support\Facades\Http;
use RuntimeException;

final class ElevenLabsTTSDriver implements TTSDriver
{
    public function __construct(
        private string $apiKey,
        private string $modelId = 'eleven_multilingual_v2'
    ) {}

    public function speak(string $text, string $language, string $gender, string $artist, string $format = 'mp3'): string
    {
        if (empty($this->apiKey)) {
            throw new RuntimeException('ElevenLabs API Key is not configured. Please set your API key in TTS Settings.');
        }

        // $artist is expected to be an ElevenLabs voice_id (e.g. 21m00Tcm4TlvDq8ikWAM)
        // If not provided or fallback, default to standard voice '21m00Tcm4TlvDq8ikWAM' (Rachel)
        $voiceId = ! empty($artist) ? $artist : '21m00Tcm4TlvDq8ikWAM';

        $url = "https://api.elevenlabs.io/v1/text-to-speech/{$voiceId}?output_format=mp3_44100_128";

        $payload = [
            'text' => $text,
            'model_id' => $this->modelId ?: 'eleven_multilingual_v2',
            'voice_settings' => [
                'stability' => 0.5,
                'similarity_boost' => 0.75,
                'style' => 0.0,
                'use_speaker_boost' => true,
            ],
        ];

        $response = Http::withHeaders([
            'xi-api-key' => $this->apiKey,
            'Content-Type' => 'application/json',
            'Accept' => 'audio/mpeg',
            'User-Agent' => 'WhiteInfo-Voice/1.0',
        ])
            ->timeout(45)
            ->post($url, $payload);

        if ($response->failed()) {
            $errorMsg = $response->json('detail.message') ?? ($response->json('message') ?? $response->body());
            throw new RuntimeException("ElevenLabs TTS failed ({$response->status()}): {$errorMsg}");
        }

        $body = $response->body();
        if (empty($body)) {
            throw new RuntimeException('ElevenLabs TTS returned empty audio data.');
        }

        return $body;
    }
}
