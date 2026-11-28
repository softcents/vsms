<?php

declare(strict_types=1);

namespace App\Filament\Sp\Pages;

use App\Filament\User\Resources\Finance\Deposits\Actions\DepositAction;
use Filament\Pages\Dashboard as BaseDashboard;

final class Dashboard extends BaseDashboard
{
    protected static ?string $title = 'SP Dashboard';

    protected function getHeaderActions(): array
    {
        return [
            DepositAction::make()
                ->label('Recharge Wallet')
                ->color('success'),
        ];
    }
}
