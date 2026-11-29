<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\UserAudioType;
use App\Enums\UserStatus;
use App\Enums\UserType;
use App\Services\SignupBonusService;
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
use Throwable;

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
        'landing_page_settings' => 'array',
        'signup_bonus_amount' => 'float',
        'signup_bonus_granted_at' => 'datetime',
        'signup_bonus_expires_at' => 'datetime',
        'signup_bonus_expired_at' => 'datetime',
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

    protected $attributes = [
        'type' => 'user',
        'status' => 'approved',
        'audio_type' => 'both',
        'auto_approve_audio' => true,
        'auto_approve_campaigns' => true,
        'pulse_duration' => 30,
        'pulse_rate' => 0.10,
    ];

    public static function generateUniqueReferralCode(): string
    {
        do {
            $code = 'REF'.mb_strtoupper(mb_substr(bin2hex(random_bytes(3)), 0, 6));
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
            $base = ($base !== '' ? $base : 'user').'-'.($ignoreId ?: rand(100, 999));
        }

        $candidate = $base;
        $counter = 1;
        while (
            self::whereNull('deleted_at')
                ->where('username', $candidate)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $candidate = $base.'-'.($ignoreId ? ($counter === 1 ? $ignoreId : "{$ignoreId}-{$counter}") : rand(100, 9999));
            $counter++;
        }

        return $candidate;
    }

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

    public function getLandingPageSettings(): array
    {
        $custom = is_array($this->landing_page_settings) ? $this->landing_page_settings : [];

        $brandName = (string) ($this->brand_name ?: $this->company_name ?: $this->name);
        $phone = (string) ($this->support_phone ?: $this->phone ?: $this->parent?->support_phone ?: $this->parent?->phone ?: '');
        $email = (string) ($this->support_email ?: $this->email ?: $this->parent?->support_email ?: $this->parent?->email ?: '');
        $pulseRate = number_format((float) $this->effective_pulse_rate, 2);
        $pulseDuration = (int) $this->effective_pulse_duration;

        return array_merge([
            'brand_name' => $brandName,
            'phone' => $phone,
            'email' => $email,
            'active_hours' => '10AM - 6PM',
            'slider_title' => $brandName.' - ভয়েস এসএমএস সেবা',
            'slider_keywords' => 'Voice OTP, Audio Broadcast, Bulk Voice Call, IVR Campaign',
            'slider_description' => $this->brand_announcement ?: ($brandName.' এর মাধ্যমে আপনার ব্যবসার ভয়েস কল ও এসএমএস ক্যাম্পেইন পরিচালনা করুন নির্ভরযোগ্যভাবে।'),
            'banner_btn1_text' => 'Get Started',
            'banner_btn1_link' => '#pricing',

            // Starter Package
            'plan_starter_title' => 'Starter Package',
            'plan_starter_price' => '500.00',
            'plan_starter_duration' => 'yearly',
            'plan_starter_non_masking' => $pulseRate,
            'plan_starter_pulse' => $pulseDuration.' Sec',

            // Basic Package
            'plan_basic_title' => 'Basic Package',
            'plan_basic_price' => '1,250.00',
            'plan_basic_duration' => 'yearly',
            'plan_basic_non_masking' => $pulseRate,
            'plan_basic_pulse' => $pulseDuration.' Sec',

            // Standard Package
            'plan_standard_title' => 'Standard Package',
            'plan_standard_price' => '2,500.00',
            'plan_standard_duration' => 'yearly',
            'plan_standard_non_masking' => $pulseRate,
            'plan_standard_pulse' => $pulseDuration.' Sec',

            // Business Package
            'plan_business_title' => 'Business Package',
            'plan_business_price' => '5,000.00',
            'plan_business_duration' => 'yearly',
            'plan_business_non_masking' => $pulseRate,
            'plan_business_pulse' => $pulseDuration.' Sec',

            'facebook_url' => '',
            'twitter_url' => '',
            'youtube_url' => '',
            'copyright_text' => '© '.date('Y').' '.$brandName.'. All Rights Reserved.',
        ], $custom);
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

        return 'https://'.mb_strtolower(mb_trim($this->custom_domain));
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
        return url('/register?ref='.($this->referral_code ?: $this->getOrCreateReferralCode()));
    }

    public function getOrCreateReferralCode(): string
    {
        if (empty($this->referral_code)) {
            $this->referral_code = self::generateUniqueReferralCode();
            $this->saveQuietly();
        }

        return $this->referral_code;
    }

    public function syncToSmsPlatform(): bool
    {
        // Disabled: Auto-creating accounts on sms.whiteinfobd.com is turned off
        return false;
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
            } catch (Throwable) {
            }
        }

        return url('storage/'.mb_ltrim($photo, '/'));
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
            } catch (Throwable) {
            }
        }

        return url('storage/'.mb_ltrim($this->trade_license, '/'));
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
            } catch (Throwable) {
            }
        }

        return url('storage/'.mb_ltrim($this->front_nid, '/'));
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
            } catch (Throwable) {
            }
        }

        return url('storage/'.mb_ltrim($this->back_nid, '/'));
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
        $allowedIps = preg_split('/[\s,]+/', mb_trim($this->api_ip_whitelist), -1, PREG_SPLIT_NO_EMPTY);

        foreach ($allowedIps as $allowed) {
            $allowed = mb_trim($allowed);
            if ($allowed === '*' || $allowed === $ip) {
                return true;
            }

            // Support CIDR notation (e.g. 192.168.1.0/24)
            if (str_contains($allowed, '/')) {
                [$subnet, $mask] = explode('/', $allowed, 2);
                if (filter_var($subnet, FILTER_VALIDATE_IP) && is_numeric($mask)) {
                    $subnetLong = ip2long($subnet);
                    $ipLong = ip2long($ip);
                    $maskBits = ~((1 << (32 - (int) $mask)) - 1);
                    if ($subnetLong !== false && $ipLong !== false && (($ipLong & $maskBits) === ($subnetLong & $maskBits))) {
                        return true;
                    }
                }
            }
        }

        return false;
    }

    protected static function booted(): void
    {
        self::creating(function (User $user) {
            if (empty($user->referral_code)) {
                $user->referral_code = self::generateUniqueReferralCode();
            }
            if (empty($user->username)) {
                $user->username = self::generateUniqueUsername($user->name, $user->email);
            } else {
                $user->username = \Illuminate\Support\Str::slug((string) $user->username, '-');
            }

            if (empty($user->tariff_plan_id)) {
                $parentId = $user->parent_id;
                $defaultPlan = TariffPlan::where('enabled', true)
                    ->when($parentId, fn ($q) => $q->where(fn ($sub) => $sub->where('user_id', $parentId)->orWhereNull('user_id')))
                    ->orderByRaw('user_id IS NOT NULL DESC')
                    ->orderByDesc('is_default')
                    ->first();

                if ($defaultPlan) {
                    $user->tariff_plan_id = $defaultPlan->id;
                    $user->pulse_rate = $user->pulse_rate ?: $defaultPlan->selling_rate;
                    $user->pulse_duration = $user->pulse_duration ?: $defaultPlan->pulse_duration;
                }
            }
        });

        self::created(function (User $user): void {
            try {
                app(SignupBonusService::class)->grant($user);
            } catch (Throwable $exception) {
                report($exception);
            }
        });

        self::saving(function (User $user) {
            if (empty($user->username)) {
                $user->username = self::generateUniqueUsername($user->name, $user->email, $user->id);
            } else {
                $user->username = \Illuminate\Support\Str::slug((string) $user->username, '-');
            }
        });

        self::saved(function (User $user) {
            // Disabled auto-sync to sms.whiteinfobd.com per user request
            // if ($user->wasChanged(['name', 'email', 'phone', 'company_name', 'username', 'front_nid', 'back_nid', 'user_photo', 'trade_license', 'nid_number'])) {
            //     $user->syncToSmsPlatform();
            // }
        });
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
}
