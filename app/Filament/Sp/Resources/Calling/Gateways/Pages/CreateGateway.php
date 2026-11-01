<?php

declare(strict_types=1);

namespace App\Filament\Sp\Resources\Calling\Gateways\Pages;

use App\Filament\Sp\Resources\Calling\Gateways\GatewayResource;
use App\Models\Caller;
use App\Models\Gateway;
use App\Models\Server;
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
        /** @var Gateway $gateway */
        $gateway = $this->record;
        $user = auth()->user();

        if ($user && ! empty($gateway->from_user)) {
            $caller = Caller::firstOrCreate(
                [
                    'caller_number' => trim((string) $gateway->from_user),
                    'trunk_name' => $gateway->name,
                ],
                [
                    'server_id' => Server::first()?->id ?? 69,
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
