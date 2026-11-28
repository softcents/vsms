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
        $data['name'] = mb_strtolower(mb_trim((string) ($data['name'] ?? '')));
        $data['from_user'] = mb_trim((string) ($data['from_user'] ?? ''));

        return $data;
    }

    protected function afterCreate(): void
    {
        /** @var \App\Models\Gateway $gateway */
        $gateway = $this->record;
        $user = auth()->user();

        // 1. Immediately push XML, register with SoftSWITCH, and wait for confirmation
        $gateway->syncToFreeSwitch();

        if ($user && ! empty($gateway->from_user)) {
            $callerNumber = mb_trim((string) $gateway->from_user);
            $caller = \App\Models\Caller::where('caller_number', $callerNumber)->first();

            if ($caller) {
                $caller->update([
                    'trunk_name' => $gateway->name,
                    'is_online' => true,
                    'enabled' => true,
                ]);
            } else {
                $caller = \App\Models\Caller::create([
                    'caller_number' => $callerNumber,
                    'trunk_name' => $gateway->name,
                    'server_id' => \App\Models\Server::first()?->id ?? 69,
                    'caller_name' => $user->brand_name ?: $user->company_name ?: $user->name,
                    'is_online' => true,
                    'enabled' => true,
                    'max_concurrency' => 1,
                ]);
            }

            $syncIds = array_filter([$user->id, $user->parent_id]);
            $caller->users()->syncWithoutDetaching($syncIds);
        }
    }
}
