<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class Notice extends Model
{
    use HasFactory;

    protected $fillable = [
        'creator_id',
        'target_audience',
        'title',
        'content',
        'type',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeForUser(Builder $query, User $user): Builder
    {
        if ($user->isAdmin()) {
            return $query;
        }

        if ($user->isSp()) {
            return $query->where(function (Builder $q) use ($user) {
                $q->whereIn('target_audience', ['all', 'resellers'])
                    ->orWhere('creator_id', $user->id);
            });
        }

        // Customer
        return $query->where(function (Builder $q) use ($user) {
            if ($user->parent_id) {
                // Customer under Reseller: sees notices from Reseller or global notices
                $q->where('creator_id', $user->parent_id)
                    ->orWhere(function (Builder $sub) {
                        $sub->whereIn('target_audience', ['all', 'my_customers', 'direct_customers']);
                    });
            } else {
                // Direct customer
                $q->whereIn('target_audience', ['all', 'direct_customers']);
            }
        });
    }
}
