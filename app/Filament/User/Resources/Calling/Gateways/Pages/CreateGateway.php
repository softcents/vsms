<?php

declare(strict_types=1);

namespace App\Filament\User\Resources\Calling\Gateways\Pages;

use App\Filament\User\Resources\Calling\Gateways\GatewayResource;
use Filament\Resources\Pages\CreateRecord;

final class CreateGateway extends CreateRecord
{
    protected static string $resource = GatewayResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['user_id'] = auth()->id();

        return $data;
    }

    protected function afterCreate(): void
    {
        /** @var \App\Models\Gateway $gateway */
        $gateway = $this->record;
        $user = auth()->user();

        if ($user && ! empty($gateway->from_user)) {
            $caller = \App\Models\Caller::firstOrCreate(
                [
                    'caller_number' => trim((string) $gateway->from_user),
                    'trunk_name' => $gateway->name,
                ],
                [
                    'server_id' => \App\Models\Server::first()?->id ?? 69,
                    'caller_name' => $user->brand_name ?: $user->company_name ?: $user->name,
                    'is_online' => true,
                    'enabled' => true,
                    'max_concurrency' => 10,
                ]
            );

            $caller->users()->syncWithoutDetaching([$user->id]);
        }
    }
}
