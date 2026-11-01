<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\SupportTicket;
use App\Models\TicketMessage;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Notifications\Notification;

final class TicketNotificationService
{
    /**
     * Notify assigned recipient when a new ticket is opened.
     */
    public static function notifyTicketCreated(SupportTicket $ticket): void
    {
        $recipient = $ticket->assignedTo;
        if (! $recipient) {
            // If no specific assigned user, notify first admin
            $recipient = User::admin()->first();
        }

        if (! $recipient || $recipient->id === $ticket->user_id) {
            return;
        }

        $creatorName = $ticket->user?->name ?? 'User';
        $creatorType = $ticket->user?->isSp() ? 'Service Provider' : 'Customer';

        Notification::make()
            ->title("New Support Ticket: #{$ticket->ticket_number}")
            ->body("{$creatorName} ({$creatorType}) opened ticket: {$ticket->subject}")
            ->icon('tabler-headset')
            ->warning()
            ->actions([
                Action::make('view')
                    ->button()
                    ->label('View Ticket')
                    ->url(self::getTicketUrlForUser($recipient, $ticket)),
            ])
            ->sendToDatabase($recipient);
    }

    /**
     * Notify the other party when a new reply is posted.
     */
    public static function notifyReplyPosted(SupportTicket $ticket, TicketMessage $message): void
    {
        $sender = $message->user;
        if (! $sender) {
            return;
        }

        // Determine recipient: if sender is the ticket author, notify assigned recipient; otherwise notify author
        $recipient = ($sender->id === $ticket->user_id)
            ? ($ticket->assignedTo ?? User::admin()->first())
            : $ticket->user;

        if (! $recipient || $recipient->id === $sender->id) {
            return;
        }

        $senderRole = $sender->isAdmin() ? 'Super Admin' : ($sender->isSp() ? 'Service Provider' : 'Customer');

        Notification::make()
            ->title("New Reply on Ticket #{$ticket->ticket_number}")
            ->body("{$sender->name} ({$senderRole}): " . str($message->message)->limit(80))
            ->icon('tabler-message-check')
            ->info()
            ->actions([
                Action::make('view')
                    ->button()
                    ->label('Open Ticket')
                    ->url(self::getTicketUrlForUser($recipient, $ticket)),
            ])
            ->sendToDatabase($recipient);
    }

    private static function getTicketUrlForUser(User $user, SupportTicket $ticket): string
    {
        if ($user->isAdmin()) {
            return url("/admin/support-tickets/{$ticket->id}");
        }

        if ($user->isSp()) {
            if ($ticket->user_id === $user->id) {
                return url("/sp/admin-tickets/{$ticket->id}");
            }
            return url("/sp/customer-tickets/{$ticket->id}");
        }

        return url("/support-tickets/{$ticket->id}");
    }
}
