<?php

declare(strict_types=1);

namespace App\Console\Commands\FreeSwitch;

use App\Models\Gateway;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('gateways:sync')]
#[Description('Sync all enabled SIP gateways to SoftSWITCH and verify registration/online status')]
final class SyncGateways extends Command
{
    public function handle(): int
    {
        $this->info('Starting SIP Gateways synchronization to telecom voice engine...');

        $gateways = Gateway::where('enabled', true)->get();
        if ($gateways->isEmpty()) {
            $this->warn('No enabled gateways found in database.');

            return Command::SUCCESS;
        }

        foreach ($gateways as $gateway) {
            $this->line("Syncing Gateway: [{$gateway->name}] ({$gateway->proxy})...");
            $gateway->syncToFreeSwitch();

            // Allow 1 second for SIP registration handshake
            sleep(1);

            $status = $gateway->checkOnlineStatus(true);
            $regState = $status['state'] ?? ($status['status'] ?? 'UNKNOWN');
            $isOnline = $status['is_online'] ?? false;

            if ($isOnline) {
                $this->info(" -> [{$gateway->name}]: ONLINE / {$regState}");
            } else {
                $this->error(" -> [{$gateway->name}]: OFFLINE / {$regState}");
            }
        }

        $this->info('Gateways synchronization completed successfully.');

        return Command::SUCCESS;
    }
}
