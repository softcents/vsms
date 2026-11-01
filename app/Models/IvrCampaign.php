<?php

declare(strict_types=1);

namespace App\Models;

use App\Contracts\Transactionable;
use App\Models\Scopes\OwnedByAuthUser;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

#[ScopedBy(OwnedByAuthUser::class)]
#[Guarded(['id'])]
final class IvrCampaign extends Model implements Transactionable
{
    use HasFactory;

    protected $table = 'ivr_campaigns';

    protected $casts = [
        'key_actions' => 'array',
        'scheduled_at' => 'datetime',
        'total_calls' => 'integer',
        'completed_calls' => 'integer',
        'timeout_seconds' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function caller(): BelongsTo
    {
        return $this->belongsTo(Caller::class);
    }

    public function audio(): BelongsTo
    {
        return $this->belongsTo(Audio::class);
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    public function calls(): HasMany
    {
        return $this->hasMany(Call::class);
    }

    public function transactions(): MorphMany
    {
        return $this->morphMany(Transaction::class, 'transactionable');
    }

    public function getActionLabelForDigit(?string $digit): ?string
    {
        if ($digit === null || empty($this->key_actions)) {
            return null;
        }

        foreach ($this->key_actions as $action) {
            if ((string) ($action['key'] ?? '') === (string) $digit) {
                return $action['label'] ?? "Key {$digit}";
            }
        }

        return "Key {$digit}";
    }
}
