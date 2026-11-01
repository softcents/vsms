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
final class SipAccount extends Model
{
    use HasFactory;

    protected $casts = [
        'enabled' => 'boolean',
        'max_concurrency' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function caller(): BelongsTo
    {
        return $this->belongsTo(Caller::class);
    }

    protected static function booted(): void
    {
        static::saving(function (self $sipAccount) {
            if (empty($sipAccount->sip_domain)) {
                $sipAccount->sip_domain = $sipAccount->resolveDomain();
            }
        });

        static::saved(function (self $sipAccount) {
            $sipAccount->syncToFreeSwitch();
        });

        static::deleted(function (self $sipAccount) {
            $sipAccount->removeFromFreeSwitch();
        });
    }

    /**
     * Resolve the SIP domain for this extension.
     */
    public function resolveDomain(): string
    {
        if (!empty($this->sip_domain)) {
            return $this->sip_domain;
        }

        $user = $this->user;
        if ($user) {
            if (!empty($user->custom_domain)) {
                return $user->custom_domain;
            }
            if ($user->parent_id) {
                $parent = User::find($user->parent_id);
                if ($parent && !empty($parent->custom_domain)) {
                    return $parent->custom_domain;
                }
            }
            if (!empty($user->username)) {
                return $user->username . '-voicesms.whiteinfobd.com';
            }
        }

        return 'voicesms.whiteinfobd.com';
    }

    /**
     * Generate FreeSWITCH XML Directory entry and reload FreeSWITCH
     */
    public function syncToFreeSwitch(): void
    {
        if (!$this->enabled) {
            $this->removeFromFreeSwitch();
            return;
        }

        try {
            $callerNum = $this->caller?->caller_number ?? '09600000000';
            $callerName = $this->caller?->caller_name ?? $this->sip_username;
            $username = escapeshellcmd($this->sip_username);
            $password = addslashes($this->sip_password);
            $context = escapeshellcmd($this->user_context ?: 'default');
            $accountcode = escapeshellcmd((string) $this->user_id);
            $domain = escapeshellcmd($this->resolveDomain());

            $xml = "<include>\n";
            $xml .= "  <user id=\"{$username}\">\n";
            $xml .= "    <params>\n";
            $xml .= "      <param name=\"password\" value=\"{$password}\"/>\n";
            $xml .= "      <param name=\"vm-password\" value=\"{$password}\"/>\n";
            $xml .= "    </params>\n";
            $xml .= "    <variables>\n";
            $xml .= "      <variable name=\"toll_allow\" value=\"domestic,international,local\"/>\n";
            $xml .= "      <variable name=\"accountcode\" value=\"{$accountcode}\"/>\n";
            $xml .= "      <variable name=\"user_context\" value=\"{$context}\"/>\n";
            $xml .= "      <variable name=\"effective_caller_id_name\" value=\"{$callerName}\"/>\n";
            $xml .= "      <variable name=\"effective_caller_id_number\" value=\"{$callerNum}\"/>\n";
            $xml .= "      <variable name=\"outbound_caller_id_name\" value=\"{$callerName}\"/>\n";
            $xml .= "      <variable name=\"outbound_caller_id_number\" value=\"{$callerNum}\"/>\n";
            if (!empty($this->forward_mobile)) {
                $fwd = escapeshellcmd(preg_replace('/[^0-9+]/', '', (string) $this->forward_mobile));
                $xml .= "      <variable name=\"forward_mobile\" value=\"{$fwd}\"/>\n";
                $xml .= "      <variable name=\"forward_on_offline\" value=\"true\"/>\n";
            }
            if (!empty($this->ip_whitelist)) {
                $xml .= "      <variable name=\"sip-force-contact\" value=\"NDLB-connectile-dysfunction\"/>\n";
            }
            $xml .= "    </variables>\n";
            $xml .= "  </user>\n";
            $xml .= "</include>\n";

            $domainXml = "<include>\n";
            $domainXml .= "  <domain name=\"{$domain}\">\n";
            $domainXml .= "    <params>\n";
            $domainXml .= "      <param name=\"dial-string\" value=\"{^^:sip_invite_domain=\${dialed_domain}:presence_id=\${dialed_user}@\${dialed_domain}}\${sofia_contact(*/\${dialed_user}@\${dialed_domain})}\"/>\n";
            $domainXml .= "    </params>\n";
            $domainXml .= "    <variables>\n";
            $domainXml .= "      <variable name=\"record_stereo\" value=\"true\"/>\n";
            $domainXml .= "      <variable name=\"default_gateway\" value=\"\$\${default_provider}\"/>\n";
            $domainXml .= "    </variables>\n";
            $domainXml .= "    <groups>\n";
            $domainXml .= "      <group name=\"default\">\n";
            $domainXml .= "        <users>\n";
            $domainXml .= "          <X-PRE-PROCESS cmd=\"include\" data=\"{$domain}/*.xml\"/>\n";
            $domainXml .= "        </users>\n";
            $domainXml .= "      </group>\n";
            $domainXml .= "    </groups>\n";
            $domainXml .= "  </domain>\n";
            $domainXml .= "</include>\n";

            $script = "mkdir -p /etc/freeswitch/directory/{$domain}\n";
            $script .= "cat << 'EOF' > /etc/freeswitch/directory/{$domain}.xml\n{$domainXml}\nEOF\n";
            $script .= "cat << 'EOF' > /etc/freeswitch/directory/{$domain}/{$username}.xml\n{$xml}\nEOF\n";
            $script .= "mkdir -p /etc/freeswitch/directory/default\n";
            $script .= "cat << 'EOF' > /etc/freeswitch/directory/default/{$username}.xml\n{$xml}\nEOF\n";
            $script .= "fs_cli -x 'reloadxml'\n";

            $cmd = sprintf(
                'docker exec voice-pro-freeswitch sh -c %s',
                escapeshellarg($script)
            );

            Process::run($cmd);
        } catch (Throwable) {
            // Silently continue or log
        }
    }

    /**
     * Remove XML Directory entry from FreeSWITCH
     */
    public function removeFromFreeSwitch(): void
    {
        try {
            $username = escapeshellcmd($this->sip_username);
            $domain = escapeshellcmd($this->resolveDomain());

            $script = "rm -f /etc/freeswitch/directory/{$domain}/{$username}.xml /etc/freeswitch/directory/default/{$username}.xml && fs_cli -x 'reloadxml'\n";
            $cmd = sprintf(
                'docker exec voice-pro-freeswitch sh -c %s',
                escapeshellarg($script)
            );

            Process::run($cmd);
        } catch (Throwable) {
            // Silently continue or log
        }
    }
}
