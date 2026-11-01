<?php

declare(strict_types=1);

namespace App\Filament\User\Resources\Support\Pages;

use App\Filament\User\Resources\Support\NoticeResource;
use Filament\Resources\Pages\ListRecords;

final class ListNotices extends ListRecords
{
    protected static string $resource = NoticeResource::class;
}
