<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Telephony\Extensions\Pages;

use App\Filament\Admin\Resources\Telephony\Extensions\ExtensionResource;
use App\Models\User;
use Filament\Resources\Pages\CreateRecord;

final class CreateExtension extends CreateRecord
{
    protected static string $resource = ExtensionResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (empty($data['sip_domain']) && !empty($data['user_id'])) {
            $user = User::find($data['user_id']);
            $data['sip_domain'] = $user?->custom_domain
                ?: ($user?->username ? $user->username . '-voicesms.whiteinfobd.com' : 'voicesms.whiteinfobd.com');
        }

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
