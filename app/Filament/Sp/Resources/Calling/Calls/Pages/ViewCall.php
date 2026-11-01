<?php

declare(strict_types=1);

namespace App\Filament\Sp\Resources\Calling\Calls\Pages;

use App\Filament\Sp\Resources\Calling\Calls\CallResource;
use Filament\Resources\Pages\ViewRecord;

final class ViewCall extends ViewRecord
{
    protected static string $resource = CallResource::class;
}
