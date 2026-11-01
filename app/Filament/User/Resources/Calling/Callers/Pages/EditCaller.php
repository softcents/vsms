<?php

declare(strict_types=1);

namespace App\Filament\User\Resources\Calling\Callers\Pages;

use App\Filament\User\Resources\Calling\Callers\CallerResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

final class EditCaller extends EditRecord
{
    protected static string $resource = CallerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
