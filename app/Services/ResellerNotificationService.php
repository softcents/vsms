<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

final class ResellerNotificationService
{
    /**
     * Resolve the Reseller (SP) from explicit user, tenant_reseller container binding, or parent_id.
     */
    public function resolveReseller(?User $user = null): ?User
    {
        if ($user) {
            if ($user->isSp()) {
                return $user;
            }
            if (! empty($user->parent_id)) {
                $parent = User::find($user->parent_id);
                if ($parent && $parent->isSp()) {
                    return $parent;
                }
            }
        }

        if (app()->bound('tenant_reseller')) {
            $tenant = app('tenant_reseller');
            if ($tenant instanceof User) {
                return $tenant;
            }
        }

        return null;
    }

    /**
     * Dynamically apply the Reseller's custom Email (SMTP) gateway to Laravel's Mailer at runtime.
     */
    public function applySmtpConfig(?User $reseller = null): bool
    {
        $reseller = $reseller ?? $this->resolveReseller();

        if (! $reseller || ! $reseller->is_smtp_active) {
            return false;
        }

        $smtp = is_array($reseller->smtp_settings) ? $reseller->smtp_settings : [];
        $host = mb_trim((string) ($smtp['host'] ?? ''));
        $port = (int) ($smtp['port'] ?? 587);
        $username = mb_trim((string) ($smtp['username'] ?? ''));
        $password = (string) ($smtp['password'] ?? '');
        $encryption = mb_trim((string) ($smtp['encryption'] ?? 'tls'));
        $fromAddress = mb_trim((string) ($smtp['from_address'] ?? $reseller->support_email ?? $reseller->email ?? ''));
        $fromName = mb_trim((string) ($smtp['from_name'] ?? $reseller->brand_name ?? $reseller->company_name ?? $reseller->name ?? config('app.name')));

        if (empty($host) || empty($fromAddress)) {
            return false;
        }

        config([
            'mail.default' => 'smtp',
            'mail.mailers.smtp.transport' => 'smtp',
            'mail.mailers.smtp.host' => $host,
            'mail.mailers.smtp.port' => $port ?: 587,
            'mail.mailers.smtp.username' => $username ?: null,
            'mail.mailers.smtp.password' => $password ?: null,
            'mail.mailers.smtp.encryption' => ($encryption === 'none' || $encryption === '') ? null : $encryption,
            'mail.from.address' => $fromAddress,
            'mail.from.name' => $fromName,
        ]);

        try {
            Mail::purge('smtp');
        } catch (Throwable) {
            // Ignore purge error if mailer not yet resolved
        }

        return true;
    }

    /**
     * Check whether the given Reseller requires Signup SMS OTP verification.
     */
    public function requiresSignupSmsOtp(?User $reseller = null): bool
    {
        $reseller = $reseller ?? $this->resolveReseller();

        if (! $reseller) {
            return false;
        }

        $settings = is_array($reseller->sms_gateway_settings) ? $reseller->sms_gateway_settings : [];

        return (bool) $reseller->is_sms_gateway_active
            && (bool) $reseller->sms_require_signup_otp
            && ! empty($settings['api_url'])
            && ! empty($settings['api_key']);
    }

    /**
     * Send an SMS using the Reseller's configured SMS Gateway.
     *
     * @return array{success: bool, message: string, response?: string}
     */
    public function sendSms(User $reseller, string $phone, string $message): array
    {
        if (! $reseller->is_sms_gateway_active) {
            return [
                'success' => false,
                'message' => 'Reseller SMS Gateway is disabled.',
            ];
        }

        $settings = is_array($reseller->sms_gateway_settings) ? $reseller->sms_gateway_settings : [];

        return $this->sendSmsWithConfig($settings, $phone, $message);
    }

    /**
     * Send an SMS using raw SMS gateway configuration array.
     *
     * @return array{success: bool, message: string, response?: string}
     */
    public function sendSmsWithConfig(array $settings, string $phone, string $message): array
    {
        $apiUrl = mb_trim((string) ($settings['api_url'] ?? ''));
        $method = mb_strtoupper(mb_trim((string) ($settings['http_method'] ?? 'GET')));
        $apiKey = mb_trim((string) ($settings['api_key'] ?? ''));
        $senderId = mb_trim((string) ($settings['sender_id'] ?? ''));

        $toParam = mb_trim((string) ($settings['to_param'] ?? 'to')) ?: 'to';
        $msgParam = mb_trim((string) ($settings['message_param'] ?? 'msg')) ?: 'msg';
        $keyParam = mb_trim((string) ($settings['api_key_param'] ?? 'api_key')) ?: 'api_key';
        $senderParam = mb_trim((string) ($settings['sender_param'] ?? 'sender_id')) ?: 'sender_id';

        if (empty($apiUrl) || empty($apiKey)) {
            return [
                'success' => false,
                'message' => 'SMS API URL and API Key are required.',
            ];
        }

        // Normalize BD phone number (standardize to 8801XXXXXXXXX for SMS gateway)
        $cleanPhone = \App\Support\PhoneHelper::normalize($phone, '880')
            ?? (str_starts_with(preg_replace('/[^0-9]/', '', $phone) ?: $phone, '01') ? '88'.(preg_replace('/[^0-9]/', '', $phone) ?: $phone) : (preg_replace('/[^0-9]/', '', $phone) ?: $phone));

        $payload = [
            $keyParam => $apiKey,
            $toParam => $cleanPhone,
            $msgParam => $message,
        ];

        if (! empty($senderId) && ! empty($senderParam)) {
            $payload[$senderParam] = $senderId;
        }

        // Support optional extra query/body parameters (e.g., type=text)
        if (! empty($settings['extra_params']) && is_string($settings['extra_params'])) {
            parse_str($settings['extra_params'], $extra);
            if (is_array($extra)) {
                $payload = array_merge($extra, $payload);
            }
        }

        try {
            $request = Http::timeout(15)->withoutVerifying();

            $response = $method === 'POST'
                ? $request->asForm()->post($apiUrl, $payload)
                : $request->get($apiUrl, $payload);

            $body = mb_trim($response->body());

            if ($response->successful()) {
                return [
                    'success' => true,
                    'message' => 'SMS sent successfully.',
                    'response' => mb_substr($body, 0, 300),
                ];
            }

            return [
                'success' => false,
                'message' => "SMS Gateway returned HTTP {$response->status()}: ".mb_substr($body, 0, 200),
                'response' => mb_substr($body, 0, 300),
            ];
        } catch (Throwable $e) {
            Log::warning('Reseller SMS Gateway Error: '.$e->getMessage());

            return [
                'success' => false,
                'message' => 'SMS Gateway connection error: '.$e->getMessage(),
            ];
        }
    }

    /**
     * Generate and send a 6-digit Signup OTP via the Reseller's SMS Gateway.
     *
     * @return array{success: bool, message: string}
     */
    public function sendSignupOtp(User $reseller, string $phone): array
    {
        $normalizedPhone = \App\Support\PhoneHelper::normalize($phone, '880') ?? (preg_replace('/[^0-9]/', '', $phone) ?: $phone);
        if (mb_strlen($normalizedPhone) < 10) {
            return [
                'success' => false,
                'message' => 'Please enter a valid phone number first.',
            ];
        }

        $otp = (string) random_int(100000, 999999);
        $brand = $reseller->brand_name ?: $reseller->company_name ?: $reseller->name ?: config('app.name');

        $message = "Your {$brand} signup verification OTP code is {$otp}. Valid for 10 minutes.";

        $result = $this->sendSms($reseller, $normalizedPhone, $message);

        if ($result['success']) {
            Cache::put($this->otpCacheKey($normalizedPhone), $otp, now()->addMinutes(10));
        }

        return $result;
    }

    /**
     * Verify a 6-digit Signup OTP code.
     */
    public function verifySignupOtp(string $phone, string $code): bool
    {
        $normalizedPhone = \App\Support\PhoneHelper::normalize($phone, '880') ?? (preg_replace('/[^0-9]/', '', $phone) ?: $phone);
        $cachedOtp = Cache::get($this->otpCacheKey($normalizedPhone));

        if (! $cachedOtp || mb_trim($code) === '') {
            return false;
        }

        if (hash_equals((string) $cachedOtp, mb_trim($code))) {
            Cache::forget($this->otpCacheKey($normalizedPhone));

            return true;
        }

        return false;
    }

    /**
     * Send a test email using the provided SMTP settings.
     *
     * @return array{success: bool, message: string}
     */
    public function sendTestEmail(array $smtp, string $toEmail, string $brandName): array
    {
        $host = mb_trim((string) ($smtp['host'] ?? ''));
        $port = (int) ($smtp['port'] ?? 587);
        $username = mb_trim((string) ($smtp['username'] ?? ''));
        $password = (string) ($smtp['password'] ?? '');
        $encryption = mb_trim((string) ($smtp['encryption'] ?? 'tls'));
        $fromAddress = mb_trim((string) ($smtp['from_address'] ?? ''));
        $fromName = mb_trim((string) ($smtp['from_name'] ?? $brandName));

        if (empty($host) || empty($fromAddress) || empty($toEmail)) {
            return [
                'success' => false,
                'message' => 'SMTP Host, From Email Address, and Test Recipient Email are required.',
            ];
        }

        try {
            config([
                'mail.default' => 'smtp',
                'mail.mailers.smtp.transport' => 'smtp',
                'mail.mailers.smtp.host' => $host,
                'mail.mailers.smtp.port' => $port ?: 587,
                'mail.mailers.smtp.username' => $username ?: null,
                'mail.mailers.smtp.password' => $password ?: null,
                'mail.mailers.smtp.encryption' => ($encryption === 'none' || $encryption === '') ? null : $encryption,
                'mail.from.address' => $fromAddress,
                'mail.from.name' => $fromName ?: $brandName,
            ]);

            Mail::purge('smtp');

            Mail::raw(
                "Hello!\n\nThis is a test email from {$brandName}.\nYour custom Reseller Email (SMTP) Gateway is configured properly and ready for customer signup & notifications.",
                function ($msg) use ($toEmail, $brandName): void {
                    $msg->to($toEmail)->subject("[{$brandName}] SMTP Email Gateway Test");
                }
            );

            return [
                'success' => true,
                'message' => "Test email sent successfully to {$toEmail} via {$host}:{$port}.",
            ];
        } catch (Throwable $e) {
            return [
                'success' => false,
                'message' => 'SMTP Error: '.$e->getMessage(),
            ];
        }
    }

    private function otpCacheKey(string $normalizedPhone): string
    {
        return 'signup_sms_otp_'.mb_substr($normalizedPhone, -11);
    }
}
