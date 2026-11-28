<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Process;
use Throwable;

#[Guarded(['id'])]
final class Gateway extends Model
{
    use HasFactory;

    protected $casts = [
        'port' => 'integer',
        'register' => 'boolean',
        'caller_id_in_from' => 'boolean',
        'enabled' => 'boolean',
        'is_online' => 'boolean',
        'expire_seconds' => 'integer',
        'retry_seconds' => 'integer',
        'ping' => 'integer',
        'last_checked_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Check live gateway status from FreeSWITCH
     */
    public function checkOnlineStatus(bool $force = false): array
    {
        if (! $this->enabled) {
            $this->updateQuietly([
                'is_online' => false,
                'last_status' => 'DISABLED',
                'ping_time' => null,
                'last_checked_at' => now(),
            ]);

            return ['is_online' => false, 'status' => 'DISABLED', 'state' => 'DISABLED', 'ping' => '0ms'];
        }

        try {
            $name = $this->name;
            $xmlStr = '';

            // 1. Direct FreeSWITCH ESL socket (fast, pure socket, zero process/shell overhead)
            $server = Server::first();
            if ($server) {
                $eslRes = $server->executeEslCommand("api sofia xmlstatus gateway {$name}");
                $xmlStr = $eslRes['output'] ?? '';
            }

            // 2. Fallback to Process if ESL socket not available
            if (empty($xmlStr) && function_exists('proc_open')) {
                $escapedName = escapeshellcmd($name);
                $xmlStr = Process::run("docker exec voice-pro-freeswitch fs_cli -x 'sofia xmlstatus gateway {$escapedName}'")->output();
            }

            if (empty(mb_trim($xmlStr)) || str_contains($xmlStr, 'Invalid Gateway') || str_contains($xmlStr, 'not found')) {
                $this->updateQuietly([
                    'is_online' => false,
                    'last_status' => 'NOT_FOUND',
                    'last_checked_at' => now(),
                ]);

                Caller::whereRaw('LOWER(trunk_name) = ?', [mb_strtolower((string) $this->name)])
                    ->orWhere('caller_number', (string) $this->from_user)
                    ->update([
                        'is_online' => false,
                        'last_synced_at' => now(),
                    ]);

                return ['is_online' => false, 'status' => 'DOWN', 'state' => 'NOT_FOUND', 'ping' => '0ms'];
            }

            $xml = @simplexml_load_string(mb_trim($xmlStr));
            if (! $xml) {
                return ['is_online' => false, 'status' => 'ERROR', 'state' => 'XML_PARSE_ERROR', 'ping' => '0ms'];
            }

            $status = mb_strtoupper(mb_trim((string) $xml->status));
            $state = mb_strtoupper(mb_trim((string) $xml->state));
            $ping = (string) $xml->pingtime;

            // Check online state based on trunk type:
            $shouldRegister = $this->register ?? (! empty($this->username) && ! empty($this->password));
            if ($shouldRegister) {
                // Registration trunk: online only when authenticated and registered
                $isOnline = ($status === 'UP') && ($state === 'REGED');
                $humanState = $isOnline
                    ? 'Registered'
                    : ($state === 'FAIL_WAIT' ? 'Auth Failed / Offline' : ($state ?: 'Offline'));
            } else {
                // IP Peering / Non-registration trunk: ready for outbound call auth
                $isOnline = ($status === 'UP');
                $humanState = $isOnline ? 'Ready' : ($state ?: $status);
            }

            $displayPing = ($ping !== '' && $ping !== '0.00') ? "{$ping}ms" : 'Active';

            $this->updateQuietly([
                'is_online' => $isOnline,
                'last_status' => $humanState,
                'ping_time' => $displayPing,
                'last_checked_at' => now(),
            ]);

            Caller::whereRaw('LOWER(trunk_name) = ?', [mb_strtolower((string) $this->name)])
                ->orWhere('caller_number', (string) $this->from_user)
                ->update([
                    'is_online' => $isOnline,
                    'last_synced_at' => now(),
                ]);

            return [
                'is_online' => $isOnline,
                'status' => $status,
                'state' => $humanState,
                'ping' => $displayPing,
            ];
        } catch (Throwable $e) {
            return [
                'is_online' => false,
                'status' => 'ERROR',
                'state' => $e->getMessage(),
                'ping' => '0ms',
            ];
        }
    }

    /**
     * Get diagnostic logs explaining why this gateway is offline or its connection state
     */
    public function getOfflineReasonAndLogs(): array
    {
        $name = $this->name;
        $server = Server::first();

        // 1. Fetch raw gateway status via ESL socket
        $rawStatus = '';
        if ($server) {
            $eslStatus = $server->executeEslCommand("api sofia status gateway {$name}");
            $rawStatus = mb_trim($eslStatus['output'] ?? '');
        }

        // 2. Fetch logs from FreeSWITCH
        $rawLogs = '';
        try {
            $escapedName = escapeshellcmd($name);
            $logOutput = Process::run("docker exec voice-pro-freeswitch grep -i '{$escapedName}' /var/log/freeswitch/freeswitch.log | tail -n 35")->output();
            $rawLogs = mb_trim($logOutput);
        } catch (Throwable) {
            // fallback
        }

        // Determine Human-Readable Reason
        $reason = 'Gateway is operational and healthy.';
        $color = 'success';

        if (! $this->enabled) {
            $reason = 'Gateway is currently DISABLED in settings.';
            $color = 'gray';
        } elseif (str_contains($rawStatus, 'Invalid Gateway!') || (empty($rawStatus) && empty($rawLogs))) {
            $reason = 'Gateway configuration is not loaded. Click "Ping / Test" to reload it.';
            $color = 'warning';
        } elseif (
            str_contains($rawLogs, 'Forbidden [403]') ||
            str_contains($rawLogs, 'code 403') ||
            str_contains($rawLogs, '401 Unauthorized') ||
            str_contains($rawStatus, 'FAIL_WAIT')
        ) {
            $reason = 'SIP Error 403 / 401 (Authentication Failed / Forbidden): The carrier switch rejected registration credentials. Verify your SIP Username, Password, and Realm, or check if this server IP ('.(request()->server('SERVER_ADDR') ?? '138.252.124.48').') is whitelisted by your provider.';
            $color = 'danger';
        } elseif (
            str_contains($rawLogs, 'code 503') ||
            str_contains($rawLogs, '503 Service Unavailable') ||
            (str_contains($rawStatus, 'DOWN') && ! $this->register)
        ) {
            $reason = 'SIP Error 503 (Service Unavailable / Unreachable): The carrier proxy IP ['.$this->proxy.':'.$this->port.'] is unreachable or refused SIP OPTIONS ping. Check if carrier IP is up and port '.$this->port.' is open.';
            $color = 'danger';
        } elseif (
            str_contains($rawLogs, 'code 408') ||
            str_contains($rawLogs, 'timeout') ||
            str_contains($rawLogs, 'Timeout')
        ) {
            $reason = 'SIP Error 408 (Request Timeout): Carrier server did not respond within the timeout period.';
            $color = 'danger';
        } elseif (str_contains($rawLogs, 'code 404') || str_contains($rawLogs, '404 Not Found')) {
            $reason = 'SIP Error 404 (Not Found): User or Realm not found at carrier switch.';
            $color = 'warning';
        } elseif (str_contains($rawStatus, 'DOWN') || str_contains($rawStatus, 'UNREGED')) {
            $reason = 'Trunk is DOWN. Keepalive ping failed or carrier is not responding.';
            $color = 'danger';
        }

        return [
            'reason' => $reason,
            'color' => $color,
            'logs' => $rawLogs ?: 'No recent error logs recorded for this gateway.',
            'status_dump' => $rawStatus ?: 'Gateway not active.',
        ];
    }

    /**
     * Generate FreeSWITCH XML Gateway file and rescan external profile
     */
    public function syncToFreeSwitch(): void
    {
        if (! $this->enabled) {
            $this->removeFromFreeSwitch();

            return;
        }

        try {
            $name = escapeshellcmd($this->name);
            $proxyVal = escapeshellcmd($this->proxy);
            if ($this->port && $this->port !== 5060) {
                $proxyVal .= ':'.$this->port;
            }

            $username = addslashes($this->username ?? '');
            $password = addslashes($this->password ?? '');
            $realm = addslashes($this->realm ?: $this->proxy);
            $fromDomain = addslashes($this->from_domain ?: $realm);
            $shouldRegister = $this->register ?? (! empty($username) && ! empty($password));
            $isRegister = $shouldRegister ? 'true' : 'false';
            $transport = escapeshellcmd($this->register_transport ?: 'udp');
            $expireSec = (int) ($this->expire_seconds ?: 3600);
            $retrySec = (int) ($this->retry_seconds ?: 30);
            $pingSec = (int) ($this->ping ?: 25);

            $xml = "<include>\n";
            $xml .= "  <gateway name=\"{$name}\">\n";
            $xml .= "    <param name=\"proxy\" value=\"{$proxyVal}\"/>\n";
            $xml .= "    <param name=\"register\" value=\"{$isRegister}\"/>\n";
            if (! empty($username)) {
                $xml .= "    <param name=\"username\" value=\"{$username}\"/>\n";
            }
            if (! empty($password)) {
                $xml .= "    <param name=\"password\" value=\"{$password}\"/>\n";
            }
            if (! empty($realm)) {
                $xml .= "    <param name=\"realm\" value=\"{$realm}\"/>\n";
            }

            if ($shouldRegister) {
                // For SIP Registration trunks: extension & from-user MUST be the SIP auth username (e.g. 999)
                // so FreeSWITCH registers with the carrier PBX as the actual extension, NOT the phone number.
                $xml .= "    <param name=\"from-user\" value=\"{$username}\"/>\n";
                $xml .= "    <param name=\"extension\" value=\"{$username}\"/>\n";
            } else {
                // For IP-to-IP peering trunks: caller ID number is sent directly in from-user
                $fromUser = addslashes($this->from_user ?: $this->username ?: '');
                if (! empty($fromUser)) {
                    $xml .= "    <param name=\"from-user\" value=\"{$fromUser}\"/>\n";
                }
            }

            if (! empty($fromDomain)) {
                $xml .= "    <param name=\"from-domain\" value=\"{$fromDomain}\"/>\n";
            }
            $xml .= "    <param name=\"register-transport\" value=\"{$transport}\"/>\n";
            $xml .= "    <param name=\"expire-seconds\" value=\"{$expireSec}\"/>\n";
            $xml .= "    <param name=\"retry-seconds\" value=\"{$retrySec}\"/>\n";
            if (! empty($this->ping) && (int) $this->ping > 0) {
                $xml .= "    <param name=\"ping\" value=\"{$this->ping}\"/>\n";
            }
            $xml .= "    <param name=\"codec-prefs\" value=\"PCMA,PCMU\"/>\n";
            $xml .= "    <param name=\"disable-video\" value=\"true\"/>\n";
            $xml .= "  </gateway>\n";
            $xml .= "</include>\n";

            $cmd = sprintf(
                'docker exec voice-pro-freeswitch sh -c %s',
                escapeshellarg("cat << 'EOF' > /etc/freeswitch/sip_profiles/external/{$name}.xml\n{$xml}\nEOF\nfs_cli -x 'sofia profile external killgw {$name}'\nfs_cli -x 'sofia profile external rescan'\nfs_cli -x 'sofia profile external register {$name}'")
            );

            Process::run($cmd);
            for ($attempt = 0; $attempt < 3; $attempt++) {
                sleep(1);
                $res = $this->checkOnlineStatus(true);
                if (! empty($res['is_online'])) {
                    break;
                }
            }
        } catch (Throwable) {
            // Silently continue or log
        }
    }

    /**
     * Delete Gateway XML and rescan external profile
     */
    public function removeFromFreeSwitch(): void
    {
        try {
            $name = escapeshellcmd($this->name);
            $cmd = sprintf(
                'docker exec voice-pro-freeswitch sh -c %s',
                escapeshellarg("rm -f /etc/freeswitch/sip_profiles/external/{$name}.xml && fs_cli -x 'sofia profile external killgw {$name}' && fs_cli -x 'sofia profile external rescan'")
            );

            Process::run($cmd);
        } catch (Throwable) {
            // Silently continue or log
        }
    }

    /**
     * Raw status string
     */
    public function getLiveStatus(): string
    {
        try {
            $name = escapeshellcmd($this->name);
            $output = Process::run("sudo docker exec voice-pro-freeswitch fs_cli -x 'sofia status gateway {$name}'")->output();

            if (empty(mb_trim($output))) {
                return 'UNKNOWN';
            }

            return mb_trim($output);
        } catch (Throwable $e) {
            return 'ERROR: '.$e->getMessage();
        }
    }

    protected static function booted(): void
    {
        self::saved(function (self $gateway) {
            $gateway->syncToFreeSwitch();
        });

        self::deleted(function (self $gateway) {
            $gateway->removeFromFreeSwitch();
        });
    }
}
