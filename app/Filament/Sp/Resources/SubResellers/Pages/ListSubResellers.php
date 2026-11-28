<?php

declare(strict_types=1);

namespace App\Filament\Sp\Resources\SubResellers\Pages;

use App\Filament\Sp\Resources\SubResellers\SubResellerResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

final class ListSubResellers extends ListRecords
{
    protected static string $resource = SubResellerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('New Sub-Reseller (SP)'),
        ];
    }
}
