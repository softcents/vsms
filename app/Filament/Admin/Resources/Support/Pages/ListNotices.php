<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Support\Pages;

use App\Filament\Admin\Resources\Support\NoticeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

final class ListNotices extends ListRecords
{
    protected static string $resource = NoticeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Publish New Notice'),
        ];
    }
}
