<?php

declare(strict_types=1);

namespace App\Filament\User\Resources\Calling\Extensions\Pages;

use App\Filament\User\Resources\Calling\Extensions\ExtensionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use LaraZeus\Tabler\Tabler;

final class ListExtensions extends ListRecords
{
    protected static string $resource = ExtensionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('New SIP Extension')
                ->icon(Tabler::Plus),
        ];
    }
}
