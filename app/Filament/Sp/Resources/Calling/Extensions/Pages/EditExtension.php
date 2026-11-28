<?php

declare(strict_types=1);

namespace App\Filament\Sp\Resources\Calling\Extensions\Pages;

use App\Filament\Sp\Resources\Calling\Extensions\ExtensionResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

final class EditExtension extends EditRecord
{
    protected static string $resource = ExtensionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
