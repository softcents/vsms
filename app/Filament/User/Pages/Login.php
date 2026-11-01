<?php

declare(strict_types=1);

namespace App\Filament\User\Pages;

use App\Models\User;
use App\Services\TenantDomainService;
use DanHarrin\LivewireRateLimiting\Exceptions\TooManyRequestsException;
use Filament\Actions\Action;
use Filament\Auth\Http\Responses\Contracts\LoginResponse;
use Filament\Auth\Pages\Login as BaseLogin;
use Filament\Facades\Filament;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Component;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\HtmlString;
use Illuminate\Validation\ValidationException;

final class Login extends BaseLogin
{
    public ?string $reseller = null;

    public ?string $wrongPortalBrand = null;

    public ?string $wrongPortalUrl = null;

    public function boot(): void
    {
        if (! empty($this->reseller) && ! app()->bound('tenant_reseller')) {
            $sp = app(TenantDomainService::class)->resolveByCode($this->reseller);
            if ($sp) {
                app()->instance('tenant_reseller', $sp);
                if (! empty($sp->brand_name)) {
                    config(['app.name' => $sp->brand_name]);
                }
            }
        }
    }

    public function mount(): void
    {
        parent::mount();

        $routeReseller = request()->route('reseller') ?: $this->reseller ?: request()->query('sp');
        if (in_array($routeReseller, ['superadmin', 'admin', 'superman'], true)) {
            redirect('/superadmin/login')->send();
            exit;
        }
        if (in_array($routeReseller, ['reseller', 'sp'], true)) {
            redirect('/sp/login')->send();
            exit;
        }
        if (in_array($routeReseller, ['subreseller', 'ssp'], true)) {
            redirect('/ssp/login')->send();
            exit;
        }
        if (in_array($routeReseller, ['customer', 'user'], true)) {
            redirect('/login')->send();
            exit;
        }

        if (! empty($routeReseller)) {
            $this->reseller = (string) $routeReseller;
            session()->put('sp_signup_code', (string) $routeReseller);

            $sp = app(TenantDomainService::class)->resolveByCode($this->reseller);
            if ($sp) {
                app()->instance('tenant_reseller', $sp);
                if (! empty($sp->brand_name)) {
                    config(['app.name' => $sp->brand_name]);
                }
            }
        } else {
            // If on main platform domain /login without a reseller parameter, do not inherit stale session reseller
            if (app(TenantDomainService::class)->isPlatformDomain(request()->getHost())) {
                session()->forget('sp_signup_code');
            }
        }
    }

    protected function resolveLoginPortalReseller(): ?User
    {
        $hostReseller = app(TenantDomainService::class)->resolveByHost(request()->getHost());
        if ($hostReseller) {
            return $hostReseller;
        }

        if (! empty($this->reseller)) {
            return app(TenantDomainService::class)->resolveByCode($this->reseller);
        }

        return null;
    }

    public function getTitle(): string
    {
        $panelId = Filament::getCurrentPanel()?->getId();

        return match ($panelId) {
            'admin' => 'Super Admin Login',
            'sp' => 'Reseller (SP) Login',
            'ssp' => 'Sub-Reseller (SSP) Login',
            default => (app()->bound('tenant_reseller')
                ? 'Login - ' . (app('tenant_reseller')->brand_name ?: app('tenant_reseller')->name)
                : 'Customer Login'),
        };
    }

    public function getHeading(): string|Htmlable
    {
        $panelId = Filament::getCurrentPanel()?->getId();

        return match ($panelId) {
            'admin' => 'Super Admin Login',
            'sp' => 'Reseller (SP) Login',
            'ssp' => 'Sub-Reseller (SSP) Login',
            default => (app()->bound('tenant_reseller')
                ? 'Sign in to ' . (app('tenant_reseller')->brand_name ?: app('tenant_reseller')->name)
                : 'Customer Login'),
        };
    }

    public function getSubheading(): string|Htmlable|null
    {
        $panelId = Filament::getCurrentPanel()?->getId();

        if ($panelId === 'admin') {
            return 'Sign in to the Super Admin platform panel';
        }

        if ($panelId === 'sp') {
            return 'Sign in to your Reseller administration portal';
        }

        if ($panelId === 'ssp') {
            return 'Sign in to your Sub-Reseller management portal';
        }

        if (filled($this->userUndertakingMultiFactorAuthentication)) {
            return parent::getSubheading();
        }

        $registerHtml = filament()->hasRegistration()
            ? (__('filament-panels::auth/pages/login.actions.register.before') . ' ' . $this->registerAction->toHtml())
            : '';

        

        if (app()->bound('tenant_reseller')) {
            $reseller = app('tenant_reseller');
            $brand = $reseller->brand_name ?: $reseller->company_name ?: $reseller->name;
            $supportPhone = $reseller->support_phone;
            $supportEmail = $reseller->support_email;

            $extra = '';
            if ($supportPhone) {
                $extra .= " &bull; Helpline: <a href=\"tel:{$supportPhone}\" class=\"font-bold underline text-primary-600\">{$supportPhone}</a>";
            }
            if ($supportEmail) {
                $extra .= " &bull; {$supportEmail}";
            }

            return new HtmlString("{$registerHtml}<div class=\"mt-1 text-xs opacity-80\">Official portal managed by <strong>{$brand}</strong>{$extra}</div>");
        }

        return new HtmlString("{$registerHtml}<div class=\"mt-1 text-xs opacity-80\">Sign in to your customer voice dashboard</div>");
    }

    public function authenticate(): ?LoginResponse
    {
        try {
            $this->rateLimit(5);
        } catch (TooManyRequestsException $exception) {
            $this->getRateLimitedNotification($exception)?->send();

            return null;
        }

        $data = $this->form->getState();
        $user = $this->findUserByLoginInput((string) ($data['email'] ?? ''));
        $password = (string) ($data['password'] ?? '');

        if (! $user || ! Hash::check($password, (string) $user->password)) {
            $this->throwFailureValidationException();
        }

        $panelId = Filament::getCurrentPanel()?->getId();

        // 1. Super Admin Panel Login (/admin/login)
        if ($panelId === 'admin') {
            if ($user->isDirectSp()) {
                $this->rejectWithPortalRedirect('Reseller Portal', url('/sp/login'), 'Go to Reseller Login', 'Reseller (SP)');
            }
            if ($user->isSsp()) {
                $this->rejectWithPortalRedirect('Sub-Reseller Portal', url('/ssp/login'), 'Go to Sub-Reseller Login', 'Sub-Reseller (SSP)');
            }
            if ($user->isUser()) {
                $this->rejectWithPortalRedirect('Customer Portal', url('/login'), 'Go to Customer Login', 'Customer');
            }
        }

        // 2. Reseller Panel Login (/sp/login)
        if ($panelId === 'sp') {
            if ($user->isSsp()) {
                $this->rejectWithPortalRedirect('Sub-Reseller Portal', url('/ssp/login'), 'Go to Sub-Reseller Login', 'Sub-Reseller (SSP)');
            }
            if ($user->isUser()) {
                $this->rejectWithPortalRedirect('Customer Portal', url('/login'), 'Go to Customer Login', 'Customer');
            }
        }

        // 3. Sub-Reseller Panel Login (/ssp/login)
        if ($panelId === 'ssp') {
            if ($user->isDirectSp()) {
                $this->rejectWithPortalRedirect('Reseller Portal', url('/sp/login'), 'Go to Reseller Login', 'Reseller (SP)');
            }
            if ($user->isUser()) {
                $this->rejectWithPortalRedirect('Customer Portal', url('/login'), 'Go to Customer Login', 'Customer');
            }
        }

        // 4. Customer Panel Login (/login)
        if ($panelId === 'user') {
            if ($user->isAdmin()) {
                $this->rejectWithPortalRedirect('Super Admin Portal', url('/superadmin/login'), 'Go to Super Admin Login', 'Super Admin');
            }
            if ($user->isDirectSp()) {
                $this->rejectWithPortalRedirect('Reseller Portal', url('/sp/login'), 'Go to Reseller Login', 'Reseller (SP)');
            }
            if ($user->isSsp()) {
                $this->rejectWithPortalRedirect('Sub-Reseller Portal', url('/ssp/login'), 'Go to Sub-Reseller Login', 'Sub-Reseller (SSP)');
            }

            if ($user->isUser()) {
                $portalReseller = $this->resolveLoginPortalReseller();
                $userReseller = ! empty($user->parent_id) ? User::find($user->parent_id) : null;

                // Case A: Customer belongs to a Reseller (SP / SSP), but is trying to log in via another Reseller's URL or generic /login
                if ($userReseller) {
                    if (! $portalReseller || (int) $portalReseller->id !== (int) $userReseller->id) {
                        $brand = $userReseller->brand_name ?: $userReseller->company_name ?: $userReseller->name;
                        $slug = $userReseller->username ?: \Illuminate\Support\Str::slug($userReseller->name ?: 'reseller');
                        $correctUrl = (! empty($userReseller->custom_domain) && $userReseller->custom_domain_verified_at)
                            ? 'https://' . $userReseller->custom_domain . '/login'
                            : url($slug . '/' . $userReseller->id . '/login');

                        $this->wrongPortalBrand = "{$brand} (@{$userReseller->username})";
                        $this->wrongPortalUrl = $correctUrl;

                        Notification::make()
                            ->title('Please Use Your Assigned Reseller Login Portal')
                            ->body("Your account is registered under {$brand} (@{$userReseller->username}). Please visit {$correctUrl} to sign in.")
                            ->warning()
                            ->persistent()
                            ->actions([
                                Action::make('go_to_reseller_login')
                                    ->label("Go to {$brand} Login")
                                    ->url($correctUrl)
                                    ->button(),
                            ])
                            ->send();

                        throw ValidationException::withMessages([
                            'data.email' => "Your account is under {$brand} (@{$userReseller->username}). Please visit this link to log in: {$correctUrl}",
                        ]);
                    }
                } elseif ($portalReseller) {
                    // Case B: Direct Platform Customer trying to log in via a Reseller's portal
                    $portalBrand = $portalReseller->brand_name ?: $portalReseller->company_name ?: $portalReseller->name;
                    $this->rejectWithPortalRedirect('Main Platform', url('/login'), 'Go to Main Login', 'Direct Platform Customer');
                }
            }
        }

        return parent::authenticate();
    }

    public function rejectWithPortalRedirect(string $portalName, string $correctUrl, string $buttonLabel, string $roleLabel): void
    {
        $this->wrongPortalBrand = $portalName;
        $this->wrongPortalUrl = $correctUrl;

        Notification::make()
            ->title("Wrong Login Portal ({$roleLabel})")
            ->body("Your account is registered as {$roleLabel}. Please sign in at {$correctUrl}")
            ->warning()
            ->persistent()
            ->actions([
                Action::make('go_to_correct_login')
                    ->label($buttonLabel)
                    ->url($correctUrl)
                    ->button(),
            ])
            ->send();

        throw ValidationException::withMessages([
            'data.email' => "Your account is a {$roleLabel}. Please visit this link to log in: {$correctUrl}",
        ]);
    }

    public function registerAction(): Action
    {
        $registerUrl = filament()->getRegistrationUrl();

        if (app()->bound('tenant_reseller')) {
            $reseller = app('tenant_reseller');
            $isPlatformHost = app(TenantDomainService::class)->isPlatformDomain(request()->getHost());
            $slug = $reseller->username ?: \Illuminate\Support\Str::slug($reseller->name ?: 'reseller');
            $registerUrl = $isPlatformHost ? url($slug . '/' . $reseller->id . '/register') : url('/register');
        } elseif (! empty($this->reseller)) {
            $registerUrl = url($this->reseller . '/register');
        }

        return Action::make('register')
            ->link()
            ->label(__('filament-panels::auth/pages/login.actions.register.label'))
            ->url($registerUrl);
    }

    protected function getEmailFormComponent(): Component
    {
        return \Filament\Forms\Components\TextInput::make('email')
            ->label('User Name / User ID / Email')
            ->placeholder('Enter your User Name, User ID, Email, or Phone')
            ->required()
            ->autocomplete()
            ->autofocus()
            ->helperText(fn () => $this->wrongPortalUrl
                ? new HtmlString(
                    '<div class="mt-2 p-3 rounded-lg bg-amber-50 dark:bg-amber-950/50 border border-amber-300 dark:border-amber-700 text-xs text-amber-900 dark:text-amber-200">'
                    . '<strong>Wrong Login Portal:</strong> Your account is registered under <strong>' . e($this->wrongPortalBrand) . '</strong>.<br>'
                    . 'Please click here to log in: <a href="' . e($this->wrongPortalUrl) . '" class="font-bold underline text-primary-600">' . e($this->wrongPortalUrl) . '</a>'
                    . '</div>'
                )
                : null);
    }

    protected function findUserByLoginInput(string $login): ?User
    {
        $login = trim($login);
        if ($login === '') {
            return null;
        }

        $cleanUsername = strtolower(ltrim($login, '@'));
        $slugUsername = \Illuminate\Support\Str::slug($cleanUsername);

        return User::query()
            ->where(function ($query) use ($login, $cleanUsername, $slugUsername): void {
                $query->whereRaw('LOWER(username) = ?', [$cleanUsername])
                    ->orWhereRaw('LOWER(email) = ?', [strtolower($login)])
                    ->orWhereRaw('LOWER(name) = ?', [strtolower($login)])
                    ->orWhere('phone', $login)
                    ->orWhere('phone', '+88' . ltrim($login, '+'));
                if (! empty($slugUsername)) {
                    $query->orWhereRaw('LOWER(username) = ?', [$slugUsername]);
                }
                if (ctype_digit($login)) {
                    $query->orWhere('id', (int) $login);
                }
            })
            ->first();
    }

    protected function getCredentialsFromFormData(array $data): array
    {
        $login = trim((string) ($data['email'] ?? ''));
        $user = $this->findUserByLoginInput($login);

        return [
            'email' => $user ? $user->email : $login,
            'password' => $data['password'],
        ];
    }
}
