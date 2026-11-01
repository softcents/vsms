<?php

declare(strict_types=1);

namespace App\Filament\User\Resources\Calling\Callers\Pages;

use App\Filament\User\Resources\Calling\Callers\CallerResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use LaraZeus\Tabler\Tabler;

final class ListCallers extends ListRecords
{
    protected static string $resource = CallerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Add Caller ID')
                ->icon(Tabler::Plus),
        ];
    }
}
