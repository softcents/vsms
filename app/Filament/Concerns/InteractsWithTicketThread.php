<?php

declare(strict_types=1);

namespace App\Filament\Concerns;

use App\Enums\TicketStatus;
use App\Models\SupportTicket;
use App\Services\TicketNotificationService;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;

trait InteractsWithTicketThread
{
    public string $reply_message = '';

    public string $reply_status = 'answered';

    public function mountInteractsWithTicketThread(): void
    {
        if (Auth::user()?->isUser()) {
            $this->reply_status = 'open';
        }
    }

    public function sendReply(): void
    {
        $this->validate([
            'reply_message' => ['required', 'string', 'min:2', 'max:5000'],
        ]);

        /** @var SupportTicket $ticket */
        $ticket = $this->getRecord();

        $msg = $ticket->messages()->create([
            'user_id' => Auth::id(),
            'message' => trim($this->reply_message),
        ]);

        $newStatus = Auth::user()?->isUser() ? 'open' : $this->reply_status;

        $ticket->update([
            'status' => $newStatus,
            'last_reply_at' => now(),
        ]);

        TicketNotificationService::notifyReplyPosted($ticket, $msg);

        $this->reply_message = '';

        Notification::make()
            ->title('Response Submitted')
            ->body('Your message has been posted and delivered.')
            ->success()
            ->send();
    }

    public function updateStatus(string $status): void
    {
        /** @var SupportTicket $ticket */
        $ticket = $this->getRecord();

        $validStatuses = array_map(fn (TicketStatus $s) => $s->value, TicketStatus::cases());
        if (! in_array($status, $validStatuses, true)) {
            return;
        }

        $ticket->update(['status' => $status]);

        Notification::make()
            ->title('Status Updated')
            ->body("Ticket status changed to: " . ucfirst(str_replace('_', ' ', $status)))
            ->success()
            ->send();
    }

    public function getStatusBadgeClass(string $status): string
    {
        return match ($status) {
            'open' => 'bg-amber-50 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300 border border-amber-200 dark:border-amber-800',
            'in_progress' => 'bg-blue-50 text-blue-700 dark:bg-blue-950/60 dark:text-blue-300 border border-blue-200 dark:border-blue-800',
            'answered' => 'bg-indigo-50 text-indigo-700 dark:bg-indigo-950/60 dark:text-indigo-300 border border-indigo-200 dark:border-indigo-800',
            'resolved' => 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800',
            'closed' => 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300 border border-gray-200 dark:border-gray-700',
            default => 'bg-gray-100 text-gray-600',
        };
    }

    public function getPriorityBadgeClass(string $priority): string
    {
        return match ($priority) {
            'urgent' => 'bg-rose-50 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300 border border-rose-200 dark:border-rose-800',
            'high' => 'bg-amber-50 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300 border border-amber-200 dark:border-amber-800',
            'medium' => 'bg-blue-50 text-blue-700 dark:bg-blue-950/60 dark:text-blue-300 border border-blue-200 dark:border-blue-800',
            'low' => 'bg-gray-50 text-gray-700 dark:bg-gray-800 dark:text-gray-300 border border-gray-200 dark:border-gray-700',
            default => 'bg-gray-50 text-gray-600',
        };
    }
}
