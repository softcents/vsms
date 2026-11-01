<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Support\Pages;

use App\Filament\Admin\Resources\Support\NoticeResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

final class CreateNotice extends CreateRecord
{
    protected static string $resource = NoticeResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        $data['creator_id'] = Auth::id();

        return parent::handleRecordCreation($data);
    }
}
