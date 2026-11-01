<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\User;
use App\Support\TTS\TTSManager;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Laravel\Sanctum\Sanctum;

final class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(TTSManager::class, fn ($app) => new TTSManager($app));
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configurePhoneValidation();
        $this->configureRateLimiters();
        $this->configureSanctum();
        $this->authorizeAdminGate();
    }

    private function configurePhoneValidation(): void
    {
        $this->callAfterResolving('validator', function (\Illuminate\Validation\Factory $validator) {
            $validator->extendDependent('phone', function ($attribute, $value, array $parameters, $validator) {
                if (in_array('BD', $parameters, true) || empty($parameters)) {
                    if (\App\Support\PhoneHelper::isValidBd((string) $value)) {
                        return true;
                    }
                }

                $rule = (new \Propaganistas\LaravelPhone\Rules\Phone)
                    ->setData($validator->getData())
                    ->setParameters($parameters);

                return \Illuminate\Validation\InvokableValidationRule::make($rule)
                    ->setValidator($validator)
                    ->passes($attribute, $value);
            });
        });
    }

    private function configureRateLimiters(): void
    {
        RateLimiter::for('call', function (object $job) {});
    }

    private function configureSanctum(): void
    {
        Sanctum::getAccessTokenFromRequestUsing(function ($request) {
            return $request->bearerToken()
                ?? $request->query('api_key')
                ?? $request->query('api_token')
                ?? $request->query('token')
                ?? $request->input('api_key')
                ?? $request->input('api_token')
                ?? $request->input('token');
        });
    }

    private function authorizeAdminGate(): void
    {
        Gate::before(function (User $user) {
            return $user->isAdmin() ? true : null;
        });
    }
}
