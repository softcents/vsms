<?php

declare(strict_types=1);

namespace App\Filament\Sp\Resources\Customers\Actions;

use App\Enums\UserStatus;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Notifications\Notification;
use LaraZeus\Tabler\Tabler;
use Throwable;

final class ApprovalAction
{
    public static function make(): ActionGroup
    {
        return ActionGroup::make([
            self::getApproveAction(),
            self::getRejectAction(),
            self::getBannedAction(),
        ])
            ->button()
            ->color(fn (?User $record = null) => ($record?->status === UserStatus::Pending) ? 'warning' : 'gray')
            ->icon(Tabler::UserCheck)
            ->label(fn (?User $record = null) => ($record?->status === UserStatus::Pending) ? 'Approve / Review' : 'Status')
            ->outlined(fn (?User $record = null) => $record?->status !== UserStatus::Pending);
    }

    public static function getQuickApproveAction(): Action
    {
        return Action::make('quick_approve')
            ->icon(Tabler::CircleCheck)
            ->label('Approve')
            ->button()
            ->color('success')
            ->requiresConfirmation()
            ->modalHeading(fn (?User $record = null) => 'Approve Customer: '.($record?->name ?? ''))
            ->modalDescription('Are you sure you want to approve this customer account? They will immediately gain access to their portal.')
            ->action(function (User $record): void {
                self::approveCustomer($record);
            })
            ->visible(fn (?User $record = null): bool => $record?->status === UserStatus::Pending);
    }

    public static function approveCustomer(User $record): void
    {
        $sp = auth()->user();

        $updates = ['status' => UserStatus::Approved];

        if (empty($record->pulse_rate) && $sp) {
            $tariffPlan = $record->tariffPlan
                ?: \App\Models\TariffPlan::where('user_id', $sp->id)
                    ->where('enabled', true)
                    ->orderBy('is_default', 'desc')
                    ->first();

            if ($tariffPlan) {
                $updates['tariff_plan_id'] = $tariffPlan->id;
                $updates['pulse_rate'] = $tariffPlan->selling_rate;
                $updates['pulse_duration'] = $tariffPlan->pulse_duration;
            } else {
                $updates['pulse_rate'] = (float) ($sp->pulse_rate ?? 0.25) + 0.05;
                $updates['pulse_duration'] = (int) ($sp->pulse_duration ?? 10);
            }
        }

        $record->update($updates);

        $brand = $sp?->brand_name ?: $sp?->company_name ?: $sp?->name ?: 'Service Provider';

        Notification::make()
            ->title('Account Approved! 🎉')
            ->body("Welcome to {$brand}! Your account has been verified and approved. You can now recharge and launch voice campaigns.")
            ->success()
            ->sendToDatabase($record);

        // Send SMS & Email via Reseller's own Gateways if active
        if ($sp) {
            $notificationService = app(\App\Services\ResellerNotificationService::class);

            if ($sp->is_sms_gateway_active && ! empty($record->phone)) {
                $notificationService->sendSms(
                    $sp,
                    (string) $record->phone,
                    "Congratulations {$record->name}! Your {$brand} account (@{$record->username}) has been approved. You can now log in and use the portal."
                );
            }

            if ($sp->is_smtp_active && ! empty($record->email) && $notificationService->applySmtpConfig($sp)) {
                try {
                    \Illuminate\Support\Facades\Mail::raw(
                        "Hello {$record->name} (@{$record->username}),\n\nCongratulations! Your account under {$brand} has been verified and approved.\nYou can now log in to your portal, recharge your wallet, and launch voice campaigns.\n\nThank you,\n{$brand}",
                        function ($msg) use ($record, $brand): void {
                            $msg->to($record->email)->subject("[{$brand}] Your Account Has Been Approved!");
                        }
                    );
                } catch (Throwable) {
                    // Do not block approval if SMTP fails
                }
            }
        }

        Notification::make()
            ->title('Customer Approved Successfully')
            ->body("{$record->name} is now active and approved.")
            ->success()
            ->send();
    }

    private static function getApproveAction(): Action
    {
        return Action::make('approve')
            ->icon(Tabler::CircleCheck)
            ->label('Approve Account')
            ->color('success')
            ->requiresConfirmation()
            ->modalDescription('Are you sure you want to approve this customer? They will be able to log in and use the portal.')
            ->action(function (User $record): void {
                self::approveCustomer($record);
            })
            ->visible(fn (?User $record = null): bool => $record !== null && $record->status !== UserStatus::Approved);
    }

    private static function getRejectAction(): Action
    {
        return Action::make('reject')
            ->icon(Tabler::CircleX)
            ->label('Reject Account')
            ->color('danger')
            ->requiresConfirmation()
            ->modalDescription('Are you sure you want to reject this customer registration?')
            ->action(function (User $record): void {
                $record->update(['status' => UserStatus::Rejected]);

                $sp = auth()->user();
                $brand = $sp?->brand_name ?: $sp?->company_name ?: $sp?->name ?: 'Service Provider';

                Notification::make()
                    ->title('Account Registration Rejected')
                    ->body("Your account registration under {$brand} was not approved. Please contact support for assistance.")
                    ->danger()
                    ->sendToDatabase($record);

                Notification::make()
                    ->title('Customer Rejected')
                    ->body("{$record->name} has been marked as rejected.")
                    ->warning()
                    ->send();
            })
            ->visible(fn (?User $record = null): bool => $record !== null && $record->status !== UserStatus::Rejected);
    }

    private static function getBannedAction(): Action
    {
        return Action::make('ban')
            ->icon(Tabler::UserX)
            ->label('Ban / Suspend')
            ->color('danger')
            ->requiresConfirmation()
            ->modalDescription('Are you sure you want to suspend/ban this customer account?')
            ->action(function (User $record): void {
                $record->update(['status' => UserStatus::Banned]);

                Notification::make()
                    ->title('Customer Suspended')
                    ->body("{$record->name} has been banned/suspended.")
                    ->danger()
                    ->send();
            })
            ->visible(fn (?User $record = null): bool => $record !== null && $record->status !== UserStatus::Banned);
    }
}
