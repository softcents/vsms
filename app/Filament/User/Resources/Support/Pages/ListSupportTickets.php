<?php

declare(strict_types=1);

namespace App\Filament\User\Resources\Support\Pages;

use App\Filament\User\Resources\Support\SupportTicketResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

final class ListSupportTickets extends ListRecords
{
    protected static string $resource = SupportTicketResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Open New Ticket'),
        ];
    }
}
