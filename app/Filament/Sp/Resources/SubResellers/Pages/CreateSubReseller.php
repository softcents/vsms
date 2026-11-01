<?php

declare(strict_types=1);

namespace App\Filament\Sp\Resources\SubResellers\Pages;

use App\Enums\UserStatus;
use App\Enums\UserType;
use App\Filament\Sp\Resources\SubResellers\SubResellerResource;
use Filament\Resources\Pages\CreateRecord;

final class CreateSubReseller extends CreateRecord
{
    protected static string $resource = SubResellerResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['parent_id'] = auth()->id();
        $data['type'] = UserType::Ssp;
        $data['status'] = $data['status'] ?? UserStatus::Approved;

        return $data;
    }
}
