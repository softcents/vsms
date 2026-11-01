<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\ServiceProviders\Pages;

use App\Filament\Admin\Resources\ServiceProviders\SpResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

final class ViewSp extends ViewRecord
{
    protected static string $resource = SpResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
