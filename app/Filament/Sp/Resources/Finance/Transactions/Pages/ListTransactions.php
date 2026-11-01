<?php

declare(strict_types=1);

namespace App\Filament\Sp\Resources\Finance\Transactions\Pages;

use App\Filament\Sp\Resources\Finance\Transactions\TransactionResource;
use Filament\Resources\Pages\ListRecords;

final class ListTransactions extends ListRecords
{
    protected static string $resource = TransactionResource::class;
}
