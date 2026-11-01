<?php

declare(strict_types=1);

namespace App\Filament\Sp\Resources\Calling\Calls\Pages;

use App\Filament\Sp\Resources\Calling\Calls\CallResource;
use Filament\Resources\Pages\ListRecords;

final class ListCalls extends ListRecords
{
    protected static string $resource = CallResource::class;
}
