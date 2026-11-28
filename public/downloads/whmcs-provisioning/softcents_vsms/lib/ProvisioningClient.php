<?php

namespace Softcents\VsmsProvisioning;

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

class ProvisioningClient
{
    private string $apiToken;
    private string $baseUrl;
    private int $timeout;

    public function __construct(string $apiToken, string $baseUrl = 'https://vsms.softcents.com/api', int $timeout = 15)
    {
        $this->apiToken = trim($apiToken);
        $this->baseUrl = rtrim(trim($baseUrl ?: 'https://vsms.softcents.com/api'), '/');
        $this->timeout = $timeout > 0 ? $timeout : 15;
    }

    public static function fromParams(array $params): self
    {
        $host = trim((string) ($params['serverhostname'] ?? 'vsms.softcents.com'));
        if ($host === '') {
            $host = 'vsms.softcents.com';
        }

        if (preg_match('#^https?://#i', $host)) {
            $origin = rtrim($host, '/');
        } else {
            $scheme = !empty($params['serversecure']) ? 'https://' : 'http://';
            $port = !empty($params['serverport']) ? (int) $params['serverport'] : 0;
            $portSuffix = ($port > 0 && !in_array($port, [80, 443], true)) ? ':' . $port : '';
            $origin = $scheme . $host . $portSuffix;
        }

        $token = trim((string) ($params['serveraccesshash'] ?? ''));
        if ($token === '') {
            $token = trim((string) ($params['serverpassword'] ?? ''));
        }

        return new self($token, $origin . '/api');
    }

    public function request(string $endpoint, string $method = 'GET', array $data = [], string $actionName = ''): array
    {
        $url = $this->baseUrl . '/' . ltrim($endpoint, '/');
        $method = strtoupper($method);

        $headers = [
            'Accept: application/json',
            'Authorization: Bearer ' . $this->apiToken,
        ];

        $ch = curl_init();

        if ($method === 'GET' && !empty($data)) {
            $url .= '?' . http_build_query($data);
        } elseif (in_array($method, ['POST', 'PUT', 'PATCH', 'DELETE'], true)) {
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            $headers[] = 'Content-Type: application/json';
        }

        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 15);
        curl_setopt($ch, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);
        curl_setopt($ch, CURLOPT_DNS_CACHE_TIMEOUT, 300);
        curl_setopt($ch, CURLOPT_TIMEOUT, $this->timeout);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

        $raw = curl_exec($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($curlError !== '') {
            $result = [
                'success' => false,
                'http_code' => 0,
                'message' => 'Connection error: ' . $curlError,
                'data' => [],
            ];
            $this->log($actionName ?: $endpoint, $data, $curlError, $result);
            return $result;
        }

        $decoded = json_decode((string) $raw, true);
        if (!is_array($decoded)) {
            $decoded = [];
        }

        $isSuccess = ($httpCode >= 200 && $httpCode < 300) && (($decoded['status'] ?? 'success') !== 'error');
        $message = (string) ($decoded['message'] ?? ($isSuccess ? 'Success' : 'HTTP ' . $httpCode));

        $result = [
            'success' => $isSuccess,
            'http_code' => $httpCode,
            'message' => $message,
            'data' => $decoded,
        ];

        $this->log($actionName ?: $endpoint, $data, (string) $raw, $result);

        return $result;
    }

    public function ping(): array
    {
        return $this->request('whmcs/ping', 'GET', [], 'TestConnection');
    }

    public function getResources(): array
    {
        return $this->request('whmcs/resources', 'GET', [], 'GetResources');
    }

    public function lookupAccount(string $email = '', string $username = ''): array
    {
        $query = [];
        if ($email !== '') {
            $query['email'] = $email;
        } elseif ($username !== '') {
            $query['username'] = $username;
        }

        return $this->request('whmcs/accounts/lookup', 'GET', $query, 'LookupAccount');
    }

    public function provisionAccount(array $payload): array
    {
        return $this->request('whmcs/accounts', 'POST', $payload, 'CreateAccount');
    }

    public function getAccount(int $userId): array
    {
        return $this->request('whmcs/accounts/' . $userId, 'GET', [], 'GetAccount');
    }

    public function creditAccount(int $userId, float $amount, string $reference = '', string $description = '', array $meta = []): array
    {
        return $this->request('whmcs/accounts/' . $userId . '/credit', 'POST', array_merge([
            'amount' => $amount,
            'reference' => $reference,
            'description' => $description,
        ], $meta), 'CreditAccount');
    }

    public function suspendAccount(int $userId): array
    {
        return $this->request('whmcs/accounts/' . $userId . '/suspend', 'POST', [], 'SuspendAccount');
    }

    public function unsuspendAccount(int $userId): array
    {
        return $this->request('whmcs/accounts/' . $userId . '/unsuspend', 'POST', [], 'UnsuspendAccount');
    }

    public function terminateAccount(int $userId, bool $softDelete = true): array
    {
        return $this->request('whmcs/accounts/' . $userId . '/terminate', 'POST', [
            'soft_delete' => $softDelete,
        ], 'TerminateAccount');
    }

    public function changePackage(int $userId, array $payload): array
    {
        return $this->request('whmcs/accounts/' . $userId . '/package', 'PUT', $payload, 'ChangePackage');
    }

    public function changePassword(int $userId, string $password): array
    {
        return $this->request('whmcs/accounts/' . $userId . '/password', 'PUT', [
            'password' => $password,
        ], 'ChangePassword');
    }

    public function generateSsoUrl(int $userId): array
    {
        return $this->request('sso/token', 'POST', [
            'user_id' => $userId,
        ], 'GenerateSso');
    }

    private function log(string $action, array $request, string $rawResponse, array $parsed): void
    {
        if (function_exists('logModuleCall')) {
            $scrub = [];
            if ($this->apiToken !== '') {
                $scrub[] = $this->apiToken;
            }
            if (!empty($request['password'])) {
                $scrub[] = (string) $request['password'];
            }
            \logModuleCall('softcents_vsms', $action, $request, $rawResponse, $parsed, $scrub);
        }
    }
}
