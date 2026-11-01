<?php

declare(strict_types=1);

namespace App\Support\TTS;

use App\Models\User;
use App\Support\TTS\Contracts\TTSDriver;
use App\Support\TTS\Drivers\AzureTTSDriver;
use App\Support\TTS\Drivers\ElevenLabsTTSDriver;
use App\Support\TTS\Drivers\FrolaxTTSDriver;
use App\Support\TTS\Drivers\GoogleTTSDriver;
use Illuminate\Support\Manager;

final class TTSManager extends Manager
{
    public function getDefaultDriver(): string
    {
        return $this->config->get('tts.default', 'azure');
    }

    public function createAzureDriver(?string $key = null, ?string $region = null): TTSDriver
    {
        return new AzureTTSDriver(
            $key ?: (string) $this->config->get('services.azure.tts.key', ''),
            $region ?: (string) $this->config->get('services.azure.tts.region', 'southeastasia')
        );
    }

    public function createGoogleDriver(?string $key = null): TTSDriver
    {
        return new GoogleTTSDriver(
            $key ?: (string) $this->config->get('services.google.tts.key', '')
        );
    }

    public function createElevenlabsDriver(?string $key = null, ?string $model = null): TTSDriver
    {
        return new ElevenLabsTTSDriver(
            $key ?: (string) $this->config->get('services.elevenlabs.tts.key', ''),
            $model ?: (string) $this->config->get('services.elevenlabs.tts.model', 'eleven_multilingual_v2')
        );
    }

    public function createFrolaxDriver(): TTSDriver
    {
        return new FrolaxTTSDriver();
    }

    /**
     * Resolve a TTS driver for a specific user, using the user's custom credentials if configured.
     */
    public function forUser(?User $user, string $engine): TTSDriver
    {
        $ttsSetting = $user?->ttsSetting;

        return match (strtolower($engine)) {
            'azure' => $this->createAzureDriver(
                $ttsSetting?->azure_key,
                $ttsSetting?->azure_region
            ),
            'google' => $this->createGoogleDriver(
                $ttsSetting?->google_api_key
            ),
            'elevenlabs' => $this->createElevenlabsDriver(
                $ttsSetting?->elevenlabs_api_key,
                $ttsSetting?->elevenlabs_model_id
            ),
            'frolax' => $this->createFrolaxDriver(),
            default => $this->driver($engine),
        };
    }
}
