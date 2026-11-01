<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Support\Pages;

use App\Filament\Admin\Resources\Support\SupportTicketResource;
use Filament\Resources\Pages\ListRecords;

final class ListSupportTickets extends ListRecords
{
    protected static string $resource = SupportTicketResource::class;
}
