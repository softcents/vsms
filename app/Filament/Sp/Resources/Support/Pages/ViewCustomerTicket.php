<?php

declare(strict_types=1);

namespace App\Filament\Sp\Resources\Support\Pages;

use App\Filament\Concerns\InteractsWithTicketThread;
use App\Filament\Sp\Resources\Support\CustomerTicketResource;
use App\Models\SupportTicket;
use Filament\Resources\Pages\ViewRecord;

final class ViewCustomerTicket extends ViewRecord
{
    use InteractsWithTicketThread;

    protected static string $resource = CustomerTicketResource::class;

    protected string $view = 'filament.support.ticket-view';

    public function mount(int|string $record): void
    {
        parent::mount($record);
        $this->mountInteractsWithTicketThread();
    }

    public function getViewData(): array
    {
        /** @var SupportTicket $ticket */
        $ticket = $this->getRecord();
        $ticket->loadMissing(['user', 'assignedTo', 'messages.user']);

        return [
            'ticket' => $ticket,
        ];
    }
}
