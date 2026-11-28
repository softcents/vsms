<?php

declare(strict_types=1);

namespace App\Filament\User\Pages;

use DanHarrin\LivewireRateLimiting\Exceptions\TooManyRequestsException;
use Filament\Auth\Events\Registered;
use Filament\Auth\Http\Responses\Contracts\RegistrationResponse;
use Filament\Auth\Pages\Register as BaseRegister;
use Filament\Facades\Filament;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Width;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\HtmlString;
use Illuminate\Validation\Rules\Password;
use LaraZeus\Tabler\Tabler;
use Ysfkaya\FilamentPhoneInput\Forms\PhoneInput;

final class Register extends BaseRegister
{
    public ?string $reseller = null;

    protected Width|string|null $maxWidth = Width::SixExtraLarge;

    protected Width|string|null $maxContentWidth = Width::SixExtraLarge;

    protected ?bool $hasDatabaseTransactions = true;

    public function getMaxWidth(): Width|string|null
    {
        return Width::SixExtraLarge;
    }

    public function getMaxContentWidth(): Width|string|null
    {
        return Width::SixExtraLarge;
    }

    public function boot(): void
    {
        if (! empty($this->reseller) && ! app()->bound('tenant_reseller')) {
            $sp = app(\App\Services\TenantDomainService::class)->resolveByCode($this->reseller);
            if ($sp) {
                app()->instance('tenant_reseller', $sp);
                if (! empty($sp->brand_name)) {
                    config(['app.name' => $sp->brand_name]);
                }
                app(\App\Services\ResellerNotificationService::class)->applySmtpConfig($sp);
            }
        } elseif (app()->bound('tenant_reseller')) {
            app(\App\Services\ResellerNotificationService::class)->applySmtpConfig(app('tenant_reseller'));
        }
    }

    public function mount(): void
    {
        parent::mount();

        // Capture referral/affiliate code from query string
        $ref = request()->query('ref') ?: request()->query('aff') ?: session()->get('affiliate_ref');
        if (! empty($ref)) {
            $refStr = mb_strtoupper(mb_trim((string) $ref));
            session()->put('affiliate_ref', $refStr);
            $this->form->fill([
                'referral_code' => $refStr,
            ]);
        }

        // Capture SP from /{reseller}/register route parameter or ?sp= query parameter
        $routeReseller = request()->route('reseller') ?: $this->reseller ?: request()->query('sp');
        if (! empty($routeReseller)) {
            $this->reseller = (string) $routeReseller;
            session()->put('sp_signup_code', (string) $routeReseller);
        }

        // Resolve SP from session and bind as tenant for branding on this page
        $resolvedSpCode = $this->reseller ?: session()->get('sp_signup_code');
        if (! empty($resolvedSpCode) && ! app()->bound('tenant_reseller')) {
            $sp = app(\App\Services\TenantDomainService::class)->resolveByCode((string) $resolvedSpCode);
            if ($sp) {
                app()->instance('tenant_reseller', $sp);
                if (! empty($sp->brand_name)) {
                    config(['app.name' => $sp->brand_name]);
                }
                app(\App\Services\ResellerNotificationService::class)->applySmtpConfig($sp);
            }
        }
    }

    public function register(): ?RegistrationResponse
    {
        try {
            $this->rateLimit(5);
        } catch (TooManyRequestsException $exception) {
            $this->getRateLimitedNotification($exception)?->send();

            return null;
        }

        $sp = $this->resolveCurrentReseller();
        $notificationService = app(\App\Services\ResellerNotificationService::class);

        if ($sp && $notificationService->requiresSignupSmsOtp($sp)) {
            $rawState = $this->data ?? [];
            $phone = (string) ($rawState['phone'] ?? '');
            $otpCode = (string) ($rawState['sms_otp'] ?? '');

            if (! $notificationService->verifySignupOtp($phone, $otpCode)) {
                \Filament\Notifications\Notification::make()
                    ->title('Invalid or Expired SMS OTP')
                    ->body('Please click "Send OTP" next to your phone number and enter the 6-digit SMS verification code.')
                    ->danger()
                    ->send();

                return null;
            }
        }

        $user = $this->wrapInDatabaseTransaction(function (): Model {
            $this->callHook('beforeValidate');

            $data = $this->form->getState();

            $this->callHook('afterValidate');

            $data = $this->mutateFormDataBeforeRegister($data);

            $this->callHook('beforeRegister');

            $user = $this->handleRegistration($data);

            $this->form->model($user)->saveRelationships();

            $this->callHook('afterRegister');

            return $user;
        });

        // Notify the Reseller (SP) if this customer registered under them & apply Reseller's gateways
        $reseller = ! empty($user->parent_id) ? \App\Models\User::find($user->parent_id) : $sp;
        if ($reseller) {
            $notificationService->applySmtpConfig($reseller);

            \Filament\Notifications\Notification::make()
                ->title('New Customer Waiting for Approval')
                ->body("{$user->name} (@{$user->username} • {$user->phone}) just registered under your portal and is waiting for your approval.")
                ->warning()
                ->sendToDatabase($reseller);

            if ($reseller->is_sms_gateway_active && ! empty($user->phone)) {
                $brand = $reseller->brand_name ?: $reseller->company_name ?: $reseller->name;
                $notificationService->sendSms(
                    $reseller,
                    (string) $user->phone,
                    "Welcome to {$brand}! Your account (@{$user->username}) has been registered and is pending verification."
                );
            }
        }

        event(new Registered($user));

        // Auto-sync account & documents to SMS platform (sms.whiteinfobd.com) has been disabled per user request
        // try {
        //     $user->syncToSmsPlatform();
        // } catch (\Throwable $e) {
        //     \Illuminate\Support\Facades\Log::warning("SMS auto-sync failed: " . $e->getMessage());
        // }

        $this->sendEmailVerificationNotification($user);

        Filament::auth()->login($user);

        session()->regenerate();

        return app(RegistrationResponse::class);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->columns([
                'default' => 1,
                'lg' => 2,
            ])
            ->components([
                Section::make('Account & Contact Information')
                    ->description('Enter your personal details and create your portal login')
                    ->icon(Tabler::UserCircle)
                    ->schema([
                        Grid::make([
                            'default' => 1,
                            'sm' => 2,
                        ])
                            ->schema([
                                $this->getNameFormComponent(),
                                $this->getUsernameFormComponent(),
                            ]),

                        Grid::make([
                            'default' => 1,
                            'sm' => 2,
                        ])
                            ->schema([
                                $this->getEmailFormComponent(),
                                $this->getPhoneFormComponent(),
                            ]),

                        $this->getSmsOtpFormComponent(),

                        $this->getReferralCodeFormComponent(),

                        Grid::make([
                            'default' => 1,
                            'sm' => 2,
                        ])
                            ->schema([
                                $this->getPasswordFormComponent(),
                                $this->getPasswordConfirmationFormComponent(),
                            ]),
                    ]),

                Section::make('KYC Identity & Business Verification')
                    ->description('Upload identity and business documents for instant verification')
                    ->icon(Tabler::ShieldCheck)
                    ->schema([
                        FileUpload::make('user_photo')
                            ->label('Your Photo (Portrait / Face Photo)')
                            ->image()
                            ->required()
                            ->maxSize(4096)
                            ->disk('public')
                            ->directory('ids')
                            ->visibility('public')
                            ->openable()
                            ->downloadable()
                            ->helperText('Upload a clear portrait photo of yourself for KYC identity verification.'),

                        Grid::make([
                            'default' => 1,
                            'sm' => 2,
                        ])
                            ->schema([
                                FileUpload::make('front_nid')
                                    ->label('Front Side of National ID (NID)')
                                    ->image()
                                    ->required()
                                    ->maxSize(4096)
                                    ->disk('public')
                                    ->directory('ids')
                                    ->visibility('public')
                                    ->openable()
                                    ->downloadable(),

                                FileUpload::make('back_nid')
                                    ->label('Back Side of National ID (NID)')
                                    ->image()
                                    ->required()
                                    ->maxSize(4096)
                                    ->disk('public')
                                    ->directory('ids')
                                    ->visibility('public')
                                    ->openable()
                                    ->downloadable(),
                            ]),

                        TextInput::make('company_name')
                            ->label('Company / Business Name')
                            ->placeholder('e.g. Softcents Ltd.')
                            ->maxLength(255),

                        FileUpload::make('trade_license')
                            ->label('Trade License Document (Optional / If Business)')
                            ->acceptedFileTypes(['image/*', 'application/pdf'])
                            ->maxSize(10240)
                            ->disk('public')
                            ->directory('ids')
                            ->visibility('public')
                            ->openable()
                            ->downloadable()
                            ->helperText('Upload your valid Trade License (Image or PDF) if you operate as a registered business.'),
                    ]),

                Checkbox::make('terms')
                    ->label(new HtmlString('I agree to the <a href="'.route('terms').'" target="_blank" class="underline hover:text-primary-500 font-medium">Terms and Conditions</a>'))
                    ->required()
                    ->dehydrated(false)
                    ->columnSpanFull(),
            ]);
    }

    public function loginAction(): \Filament\Actions\Action
    {
        $loginUrl = filament()->getLoginUrl();

        if (app()->bound('tenant_reseller')) {
            $reseller = app('tenant_reseller');
            $isPlatformHost = app(\App\Services\TenantDomainService::class)->isPlatformDomain(request()->getHost());
            $slug = $reseller->username ?: \Illuminate\Support\Str::slug($reseller->name ?: 'reseller');
            $loginUrl = $isPlatformHost ? url($slug.'/'.$reseller->id.'/login') : url('/login');
        } elseif (! empty($this->reseller)) {
            $loginUrl = url($this->reseller.'/login');
        }

        return \Filament\Actions\Action::make('login')
            ->link()
            ->label(__('filament-panels::auth/pages/register.actions.login.label'))
            ->url($loginUrl);
    }

    public function getTitle(): string
    {
        if (app()->bound('tenant_reseller')) {
            $reseller = app('tenant_reseller');
            $brand = $reseller->brand_name ?: $reseller->company_name ?: $reseller->name;

            return "Register - {$brand}";
        }

        return parent::getTitle();
    }

    public function getHeading(): string|\Illuminate\Contracts\Support\Htmlable
    {
        if (app()->bound('tenant_reseller')) {
            $reseller = app('tenant_reseller');
            $brand = $reseller->brand_name ?: $reseller->company_name ?: $reseller->name;

            return "Create Account with {$brand}";
        }

        return parent::getHeading();
    }

    public function getSubheading(): string|\Illuminate\Contracts\Support\Htmlable|null
    {
        $loginHtml = __('filament-panels::auth/pages/register.actions.login.before').' '.$this->loginAction->toHtml();

        if (app()->bound('tenant_reseller')) {
            $reseller = app('tenant_reseller');
            $brand = $reseller->brand_name ?: $reseller->company_name ?: $reseller->name;
            $support = $reseller->support_phone ? " &bull; Helpline: <a href=\"tel:{$reseller->support_phone}\" class=\"font-bold underline text-primary-600\">{$reseller->support_phone}</a>" : '';

            return new HtmlString("{$loginHtml}<div class=\"mt-1 text-xs opacity-80\">Official portal for <strong>{$brand}</strong>{$support}</div>");
        }

        return parent::getSubheading();
    }

    protected function resolveCurrentReseller(): ?\App\Models\User
    {
        if (app()->bound('tenant_reseller')) {
            return app('tenant_reseller');
        }

        $code = $this->reseller ?: session()->get('sp_signup_code') ?: request()->cookie('sp_signup_code');
        if (! empty($code)) {
            return app(\App\Services\TenantDomainService::class)->resolveByCode((string) $code);
        }

        return null;
    }

    protected function getNameFormComponent(): Component
    {
        return TextInput::make('name')
            ->prefixIcon(Tabler::User)
            ->label(__('filament-panels::auth/pages/register.form.name.label'))
            ->placeholder('Enter your full name')
            ->required()
            ->maxLength(255)
            ->live(onBlur: true)
            ->afterStateUpdated(function (?string $state, callable $set, callable $get): void {
                if (blank($get('username')) && filled($state)) {
                    $set('username', \App\Models\User::generateUniqueUsername($state));
                }
            })
            ->autofocus();
    }

    protected function getUsernameFormComponent(): Component
    {
        return TextInput::make('username')
            ->prefix('@')
            ->label('User Name (Identity)')
            ->placeholder('e.g. rahim-telecom')
            ->required()
            ->maxLength(100)
            ->alphaDash()
            ->unique($this->getUserModel(), 'username')
            ->helperText('Your unique User Name identity for login and account.');
    }

    protected function getEmailFormComponent(): Component
    {
        return TextInput::make('email')
            ->prefixIcon(Tabler::At)
            ->label(__('filament-panels::auth/pages/register.form.email.label'))
            ->placeholder('Enter your email address')
            ->email()
            ->required()
            ->maxLength(255)
            ->unique($this->getUserModel())
            ->rule('indisposable');
    }

    protected function getPasswordFormComponent(): Component
    {
        return TextInput::make('password')
            ->prefixIcon(Tabler::Lock)
            ->label(__('filament-panels::auth/pages/register.form.password.label'))
            ->placeholder('Create a secure password')
            ->password()
            ->revealable(filament()->arePasswordsRevealable())
            ->required()
            ->rule(Password::default())
            ->showAllValidationMessages()
            ->dehydrateStateUsing(fn ($state) => Hash::make($state))
            ->same('passwordConfirmation')
            ->validationAttribute(__('filament-panels::auth/pages/register.form.password.validation_attribute'));
    }

    protected function getPasswordConfirmationFormComponent(): Component
    {
        return TextInput::make('passwordConfirmation')
            ->prefixIcon(Tabler::LockCheck)
            ->label(__('filament-panels::auth/pages/register.form.password_confirmation.label'))
            ->placeholder('Re-enter your password')
            ->password()
            ->revealable(filament()->arePasswordsRevealable())
            ->required()
            ->dehydrated(false);
    }

    protected function getPhoneFormComponent(): Component
    {
        return PhoneInput::make('phone')
            ->label('Phone Number')
            ->defaultCountry('BD')
            ->required()
            ->onlyCountries(['BD'])
            ->formatAsYouType(false)
            ->rules([
                'required',
                'phone:BD',
            ]);
    }

    protected function getSmsOtpFormComponent(): Component
    {
        return TextInput::make('sms_otp')
            ->prefixIcon(Tabler::DeviceMobileMessage)
            ->label('Phone Verification OTP (SMS)')
            ->placeholder('Enter 6-digit SMS OTP code')
            ->maxLength(6)
            ->visible(fn (): bool => app(\App\Services\ResellerNotificationService::class)->requiresSignupSmsOtp($this->resolveCurrentReseller()))
            ->required(fn (): bool => app(\App\Services\ResellerNotificationService::class)->requiresSignupSmsOtp($this->resolveCurrentReseller()))
            ->dehydrated(false)
            ->helperText('Click "Send OTP" to receive a 6-digit verification code on your phone.')
            ->suffixAction(
                \Filament\Actions\Action::make('send_signup_otp')
                    ->label('Send OTP')
                    ->icon(Tabler::Send)
                    ->color('primary')
                    ->action(function (callable $get): void {
                        $phone = (string) ($get('phone') ?: ($this->data['phone'] ?? ''));
                        $sp = $this->resolveCurrentReseller();

                        if (! $sp) {
                            \Filament\Notifications\Notification::make()
                                ->title('Reseller Not Found')
                                ->danger()
                                ->send();

                            return;
                        }

                        $result = app(\App\Services\ResellerNotificationService::class)->sendSignupOtp($sp, $phone);

                        if ($result['success']) {
                            \Filament\Notifications\Notification::make()
                                ->title('OTP Sent!')
                                ->body('A 6-digit verification code has been sent to your phone via SMS.')
                                ->success()
                                ->send();
                        } else {
                            \Filament\Notifications\Notification::make()
                                ->title('Could Not Send OTP')
                                ->body($result['message'])
                                ->danger()
                                ->send();
                        }
                    })
            );
    }

    protected function getReferralCodeFormComponent(): Component
    {
        return TextInput::make('referral_code')
            ->prefixIcon(Tabler::Gift)
            ->label('Referral Code (Optional)')
            ->placeholder('e.g. REF123456')
            ->maxLength(50)
            ->helperText('If invited by a friend or affiliate, enter their code here.')
            ->dehydrated(false);
    }

    protected function mutateFormDataBeforeRegister(array $data): array
    {
        $data = parent::mutateFormDataBeforeRegister($data);
        $data['auto_approve_audio'] = true;
        $data['auto_approve_campaigns'] = true;
        $data['audio_type'] = $data['audio_type'] ?? 'both';

        if (! empty($data['user_photo']) && empty($data['avatar_url'])) {
            $data['avatar_url'] = $data['user_photo'];
        }

        // If registration via reseller's CUSTOM DOMAIN → auto-link to that reseller
        if (app()->bound('tenant_reseller')) {
            $reseller = app('tenant_reseller');
            $data['parent_id'] = $reseller->id;

            // Automatically assign reseller's default tariff plan
            $tariffPlan = \App\Models\TariffPlan::where('user_id', $reseller->id)
                ->where('enabled', true)
                ->orderBy('is_default', 'desc')
                ->first();

            if ($tariffPlan) {
                $data['tariff_plan_id'] = $tariffPlan->id;
                $data['pulse_rate'] = $tariffPlan->selling_rate;
                $data['pulse_duration'] = $tariffPlan->pulse_duration;
            } else {
                $data['pulse_rate'] = (float) ($reseller->pulse_rate ?? 0.25) + 0.05;
                $data['pulse_duration'] = (int) ($reseller->pulse_duration ?? 10);
            }
        }

        // If registration via /{reseller}/register or ?sp=SPCODE → auto-link to that SP
        $spCode = $this->reseller ?: session()->get('sp_signup_code') ?: request()->cookie('sp_signup_code');
        if (! empty($spCode) && empty($data['parent_id'])) {
            $sp = app(\App\Services\TenantDomainService::class)->resolveByCode((string) $spCode);

            if ($sp) {
                $data['parent_id'] = $sp->id;

                // Assign SP's default tariff plan
                $tariffPlan = \App\Models\TariffPlan::where('user_id', $sp->id)
                    ->where('enabled', true)
                    ->orderBy('is_default', 'desc')
                    ->first();

                if ($tariffPlan) {
                    $data['tariff_plan_id'] = $tariffPlan->id;
                    $data['pulse_rate'] = $tariffPlan->selling_rate;
                    $data['pulse_duration'] = $tariffPlan->pulse_duration;
                } else {
                    $data['pulse_rate'] = (float) ($sp->pulse_rate ?? 0.25) + 0.05;
                    $data['pulse_duration'] = (int) ($sp->pulse_duration ?? 10);
                }

                // Set referred_by for affiliate commission
                if ($sp->is_affiliate_active) {
                    $data['referred_by'] = $sp->id;
                }
            }

            // Clear the session after use
            session()->forget('sp_signup_code');
        }

        // Referral/affiliate code (from form or session)
        $refCode = $data['referral_code'] ?? request()->query('ref') ?? session()->get('affiliate_ref');

        if (! empty($refCode)) {
            $referrer = app(\App\Services\AffiliateService::class)->resolveReferrer((string) $refCode);
            if ($referrer) {
                $data['referred_by'] = $referrer->id;
            }
        }

        return $data;
    }
}
