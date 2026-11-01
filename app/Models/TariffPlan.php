<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

final class TariffPlan extends Model
{
    use HasFactory;

    protected $table = 'tariff_plans';

    protected $fillable = [
        'user_id',
        'name',
        'description',
        'pulse_duration',
        'purchase_rate',
        'selling_rate',
        'is_default',
        'enabled',
    ];

    public function creator(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    protected $casts = [
        'pulse_duration' => 'integer',
        'purchase_rate' => 'float',
        'selling_rate' => 'float',
        'is_default' => 'boolean',
        'enabled' => 'boolean',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    protected function profitMargin(): Attribute
    {
        return Attribute::make(
            get: fn () => round($this->selling_rate - $this->purchase_rate, 4),
        );
    }

    protected function profitPercentage(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->purchase_rate > 0
                ? round((($this->selling_rate - $this->purchase_rate) / $this->purchase_rate) * 100, 1)
                : 0.0,
        );
    }

    protected function perMinuteSellingRate(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->pulse_duration > 0
                ? round((60 / $this->pulse_duration) * $this->selling_rate, 2)
                : 0.0,
        );
    }

    protected function perMinutePurchaseRate(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->pulse_duration > 0
                ? round((60 / $this->pulse_duration) * $this->purchase_rate, 2)
                : 0.0,
        );
    }

    #[Scope]
    protected function enabled(Builder $query): Builder
    {
        return $query->where('enabled', true);
    }

    #[Scope]
    protected function default(Builder $query): Builder
    {
        return $query->where('is_default', true);
    }
}
