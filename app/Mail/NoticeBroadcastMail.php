<?php

declare(strict_types=1);

namespace App\Mail;

use App\Models\Notice;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

final class NoticeBroadcastMail extends Mailable implements ShouldQueue
{
    use Queueable;
    use SerializesModels;

    public bool $deleteWhenMissingModels = true;

    public function __construct(
        public Notice $notice,
        public User $recipient
    ) {}

    public function envelope(): Envelope
    {
        $prefix = match ($this->notice->type) {
            'danger' => '[URGENT] ',
            'warning' => '[IMPORTANT] ',
            default => '[NOTICE] ',
        };

        return new Envelope(
            subject: $prefix.$this->notice->title,
        );
    }

    public function content(): Content
    {
        $creator = $this->notice->creator;
        $brandName = $creator?->brand_name ?: $creator?->company_name ?: $creator?->name ?: config('app.name');

        $loginUrl = url('/calling');
        if ($this->recipient->isSp()) {
            $loginUrl = url('/sp');
        } elseif ($this->recipient->isSsp()) {
            $loginUrl = url('/ssp');
        } elseif ($this->recipient->isAdmin()) {
            $loginUrl = url('/admin');
        }

        return new Content(
            view: 'emails.notice-broadcast',
            with: [
                'notice' => $this->notice,
                'recipient' => $this->recipient,
                'brandName' => $brandName,
                'loginUrl' => $loginUrl,
            ],
        );
    }
}
