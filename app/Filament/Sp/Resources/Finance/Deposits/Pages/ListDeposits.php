<?php

declare(strict_types=1);

namespace App\Filament\Sp\Resources\Finance\Deposits\Pages;

use App\Filament\Sp\Resources\Finance\Deposits\DepositResource;
use App\Filament\User\Resources\Finance\Deposits\Actions\DepositAction;
use Filament\Resources\Pages\ListRecords;

final class ListDeposits extends ListRecords
{
    protected static string $resource = DepositResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DepositAction::make()->label('Top Up Wallet (PipraPay)'),
        ];
    }
}
