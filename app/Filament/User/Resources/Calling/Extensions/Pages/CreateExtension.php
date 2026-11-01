<?php

declare(strict_types=1);

namespace App\Filament\User\Resources\Calling\Extensions\Pages;

use App\Filament\User\Resources\Calling\Extensions\ExtensionResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

final class CreateExtension extends CreateRecord
{
    protected static string $resource = ExtensionResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['user_id'] = Auth::id();
        $user = Auth::user();

        if (empty($data['sip_domain'])) {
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
