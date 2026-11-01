<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\UserAudioType;
use App\Enums\UserStatus;
use App\Enums\UserType;
use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasAvatar;
use Filament\Models\Contracts\HasName;
use Filament\Panel;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

#[Guarded(['id'])]
final class User extends Authenticatable implements FilamentUser, HasAvatar, HasName
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    protected $casts = [
        'type' => UserType::class,
        'audio_type' => UserAudioType::class,
        'status' => UserStatus::class,
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'balance' => 'float',
        'pulse_rate' => 'float',
        'pulse_duration' => 'integer',
        'rate' => 'float',
        'affiliate_balance' => 'float',
        'affiliate_commission_rate' => 'float',
        'is_affiliate_active' => 'boolean',
        'is_piprapay_active' => 'boolean',
        'is_sms_gateway_active' => 'boolean',
        'sms_require_signup_otp' => 'boolean',
        'sms_gateway_settings' => 'array',
        'is_smtp_active' => 'boolean',
        'smtp_settings' => 'array',
        'low_balance_threshold' => 'float',
        'custom_domain_verified_at' => 'datetime',
        'is_ip_whitelist_enabled' => 'boolean',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function audio(): HasMany
    {
        return $this->hasMany(Audio::class);
    }

    public function groups(): HasMany
    {
        return $this->hasMany(Group::class);
    }

    public function templates(): HasMany
    {
        return $this->hasMany(Template::class);
    }

    public function callers(): BelongsToMany
    {
        return $this->belongsToMany(Caller::class, 'caller_user');
    }

    public function deposits(): HasMany
    {
        return $this->hasMany(Deposit::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function campaigns(): HasMany
    {
        return $this->hasMany(Campaign::class);
    }

    public function ivrCampaigns(): HasMany
    {
        return $this->hasMany(IvrCampaign::class);
    }

    public function ttsSetting(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(UserTtsSetting::class);
    }

    public function calls(): HasMany
    {
        return $this->hasMany(Call::class);
    }

    public function gateways(): HasMany
    {
        return $this->hasMany(Gateway::class);
    }

    public function canAccessPanel(Panel $panel): bool
    {
        // Managed by AdminMiddleware and UserMiddleware
        return true;
    }

    public function getFilamentAvatarUrl(): ?string
    {
        return $this->avatar_url ?: $this->user_photo_url;
    }

    public function getFilamentName(): string
    {
        $username = $this->username ?: \Illuminate\Support\Str::slug((string) $this->name);
        return "{$this->name} (@{$username} • #{$this->id})";
    }

    public function isAdmin(): bool
    {
        return $this->type === UserType::Admin;
    }

    public function isSp(): bool
    {
        return in_array($this->type, [UserType::Sp, UserType::Ssp], true);
    }

    public function isDirectSp(): bool
    {
        return $this->type === UserType::Sp;
    }

    public function isSsp(): bool
    {
        return $this->type === UserType::Ssp;
    }

    public function isUser(): bool
    {
        return $this->type === UserType::User;
    }

    public function canImpersonate(): bool
    {
        return $this->isAdmin() || $this->isSp();
    }

    public function canBeImpersonated(): bool
    {
        return ! $this->isAdmin();
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function tariffPlan(): BelongsTo
    {
        return $this->belongsTo(TariffPlan::class, 'tariff_plan_id');
    }

    public function getEffectivePulseDurationAttribute(): int
    {
        return (int) ($this->tariffPlan?->pulse_duration ?? $this->pulse_duration ?? 10);
    }

    public function getEffectivePulseRateAttribute(): float
    {
        return (float) ($this->tariffPlan?->selling_rate ?? $this->pulse_rate ?? 0.25);
    }

    public function customers(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    public function spDeposits(): HasMany
    {
        return $this->hasMany(Deposit::class, 'sp_id');
    }

    public function hasActivePiprapay(): bool
    {
        return $this->is_piprapay_active && ! empty($this->piprapay_api_key);
    }

    public function getPiprapayConfig(): array
    {
        return [
            'base_url' => $this->piprapay_base_url ?: config('payment.drivers.piprapay.base_url', 'https://epay.softcents.com/api'),
            'api_key' => $this->piprapay_api_key,
        ];
    }

    public function isLowBalance(): bool
    {
        $threshold = (float) ($this->low_balance_threshold ?? 50.0);
        return (float) $this->balance < $threshold;
    }

    public function effectiveBrandName(): string
    {
        return $this->parent?->brand_name 
            ?? $this->parent?->company_name 
            ?? $this->brand_name 
            ?? $this->company_name 
            ?? config('app.name', 'VSMS');
    }

    public function effectiveSupportPhone(): ?string
    {
        return $this->parent?->support_phone ?? $this->parent?->phone ?? $this->support_phone ?? $this->phone;
    }

    public function effectiveSupportEmail(): ?string
    {
        return $this->parent?->support_email ?? $this->parent?->email ?? $this->support_email ?? $this->email;
    }

    public function effectiveAnnouncement(): ?string
    {
        return $this->parent?->brand_announcement;
    }

    public function hasCustomDomain(): bool
    {
        return ! empty($this->custom_domain);
    }

    public function getCustomDomainUrlAttribute(): ?string
    {
        if (empty($this->custom_domain)) {
            return null;
        }

        return 'https://' . strtolower(trim($this->custom_domain));
    }

    public function supportTickets(): HasMany
    {
        return $this->hasMany(SupportTicket::class, 'user_id');
    }

    public function assignedTickets(): HasMany
    {
        return $this->hasMany(SupportTicket::class, 'assigned_to_id');
    }

    public function notices(): HasMany
    {
        return $this->hasMany(Notice::class, 'creator_id');
    }

    public function referrer(): BelongsTo
    {
        return $this->belongsTo(self::class, 'referred_by');
    }

    public function referrals(): HasMany
    {
        return $this->hasMany(self::class, 'referred_by');
    }

    public function affiliateCommissions(): HasMany
    {
        return $this->hasMany(AffiliateCommission::class, 'affiliate_id');
    }

    public function affiliatePayouts(): HasMany
    {
        return $this->hasMany(AffiliatePayout::class, 'user_id');
    }

    public function getReferralLinkAttribute(): string
    {
        return url('/register?ref=' . ($this->referral_code ?: $this->getOrCreateReferralCode()));
    }

    public function getOrCreateReferralCode(): string
    {
        if (empty($this->referral_code)) {
            $this->referral_code = self::generateUniqueReferralCode();
            $this->saveQuietly();
        }

        return $this->referral_code;
    }

    public static function generateUniqueReferralCode(): string
    {
        do {
            $code = 'REF' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
        } while (self::where('referral_code', $code)->exists());

        return $code;
    }

    public static function generateUniqueUsername(?string $name = null, ?string $email = null, ?int $ignoreId = null): string
    {
        $base = \Illuminate\Support\Str::slug((string) $name, '-');
        if ($base === '' && ! empty($email)) {
            $base = \Illuminate\Support\Str::slug(explode('@', $email)[0] ?? '', '-');
        }
        if ($base === '' || in_array($base, ['login', 'register', 'admin', 'sp', 'user', 'dashboard', 'api', 'payments', 'webhooks', 'terms', 'auth', 'livewire', 'storage', 'build'], true)) {
            $base = ($base !== '' ? $base : 'user') . '-' . ($ignoreId ?: rand(100, 999));
        }

        $candidate = $base;
        $counter = 1;
        while (
            self::withTrashed()
                ->where('username', $candidate)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $candidate = $base . '-' . ($ignoreId ? ($counter === 1 ? $ignoreId : "{$ignoreId}-{$counter}") : rand(100, 9999));
            $counter++;
        }

        return $candidate;
    }

    protected static function booted(): void
    {
        static::creating(function (User $user) {
            if (empty($user->referral_code)) {
                $user->referral_code = self::generateUniqueReferralCode();
            }
            if (empty($user->username)) {
                $user->username = self::generateUniqueUsername($user->name, $user->email);
            } else {
                $user->username = \Illuminate\Support\Str::slug((string) $user->username, '-');
            }
        });

        static::saving(function (User $user) {
            if (empty($user->username)) {
                $user->username = self::generateUniqueUsername($user->name, $user->email, $user->id);
            } else {
                $user->username = \Illuminate\Support\Str::slug((string) $user->username, '-');
            }
        });

        static::saved(function (User $user) {
            if ($user->wasChanged(['name', 'email', 'phone', 'company_name', 'username', 'front_nid', 'back_nid', 'user_photo', 'trade_license', 'nid_number'])) {
                $user->syncToSmsPlatform();
            }
        });
    }

    public function syncToSmsPlatform(): bool
    {
        try {
            $docFields = [
                'front_nid' => $this->front_nid,
                'back_nid' => $this->back_nid,
                'user_photo' => $this->user_photo,
                'trade_license' => $this->trade_license,
            ];

            $filesData = [];
            foreach ($docFields as $fld => $fpath) {
                if (! $fpath) {
                    continue;
                }
                $content = null;
                if (\Illuminate\Support\Facades\Storage::disk('public')->exists($fpath)) {
                    $content = \Illuminate\Support\Facades\Storage::disk('public')->get($fpath);
                } elseif (\Illuminate\Support\Facades\Storage::disk('local')->exists($fpath)) {
                    $content = \Illuminate\Support\Facades\Storage::disk('local')->get($fpath);
                    \Illuminate\Support\Facades\Storage::disk('public')->put($fpath, $content);
                }
                if ($content !== null) {
                    $filesData[$fld] = [
                        'filename' => $fpath,
                        'base64' => base64_encode($content),
                    ];
                }
            }

            $response = \Illuminate\Support\Facades\Http::timeout(10)->withHeaders([
                'X-Sync-Secret' => config('services.sync.secret', 'WI_SYNC_SECURE_TOKEN_2026'),
                'Accept' => 'application/json',
            ])->post('https://sms.whiteinfobd.com/api/sync/user', [
                'name' => $this->name,
                'email' => $this->email,
                'username' => $this->username,
                'phone' => $this->phone,
                'password' => $this->password,
                'company_name' => $this->company_name,
                'nid_number' => $this->nid_number ?? null,
                'email_verified_at' => $this->email_verified_at,
                'front_nid' => $this->front_nid,
                'back_nid' => $this->back_nid,
                'user_photo' => $this->user_photo,
                'trade_license' => $this->trade_license,
                'files_data' => $filesData,
            ]);

            return $response->successful();
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('SMS sync error: ' . $e->getMessage());
            return false;
        }
    }

    public function hasEnoughBalance(float $amount): bool
    {
        return $this->balance >= $amount;
    }

    public function getUserPhotoUrlAttribute(): ?string
    {
        $photo = $this->user_photo ?: $this->avatar_url;
        if (empty($photo)) {
            return null;
        }

        if (\Illuminate\Support\Facades\Storage::disk('public')->exists($photo)) {
            return \Illuminate\Support\Facades\Storage::disk('public')->url($photo);
        }

        if (\Illuminate\Support\Facades\Storage::disk('local')->exists($photo)) {
            try {
                \Illuminate\Support\Facades\Storage::disk('public')->put(
                    $photo,
                    \Illuminate\Support\Facades\Storage::disk('local')->get($photo)
                );
                return \Illuminate\Support\Facades\Storage::disk('public')->url($photo);
            } catch (\Throwable) {}
        }

        return url('storage/' . ltrim($photo, '/'));
    }

    public function getTradeLicenseUrlAttribute(): ?string
    {
        if (empty($this->trade_license)) {
            return null;
        }

        if (\Illuminate\Support\Facades\Storage::disk('public')->exists($this->trade_license)) {
            return \Illuminate\Support\Facades\Storage::disk('public')->url($this->trade_license);
        }

        if (\Illuminate\Support\Facades\Storage::disk('local')->exists($this->trade_license)) {
            try {
                \Illuminate\Support\Facades\Storage::disk('public')->put(
                    $this->trade_license,
                    \Illuminate\Support\Facades\Storage::disk('local')->get($this->trade_license)
                );
                return \Illuminate\Support\Facades\Storage::disk('public')->url($this->trade_license);
            } catch (\Throwable) {}
        }

        return url('storage/' . ltrim($this->trade_license, '/'));
    }

    public function getFrontNidUrlAttribute(): ?string
    {
        if (empty($this->front_nid)) {
            return null;
        }

        if (\Illuminate\Support\Facades\Storage::disk('public')->exists($this->front_nid)) {
            return \Illuminate\Support\Facades\Storage::disk('public')->url($this->front_nid);
        }

        if (\Illuminate\Support\Facades\Storage::disk('local')->exists($this->front_nid)) {
            try {
                \Illuminate\Support\Facades\Storage::disk('public')->put(
                    $this->front_nid,
                    \Illuminate\Support\Facades\Storage::disk('local')->get($this->front_nid)
                );
                return \Illuminate\Support\Facades\Storage::disk('public')->url($this->front_nid);
            } catch (\Throwable) {}
        }

        return url('storage/' . ltrim($this->front_nid, '/'));
    }

    public function getBackNidUrlAttribute(): ?string
    {
        if (empty($this->back_nid)) {
            return null;
        }

        if (\Illuminate\Support\Facades\Storage::disk('public')->exists($this->back_nid)) {
            return \Illuminate\Support\Facades\Storage::disk('public')->url($this->back_nid);
        }

        if (\Illuminate\Support\Facades\Storage::disk('local')->exists($this->back_nid)) {
            try {
                \Illuminate\Support\Facades\Storage::disk('public')->put(
                    $this->back_nid,
                    \Illuminate\Support\Facades\Storage::disk('local')->get($this->back_nid)
                );
                return \Illuminate\Support\Facades\Storage::disk('public')->url($this->back_nid);
            } catch (\Throwable) {}
        }

        return url('storage/' . ltrim($this->back_nid, '/'));
    }

    #[Scope]
    protected function admin(Builder $query): Builder
    {
        return $query->where('type', UserType::Admin);
    }

    #[Scope]
    protected function sp(Builder $query): Builder
    {
        return $query->whereIn('type', [UserType::Sp, UserType::Ssp]);
    }

    #[Scope]
    protected function ssp(Builder $query): Builder
    {
        return $query->where('type', UserType::Ssp);
    }

    #[Scope]
    protected function user(Builder $query): Builder
    {
        return $query->where('type', UserType::User);
    }

    /**
     * Check if the provided client IP is allowed by this user's API IP whitelist.
     */
    public function isIpWhitelisted(?string $ip): bool
    {
        // If IP whitelist is not enabled and no IPs are configured, allow all
        if (! $this->is_ip_whitelist_enabled && empty($this->api_ip_whitelist)) {
            return true;
        }

        // If IP whitelist is enabled but empty, reject all external calls
        if (empty($this->api_ip_whitelist)) {
            return ! $this->is_ip_whitelist_enabled;
        }

        if (empty($ip)) {
            return false;
        }

        // Split by commas, newlines, spaces
        $allowedIps = preg_split('/[\s,]+/', trim($this->api_ip_whitelist), -1, PREG_SPLIT_NO_EMPTY);

        foreach ($allowedIps as $allowed) {
            $allowed = trim($allowed);
            if ($allowed === '*' || $allowed === $ip) {
                return true;
            }

            // Support CIDR notation (e.g. 192.168.1.0/24)
            if (str_contains($allowed, '/')) {
                [$subnet, $mask] = explode('/', $allowed, 2);
                if (filter_var($subnet, FILTER_VALIDATE_IP) && is_numeric($mask)) {
                    $subnetLong = ip2long($subnet);
                    $ipLong = ip2long($ip);
                    $maskBits = ~((1 << (32 - (int)$mask)) - 1);
                    if ($subnetLong !== false && $ipLong !== false && (($ipLong & $maskBits) === ($subnetLong & $maskBits))) {
                        return true;
                    }
                }
            }
        }

        return false;
    }
}
