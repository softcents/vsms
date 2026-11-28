<?php

declare(strict_types=1);

namespace App\Filament\Sp\Resources\Customers\Actions;

use App\Models\User;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Lab404\Impersonate\Services\ImpersonateManager;
use LaraZeus\Tabler\Tabler;

final class ImpersonateAction
{
    public static function make(string $backTo = '/sp/customers', string $name = 'impersonate'): Action
    {
        $resolveTarget = function (?User $record = null, $livewire = null): ?User {
            if ($record instanceof User) {
                return $record;
            }
            if (is_object($livewire) && method_exists($livewire, 'getRecord')) {
                $rec = $livewire->getRecord();
                if ($rec instanceof User) {
                    return $rec;
                }
            }

            return null;
        };

        return Action::make($name)
            ->icon(Tabler::Login2)
            ->label(function (?User $record = null, $livewire = null) use ($resolveTarget): string {
                $target = $resolveTarget($record, $livewire);

                return ($target && $target->isSp()) ? 'Login as Reseller' : 'Login as Customer';
            })
            ->color('warning')
            ->requiresConfirmation()
            ->modalHeading(function (?User $record = null, $livewire = null) use ($resolveTarget): string {
                $target = $resolveTarget($record, $livewire);

                return $target ? "Login as {$target->name} (@{$target->username})" : 'Login as Customer';
            })
            ->modalDescription('You will log into this account to help configure or troubleshoot their portal. You can return to your Reseller portal anytime using the Leave Impersonation banner at the top.')
            ->visible(function (?User $record = null, $livewire = null) use ($resolveTarget): bool {
                $target = $resolveTarget($record, $livewire);
                $current = Filament::auth()->user();

                return $target instanceof User
                    && $current instanceof User
                    && $current->id !== $target->id
                    && ! $target->trashed();
            })
            ->action(function (?User $record = null, $livewire = null) use ($resolveTarget, $backTo) {
                $target = $resolveTarget($record, $livewire);
                $current = Filament::auth()->user();

                if (! $target || ! $current) {
                    return;
                }

                $guard = Filament::getCurrentOrDefaultPanel()->getAuthGuard();
                $manager = app(ImpersonateManager::class);

                session()->put([
                    'impersonate.back_to' => $backTo,
                    'impersonate.guard' => $guard,
                ]);

                $manager->take($current, $target, $guard);

                $redirectTo = $target->isSsp() ? '/ssp' : ($target->isDirectSp() || $target->isSp() ? '/sp' : '/dashboard');

                if (is_object($livewire) && method_exists($livewire, 'redirect')) {
                    $livewire->redirect($redirectTo);

                    return;
                }

                return redirect($redirectTo);
            });
    }
}
