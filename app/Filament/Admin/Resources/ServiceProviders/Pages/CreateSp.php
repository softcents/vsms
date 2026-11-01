<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\ServiceProviders\Pages;

use App\Enums\UserStatus;
use App\Enums\UserType;
use App\Filament\Admin\Resources\ServiceProviders\SpResource;
use Filament\Resources\Pages\CreateRecord;

final class CreateSp extends CreateRecord
{
    protected static string $resource = SpResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['type'] = $data['type'] ?? UserType::Sp;
        $data['status'] = UserStatus::Approved;

        return $data;
    }
}
