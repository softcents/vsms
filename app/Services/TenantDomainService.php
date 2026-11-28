<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\UserType;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

final class TenantDomainService
{
    public const SERVER_IP = '138.252.125.207';

    public const PLATFORM_DOMAINS = [
        'vsms.softcents.com',
        'softcents.com',
        'voicesms.whiteinfobd.com',
        '138.252.124.48',
        '138.252.125.207',
        'vsms.ominaz.com',
        'vsms.esoftbd.net',
        '127.0.0.1',
        'localhost',
    ];

    /**
     * Get the currently active tenant reseller resolved for this request.
     */
    public static function current(): ?User
    {
        return app()->bound('tenant_reseller') ? app('tenant_reseller') : null;
    }

    /**
     * Check if a given host is a core platform / system domain.
     */
    public function isPlatformDomain(string $host): bool
    {
        $normalizedHost = mb_strtolower(mb_trim($host));

        // Strip port if present
        if (str_contains($normalizedHost, ':')) {
            $normalizedHost = explode(':', $normalizedHost)[0];
        }

        $appHost = mb_strtolower((string) parse_url((string) config('app.url'), PHP_URL_HOST));
        if ($normalizedHost === $appHost) {
            return true;
        }

        return in_array($normalizedHost, self::PLATFORM_DOMAINS, true);
    }

    /**
     * Resolve a reseller by incoming request host.
     */
    public function resolveByHost(string $host): ?User
    {
        $normalizedHost = mb_strtolower(mb_trim($host));

        if (str_contains($normalizedHost, ':')) {
            $normalizedHost = explode(':', $normalizedHost)[0];
        }

        if ($this->isPlatformDomain($normalizedHost)) {
            return null;
        }

        // Match SP / SSP user by custom_domain
        $reseller = User::whereIn('type', [UserType::Sp, UserType::Ssp])
            ->where('custom_domain', $normalizedHost)
            ->first();

        if ($reseller) {
            return $reseller;
        }

        // Match by username-vsms.softcents.com or username-voicesms.whiteinfobd.com pattern
        if (preg_match('/^([a-zA-Z0-9_\-]+)-(?:vsms\.softcents\.com|voicesms\.whiteinfobd\.com)$/i', $normalizedHost, $matches)) {
            $username = $matches[1];

            return User::whereIn('type', [UserType::Sp, UserType::Ssp])
                ->whereRaw('LOWER(username) = ?', [mb_strtolower($username)])
                ->first();
        }

        return null;
    }

    /**
     * Resolve a reseller by their User ID, Username/Slug, or Referral Code.
     */
    public function resolveByCode(string $code): ?User
    {
        $raw = mb_trim(urldecode($code));
        if (empty($raw)) {
            return null;
        }

        $upper = mb_strtoupper($raw);
        $cleanUsername = mb_strtolower(mb_ltrim($raw, '@'));
        $slug = \Illuminate\Support\Str::slug($raw);

        // 1. Direct match by username, ID, username-id suffix, referral_code, or case-insensitive name/brand_name
        $trailingId = preg_match('/-(\d+)$/', $raw, $matches) ? (int) $matches[1] : null;

        $direct = User::whereIn('type', [UserType::Sp, UserType::Ssp])
            ->where(function ($query) use ($raw, $upper, $cleanUsername, $slug, $trailingId): void {
                $query->whereRaw('LOWER(username) = ?', [$cleanUsername]);
                if (! empty($slug)) {
                    $query->orWhereRaw('LOWER(username) = ?', [$slug]);
                }
                if (ctype_digit($raw)) {
                    $query->orWhere('id', (int) $raw);
                } elseif ($trailingId) {
                    $query->orWhere('id', $trailingId);
                }
                $query->orWhere('referral_code', $upper)
                    ->orWhereRaw('LOWER(name) = ?', [mb_strtolower($raw)])
                    ->orWhereRaw('LOWER(brand_name) = ?', [mb_strtolower($raw)])
                    ->orWhereRaw('LOWER(company_name) = ?', [mb_strtolower($raw)]);
            })
            ->first();

        if ($direct) {
            return $direct;
        }

        // 2. Match by slugified name, brand_name, company_name, or email prefix
        if (! empty($slug)) {
            $sps = User::whereIn('type', [UserType::Sp, UserType::Ssp])->get();
            foreach ($sps as $sp) {
                $emailPrefix = explode('@', (string) $sp->email)[0] ?? '';
                if (
                    \Illuminate\Support\Str::slug((string) $sp->name) === $slug
                    || (! empty($sp->brand_name) && \Illuminate\Support\Str::slug((string) $sp->brand_name) === $slug)
                    || (! empty($sp->company_name) && \Illuminate\Support\Str::slug((string) $sp->company_name) === $slug)
                    || (! empty($emailPrefix) && \Illuminate\Support\Str::slug($emailPrefix) === $slug)
                ) {
                    return $sp;
                }
            }
        }

        return null;
    }

    /**
     * Verify DNS configuration for a given custom domain.
     * Checks both direct A/CNAME record and probe connectivity.
     *
     * @return array{verified: bool, ip: ?string, message: string}
     */
    public function verifyDomainDns(string $domain): array
    {
        $cleanDomain = mb_strtolower(mb_trim($domain));
        // Remove protocol or paths if passed
        $cleanDomain = preg_replace('#^https?://#', '', $cleanDomain);
        $cleanDomain = explode('/', $cleanDomain)[0];
        $cleanDomain = explode(':', $cleanDomain)[0];

        if (empty($cleanDomain) || $this->isPlatformDomain($cleanDomain)) {
            return [
                'verified' => false,
                'ip' => null,
                'message' => 'Please enter a valid custom domain/subdomain outside system default domains.',
            ];
        }

        $resolvedIp = null;
        $cnameTargets = [];

        // Check A records
        $aRecords = @dns_get_record($cleanDomain, DNS_A);
        if (is_array($aRecords) && count($aRecords) > 0) {
            $resolvedIp = $aRecords[0]['ip'] ?? null;
        }

        // Check CNAME records
        $cnameRecords = @dns_get_record($cleanDomain, DNS_CNAME);
        if (is_array($cnameRecords) && count($cnameRecords) > 0) {
            foreach ($cnameRecords as $rec) {
                if (isset($rec['target'])) {
                    $cnameTargets[] = mb_strtolower(mb_rtrim($rec['target'], '.'));
                }
            }
        }

        // Direct match with Server IP
        if ($resolvedIp === self::SERVER_IP) {
            return [
                'verified' => true,
                'ip' => $resolvedIp,
                'message' => 'DNS A record successfully verified pointing to '.self::SERVER_IP.'.',
            ];
        }

        // CNAME pointing to platform host
        if (in_array('vsms.softcents.com', $cnameTargets, true) || in_array('voicesms.whiteinfobd.com', $cnameTargets, true) || in_array('vsms.whiteinfobd.com', $cnameTargets, true)) {
            return [
                'verified' => true,
                'ip' => $resolvedIp,
                'message' => 'DNS CNAME record successfully verified pointing to vsms.softcents.com.',
            ];
        }

        // Probe via HTTP to see if this server receives the traffic (e.g. Cloudflare proxy)
        try {
            $response = Http::timeout(4)
                ->withHeaders(['X-Tenant-Check' => '1'])
                ->get("http://{$cleanDomain}/health");

            if ($response->successful()) {
                return [
                    'verified' => true,
                    'ip' => $resolvedIp ?: 'Proxied (Cloudflare/CDN)',
                    'message' => 'Traffic successfully reaches your Voice server through Cloudflare/CDN Proxy!',
                ];
            }
        } catch (Throwable $e) {
            Log::debug('Domain probe failed: '.$e->getMessage());
        }

        return [
            'verified' => false,
            'ip' => $resolvedIp,
            'message' => $resolvedIp
                ? "Domain currently points to IP ({$resolvedIp}), but expected ".self::SERVER_IP.' or CNAME vsms.softcents.com.'
                : 'Domain DNS records could not be resolved yet. Please ensure your A record or CNAME is added.',
        ];
    }
}
