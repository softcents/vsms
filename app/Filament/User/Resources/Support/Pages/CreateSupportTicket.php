<?php

declare(strict_types=1);

namespace App\Filament\User\Resources\Support\Pages;

use App\Filament\User\Resources\Support\SupportTicketResource;
use App\Models\SupportTicket;
use App\Models\User;
use App\Services\TicketNotificationService;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

final class CreateSupportTicket extends CreateRecord
{
    protected static string $resource = SupportTicketResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        $initialMessage = $data['initial_message'] ?? '';
        unset($data['initial_message']);

        $user = Auth::user();
        $data['user_id'] = $user->id;

        // Route to Reseller if user has parent_id; otherwise to Admin
        if ($user->parent_id) {
            $data['assigned_to_id'] = $user->parent_id;
        } else {
            $admin = User::admin()->first();
            $data['assigned_to_id'] = $admin?->id;
        }

        /** @var SupportTicket $ticket */
        $ticket = parent::handleRecordCreation($data);

        if (! empty($initialMessage)) {
            $ticket->messages()->create([
                'user_id' => $user->id,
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
