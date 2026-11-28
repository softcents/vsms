<?php

declare(strict_types=1);

namespace App\Filament\Sp\Resources\Support\Pages;

use App\Filament\Sp\Resources\Support\NoticeResource;
use App\Models\Notice;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

final class CreateNotice extends CreateRecord
{
    protected static string $resource = NoticeResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        $sendEmail = (bool) ($data['send_email'] ?? true);
        $sendInApp = (bool) ($data['send_in_app'] ?? true);

        unset($data['send_email'], $data['send_in_app']);

        $data['creator_id'] = Auth::id();
        $data['target_audience'] = $data['target_audience'] ?? 'my_customers';

        /** @var Notice $notice */
        $notice = parent::handleRecordCreation($data);

        $count = $notice->broadcastNotifications($sendEmail, $sendInApp);

        Notification::make()
            ->title('Notice Broadcasted to Your Clients!')
            ->body("Delivered to {$count} client accounts via in-app alerts and email.")
            ->success()
            ->send();

        return $notice;
    }
}
