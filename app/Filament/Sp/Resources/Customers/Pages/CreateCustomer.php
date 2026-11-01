<?php

declare(strict_types=1);

namespace App\Filament\Sp\Resources\Customers\Pages;

use App\Enums\UserStatus;
use App\Enums\UserType;
use App\Filament\Sp\Resources\Customers\CustomerResource;
use Filament\Resources\Pages\CreateRecord;

final class CreateCustomer extends CreateRecord
{
    protected static string $resource = CustomerResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['parent_id'] = auth()->id();
        $data['type'] = $data['type'] ?? UserType::User;
        $data['status'] = $data['status'] ?? UserStatus::Approved;

        return $data;
    }
}
