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
        $data['name'] = mb_strtolower(mb_trim((string) ($data['name'] ?? '')));
        $data['from_user'] = mb_trim((string) ($data['from_user'] ?? ''));

        return $data;
    }

    protected function afterCreate(): void
    {
        /** @var Gateway $gateway */
        $gateway = $this->record;
        $user = auth()->user();

        // 1. Immediately push XML, register with SoftSWITCH, and wait for confirmation
        $gateway->syncToFreeSwitch();

        if ($user && ! empty($gateway->from_user)) {
            $callerNumber = mb_trim((string) $gateway->from_user);
            $caller = Caller::where('caller_number', $callerNumber)->first();

            if ($caller) {
                $caller->update([
                    'trunk_name' => $gateway->name,
                    'is_online' => true,
                    'enabled' => true,
                ]);
            } else {
                $caller = Caller::create([
                    'caller_number' => $callerNumber,
                    'trunk_name' => $gateway->name,
                    'server_id' => Server::first()?->id ?? 69,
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
