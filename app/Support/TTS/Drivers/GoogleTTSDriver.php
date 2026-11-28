<?php

declare(strict_types=1);

namespace App\Support\TTS\Drivers;

use App\Support\TTS\Contracts\TTSDriver;
use Illuminate\Support\Facades\Http;
use RuntimeException;

final class GoogleTTSDriver implements TTSDriver
{
    public function __construct(
        private string $apiKey
    ) {}

    public function speak(string $text, string $language, string $gender, string $artist, string $format = 'mp3'): string
    {
        if (empty($this->apiKey)) {
            throw new RuntimeException('Google Cloud TTS API Key is not configured. Please set your API key in TTS Settings.');
        }

        $url = "https://texttospeech.googleapis.com/v1/text:synthesize?key={$this->apiKey}";

        $ssmlGender = match (mb_strtolower($gender)) {
            'female' => 'FEMALE',
            'male' => 'MALE',
            default => 'NEUTRAL',
        };

        $payload = [
            'input' => [
                'text' => $text,
            ],
            'voice' => [
                'languageCode' => $language,
                'name' => $artist,
                'ssmlGender' => $ssmlGender,
            ],
            'audioConfig' => [
                'audioEncoding' => 'MP3',
            ],
        ];

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
            'User-Agent' => 'Softcents-Voice/1.0',
        ])
            ->timeout(30)
            ->post($url, $payload);

        if ($response->failed()) {
            $errorMsg = $response->json('error.message') ?? $response->body();
            throw new RuntimeException("Google Cloud TTS failed ({$response->status()}): {$errorMsg}");
        }

        $audioContent = $response->json('audioContent');
        if (empty($audioContent)) {
            throw new RuntimeException('Google Cloud TTS returned empty audio content.');
        }

        $decoded = base64_decode($audioContent, true);
        if ($decoded === false) {
            throw new RuntimeException('Failed to base64 decode Google Cloud TTS audio.');
        }

        return $decoded;
    }
}
