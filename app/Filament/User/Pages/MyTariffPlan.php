<?php

declare(strict_types=1);

namespace App\Filament\User\Pages;

use App\Enums\UserNavigationGroup;
use App\Models\TariffPlan;
use BackedEnum;
use Filament\Pages\Page;
use LaraZeus\Tabler\Tabler;
use UnitEnum;

final class MyTariffPlan extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Tabler::ReceiptTax;

    protected static string|UnitEnum|null $navigationGroup = UserNavigationGroup::Finance;

    protected static ?string $navigationLabel = 'My Tariff Rates';

    protected static ?int $navigationSort = 3;

    protected static ?string $title = 'My Tariff Plan & Rates';

    protected static ?string $slug = 'settings/tariffs';

    protected string $view = 'filament.user.pages.my-tariff-plan';

    public function getViewData(): array
    {
        $user = auth()->user();
        if ($user) {
            $user->loadMissing('tariffPlan');
        }

        $plan = $user?->tariffPlan ?: TariffPlan::where('is_default', true)->first();

        $pulseDuration = (int) ($plan?->pulse_duration ?? $user?->pulse_duration ?? 10);
        $sellingRate = (float) ($plan?->selling_rate ?? $user?->pulse_rate ?? 0.25);
        $balance = (float) ($user?->balance ?? 0.0);

        $perMinuteRate = $pulseDuration > 0 ? round((60 / $pulseDuration) * $sellingRate, 2) : 0.0;
        $availablePulses = $sellingRate > 0 ? (int) floor($balance / $sellingRate) : 0;
        $availableMinutes = $pulseDuration > 0 ? (int) floor(($availablePulses * $pulseDuration) / 60) : 0;

        return [
            'user' => $user,
            'planName' => $plan?->name ?? 'Standard Voice Plan',
            'planDescription' => $plan?->description ?? 'Standard pulse billing plan for voice broadcast campaigns and OTP calls.',
            'pulseDuration' => $pulseDuration,
            'sellingRate' => $sellingRate,
            'perMinuteRate' => $perMinuteRate,
            'balance' => $balance,
            'availablePulses' => $availablePulses,
            'availableMinutes' => $availableMinutes,
        ];
    }
}
