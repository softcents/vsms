<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\ServiceProviders\Pages;

use App\Filament\Admin\Resources\ServiceProviders\SpResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

final class EditSp extends EditRecord
{
    protected static string $resource = SpResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
