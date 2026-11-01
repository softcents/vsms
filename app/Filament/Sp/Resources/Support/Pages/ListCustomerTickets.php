<?php

declare(strict_types=1);

namespace App\Filament\Sp\Resources\Support\Pages;

use App\Filament\Sp\Resources\Support\CustomerTicketResource;
use Filament\Resources\Pages\ListRecords;

final class ListCustomerTickets extends ListRecords
{
    protected static string $resource = CustomerTicketResource::class;
}
