<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Guarded(['id'])]
final class UserTtsSetting extends Model
{
    use HasFactory;

    protected $table = 'user_tts_settings';

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function hasAzure(): bool
    {
        return ! empty($this->azure_key);
    }

    public function hasGoogle(): bool
    {
        return ! empty($this->google_api_key);
    }

    public function hasElevenlabs(): bool
    {
        return ! empty($this->elevenlabs_api_key);
    }

    public function getAzureKey(): ?string
    {
        return $this->azure_key ?: config('services.azure.tts.key');
    }

    public function getAzureRegion(): string
    {
        return $this->azure_region ?: config('services.azure.tts.region', 'southeastasia');
    }

    public function getGoogleKey(): ?string
    {
        return $this->google_api_key ?: config('services.google.tts.key');
    }

    public function getElevenlabsKey(): ?string
    {
        return $this->elevenlabs_api_key ?: config('services.elevenlabs.tts.key');
    }

    public function getElevenlabsModel(): string
    {
        return $this->elevenlabs_model_id ?: config('services.elevenlabs.tts.model', 'eleven_multilingual_v2');
    }
}
