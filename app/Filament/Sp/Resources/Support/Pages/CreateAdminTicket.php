<?php

declare(strict_types=1);

namespace App\Filament\Sp\Resources\Support\Pages;

use App\Filament\Sp\Resources\Support\AdminTicketResource;
use App\Models\SupportTicket;
use App\Models\User;
use App\Services\TicketNotificationService;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

final class CreateAdminTicket extends CreateRecord
{
    protected static string $resource = AdminTicketResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        $initialMessage = $data['initial_message'] ?? '';
        unset($data['initial_message']);

        $data['user_id'] = Auth::id();
        $admin = User::admin()->first();
        $data['assigned_to_id'] = $admin?->id;

        /** @var SupportTicket $ticket */
        $ticket = parent::handleRecordCreation($data);

        if (! empty($initialMessage)) {
            $ticket->messages()->create([
                'user_id' => Auth::id(),
                'message' => $initialMessage,
            ]);
        }

        TicketNotificationService::notifyTicketCreated($ticket);

        return $ticket;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('view', ['record' => $this->getRecord()]);
    }
}
