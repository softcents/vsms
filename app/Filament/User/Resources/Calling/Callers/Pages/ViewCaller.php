<?php

declare(strict_types=1);

namespace App\Filament\User\Resources\Calling\Callers\Pages;

use App\Filament\User\Resources\Calling\Callers\CallerResource;
use Filament\Resources\Pages\ViewRecord;

final class ViewCaller extends ViewRecord
{
    protected static string $resource = CallerResource::class;
}
