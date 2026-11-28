<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\UserType;
use App\Mail\NoticeBroadcastMail;
use Filament\Notifications\Notification as FilamentNotification;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;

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

                if ($user->parent_id) {
                    $q->orWhere('creator_id', $user->parent_id);
                }
            });
        }

        // Customer (type = user)
        return $query->where(function (Builder $q) use ($user) {
            $q->whereIn('target_audience', ['all', 'voice_users']);

            if ($user->parent_id) {
                $q->orWhere('creator_id', $user->parent_id);

                if ($user->parent?->parent_id) {
                    $q->orWhere('creator_id', $user->parent->parent_id);
                }
            } else {
                $q->orWhereIn('target_audience', ['direct_customers']);
            }
        });
    }

    /**
     * Get all target user recipients for this notice.
     *
     * @return Collection<int, User>
     */
    public function getRecipients(): Collection
    {
        $creator = $this->creator;

        // 1. Admin Broadcast
        if (! $creator || $creator->isAdmin()) {
            return match ($this->target_audience) {
                'resellers' => User::whereIn('type', [UserType::Sp, UserType::Ssp])->get(),
                'voice_users' => User::where('type', UserType::User)->get(),
                'direct_customers' => User::where('type', UserType::User)->whereNull('parent_id')->get(),
                default => User::where('id', '!=', $this->creator_id)->get(),
            };
        }

        // 2. Reseller (SP) Broadcast
        if ($creator->isDirectSp()) {
            if ($this->target_audience === 'my_ssp') {
                return User::where('parent_id', $creator->id)
                    ->where('type', UserType::Ssp)
                    ->get();
            }

            $subResellerIds = User::where('parent_id', $creator->id)
                ->where('type', UserType::Ssp)
                ->pluck('id')
                ->toArray();

            $parentIds = array_merge([$creator->id], $subResellerIds);

            return User::whereIn('parent_id', $parentIds)->get();
        }

        // 3. Sub-Reseller (SSP) Broadcast
        return User::where('parent_id', $creator->id)->get();
    }

    /**
     * Broadcast in-app notification and email to all target users.
     */
    public function broadcastNotifications(bool $sendEmail = true, bool $sendInApp = true): int
    {
        if (! $this->is_active) {
            return 0;
        }

        $recipients = $this->getRecipients();
        $count = 0;

        foreach ($recipients as $recipient) {
            $count++;

            // In-app Database Notification (Bell Icon in Panel)
            if ($sendInApp) {
                try {
                    FilamentNotification::make()
                        ->title($this->title)
                        ->body(Str::limit(strip_tags((string) $this->content), 200))
                        ->icon(match ($this->type) {
                            'danger' => 'heroicon-o-exclamation-triangle',
                            'warning' => 'heroicon-o-exclamation-circle',
                            'success' => 'heroicon-o-check-circle',
                            default => 'heroicon-o-information-circle',
                        })
                        ->iconColor(match ($this->type) {
                            'danger' => 'danger',
                            'warning' => 'warning',
                            'success' => 'success',
                            default => 'info',
                        })
                        ->sendToDatabase($recipient);
                } catch (Throwable $e) {
                    Log::warning("In-app notice notification failed for user {$recipient->id}: {$e->getMessage()}");
                }
            }

            // Email Notification
            if ($sendEmail && ! empty($recipient->email)) {
                try {
                    Mail::to($recipient->email)
                        ->queue(new NoticeBroadcastMail($this, $recipient));
                } catch (Throwable $e) {
                    Log::warning("Email notice notification failed for user {$recipient->id}: {$e->getMessage()}");
                }
            }
        }

        return $count;
    }
}
