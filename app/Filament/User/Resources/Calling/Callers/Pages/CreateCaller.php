<?php

declare(strict_types=1);

namespace App\Filament\User\Resources\Calling\Callers\Pages;

use App\Filament\User\Resources\Calling\Callers\CallerResource;
use App\Models\Caller;
use App\Models\Server;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

final class CreateCaller extends CreateRecord
{
    protected static string $resource = CallerResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        $data['server_id'] = Server::first()?->id ?? 69;
        $data['is_online'] = true;
        $data['enabled'] = $data['enabled'] ?? true;

        /** @var Caller $record */
        $record = parent::handleRecordCreation($data);

        // Associate Caller with the authenticated user
        if (auth()->check()) {
            $record->users()->syncWithoutDetaching([auth()->id()]);
        }

        return $record;
    }
}
