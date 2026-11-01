<?php

declare(strict_types=1);

namespace App\Filament\Sp\Resources\Support\Pages;

use App\Filament\Sp\Resources\Support\AdminTicketResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

final class ListAdminTickets extends ListRecords
{
    protected static string $resource = AdminTicketResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Open Ticket to Super Admin'),
        ];
    }
}
