<?php

declare(strict_types=1);

namespace App\Filament\User\Resources\Support\Pages;

use App\Filament\User\Resources\Support\NoticeResource;
use Filament\Resources\Pages\ViewRecord;

final class ViewNotice extends ViewRecord
{
    protected static string $resource = NoticeResource::class;
}
