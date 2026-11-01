<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Support\Pages;

use App\Filament\Admin\Resources\Support\NoticeResource;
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
