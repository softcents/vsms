<?php

declare(strict_types=1);

namespace App\Filament\Sp\Resources\Support\Pages;

use App\Filament\Sp\Resources\Support\NoticeResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

final class EditNotice extends EditRecord
{
    protected static string $resource = NoticeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
