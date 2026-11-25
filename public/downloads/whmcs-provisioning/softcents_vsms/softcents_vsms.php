<?php

/**
 * WHMCS Provisioning (Server) Module: Softcents Voice SMS
 * Enables selling & auto-provisioning Voice SMS accounts, resellers,
 * tariff plans, caller IDs, and wallet credits directly through WHMCS.
 *
 * Target Platform: https://vsms.softcents.com
 */

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

use WHMCS\Database\Capsule;
use Softcents\VsmsProvisioning\ProvisioningClient;

require_once __DIR__ . '/lib/ProvisioningClient.php';

function softcents_vsms_MetaData(): array
{
    return [
        'DisplayName' => 'Softcents Voice SMS (Provisioning)',
        'APIVersion' => '1.1',
        'RequiresServer' => true,
        'DefaultNonSSLPort' => '80',
        'DefaultSSLPort' => '443',
        'ServiceSingleSignOnLabel' => 'Login to Voice SMS Portal',
        'AdminSingleSignOnLabel' => 'Login as Customer (SSO)',
    ];
}

function softcents_vsms_ConfigOptions(array $params = []): array
{
    $accountTypeOptions = [
        'user' => 'Customer (user)',
        'sp' => 'Reseller (sp)',
        'ssp' => 'Sub-Reseller (ssp)',
    ];
    $tariffPlanOptions = [
        '0' => 'Default Enabled Plan',
    ];
    $callerOptions = [
        '' => '-- None / Use Extra Caller IDs --',
    ];

    $serverParams = softcents_vsms_resolveServerParams($params);
    if (!empty($serverParams['serverhostname']) && (!empty($serverParams['serveraccesshash']) || !empty($serverParams['serverpassword']))) {
        $client = ProvisioningClient::fromParams($serverParams);
        $res = $client->getResources();
        if ($res['success'] && !empty($res['data'])) {
            if (!empty($res['data']['account_types']) && is_array($res['data']['account_types'])) {
                $accountTypeOptions = [];
                foreach ($res['data']['account_types'] as $t) {
                    if (!empty($t['value'])) {
                        $accountTypeOptions[(string) $t['value']] = (string) ($t['label'] ?? $t['value']);
                    }
                }
            }

            if (!empty($res['data']['tariff_plans']) && is_array($res['data']['tariff_plans'])) {
                foreach ($res['data']['tariff_plans'] as $plan) {
                    $id = (string) ($plan['id'] ?? '');
                    if ($id !== '') {
                        $rate = number_format((float) ($plan['selling_rate'] ?? 0), 2);
                        $dur = (int) ($plan['pulse_duration'] ?? 30);
                        $defaultTag = !empty($plan['is_default']) ? ' [Default]' : '';
                        $tariffPlanOptions[$id] = "{$plan['name']} ({$rate} BDT / {$dur}s){$defaultTag}";
                    }
                }
            }

            if (!empty($res['data']['callers']) && is_array($res['data']['callers'])) {
                foreach ($res['data']['callers'] as $caller) {
                    $id = (string) ($caller['id'] ?? '');
                    if ($id !== '') {
                        $callerOptions[$id] = (string) ($caller['label'] ?? ($caller['caller_name'] . ' (' . $caller['caller_number'] . ')')) . " [ID: {$id}]";
                    }
                }
            }
        }
    }

    return [
        'Account Type' => [
            'Type' => 'dropdown',
            'Options' => $accountTypeOptions,
            'Default' => 'user',
            'Description' => 'Voice SMS portal role to create (Customer, Reseller, or Sub-Reseller).',
        ],
        'Tariff Plan' => [
            'Type' => 'dropdown',
            'Options' => $tariffPlanOptions,
            'Default' => '0',
            'Description' => 'Select tariff plan (auto-loaded when server group is assigned).',
        ],
        'Tariff Plan ID (Manual Override)' => [
            'Type' => 'text',
            'Size' => '10',
            'Default' => '',
            'Description' => 'Optional numeric Tariff Plan ID override (leave blank to use dropdown above).',
        ],
        'Initial Balance (BDT)' => [
            'Type' => 'text',
            'Size' => '12',
            'Default' => '0',
            'Description' => 'Wallet credit added on initial order provisioning (supports Configurable Option "Balance"/"Credit"/"Amount").',
        ],
        'Renewal Balance (BDT)' => [
            'Type' => 'text',
            'Size' => '12',
            'Default' => '0',
            'Description' => 'Wallet credit added automatically each time a recurring renewal invoice is paid (0 = disabled).',
        ],
        'Default Caller ID' => [
            'Type' => 'dropdown',
            'Options' => $callerOptions,
            'Default' => '',
            'Description' => 'Primary Caller CLI assigned to customer upon order.',
        ],
        'Extra Caller IDs' => [
            'Type' => 'text',
            'Size' => '25',
            'Default' => '',
            'Description' => 'Optional comma-separated Caller IDs (e.g. 376,368) to assign.',
        ],
        'Pulse Rate Override (BDT)' => [
            'Type' => 'text',
            'Size' => '10',
            'Default' => '',
            'Description' => 'Optional custom rate per pulse (leave blank to use Tariff Plan rate).',
        ],
        'Pulse Duration Override (Sec)' => [
            'Type' => 'text',
            'Size' => '10',
            'Default' => '',
            'Description' => 'Optional custom pulse seconds (leave blank to use Tariff Plan duration).',
        ],
        'Existing Account Behavior' => [
            'Type' => 'dropdown',
            'Options' => [
                'reuse_and_credit' => 'Top-Up & Link Existing Account (by Email)',
                'error' => 'Fail if Email Already Exists',
            ],
            'Default' => 'reuse_and_credit',
            'Description' => 'Recommended: Top-Up & Link lets returning clients order balance packs seamlessly.',
        ],
        'Auto-Approve Audio & Campaigns' => [
            'Type' => 'yesno',
            'Default' => 'on',
            'Description' => 'Automatically approve uploaded audios and voice campaigns for this account.',
        ],
    ];
}

function softcents_vsms_TestConnection(array $params): array
{
    try {
        $client = ProvisioningClient::fromParams($params);
        $res = $client->ping();

        if ($res['success']) {
            return [
                'success' => true,
                'error' => '',
            ];
        }

        return [
            'success' => false,
            'error' => $res['message'] ?: 'Failed to connect to Voice SMS platform.',
        ];
    } catch (\Throwable $e) {
        return [
            'success' => false,
            'error' => $e->getMessage(),
        ];
    }
}

function softcents_vsms_CreateAccount(array $params): string
{
    try {
        $client = ProvisioningClient::fromParams($params);
        $overrides = softcents_vsms_extractConfigurableOverrides($params);

        $clientDetails = $params['clientsdetails'] ?? [];
        $fullName = trim((string) (($clientDetails['firstname'] ?? '') . ' ' . ($clientDetails['lastname'] ?? '')));
        if ($fullName === '') {
            $fullName = (string) ($clientDetails['companyname'] ?? 'Voice SMS Customer');
        }
        $email = trim((string) ($clientDetails['email'] ?? ''));
        if ($email === '') {
            return 'Client email address is required to provision a Voice SMS account.';
        }

        $phone = trim((string) ($clientDetails['phonenumberformatted'] ?? $clientDetails['phonenumber'] ?? ''));
        $company = trim((string) ($clientDetails['companyname'] ?? ''));

        $accountType = $overrides['account_type'] ?? ((string) ($params['configoption1'] ?? 'user') ?: 'user');
        $manualPlanId = trim((string) ($params['configoption3'] ?? ''));
        $tariffPlanId = $overrides['tariff_plan_id'] ?? ($manualPlanId !== '' ? (int) $manualPlanId : (int) ($params['configoption2'] ?? 0));

        $initialBalance = isset($overrides['balance'])
            ? (float) $overrides['balance']
            : (float) ($params['configoption4'] ?? 0);
        if (!empty($overrides['extra_balance'])) {
            $initialBalance += (float) $overrides['extra_balance'];
        }

        $callerIds = softcents_vsms_collectCallerIds($params, $overrides['caller_ids'] ?? []);
        $pulseRate = trim((string) ($params['configoption8'] ?? ''));
        $pulseDuration = trim((string) ($params['configoption9'] ?? ''));
        $existingMode = (string) ($params['configoption10'] ?? 'reuse_and_credit');
        if (!in_array($existingMode, ['reuse_and_credit', 'error'], true)) {
            $existingMode = 'reuse_and_credit';
        }
        $autoApprove = !empty($params['configoption11']);

        $password = trim((string) ($params['password'] ?? ''));
        if ($password === '') {
            $password = softcents_vsms_generatePassword(12);
        }

        $serviceId = (int) ($params['serviceid'] ?? 0);
        $payload = [
            'name' => $fullName,
            'email' => $email,
            'phone' => $phone !== '' ? $phone : null,
            'company_name' => $company !== '' ? $company : null,
            'username' => trim((string) ($params['username'] ?? '')) ?: null,
            'password' => $password,
            'account_type' => $accountType,
            'tariff_plan_id' => $tariffPlanId > 0 ? $tariffPlanId : null,
            'caller_ids' => $callerIds,
            'initial_balance' => max(0, round($initialBalance, 4)),
            'existing_user_mode' => $existingMode,
            'reference' => $serviceId > 0 ? 'create_svc_' . $serviceId : null,
            'whmcs_service_id' => $serviceId > 0 ? (string) $serviceId : null,
            'whmcs_client_id' => !empty($params['userid']) ? (string) $params['userid'] : null,
            'auto_approve_audio' => $autoApprove,
            'auto_approve_campaigns' => $autoApprove,
            'update_password_if_exists' => false,
        ];

        if ($pulseRate !== '' && is_numeric($pulseRate)) {
            $payload['pulse_rate'] = (float) $pulseRate;
        }
        if ($pulseDuration !== '' && is_numeric($pulseDuration)) {
            $payload['pulse_duration'] = (int) $pulseDuration;
        }

        $res = $client->provisionAccount($payload);
        if (!$res['success'] || empty($res['data']['user']['id'])) {
            return $res['message'] ?: 'Provisioning failed.';
        }

        $user = $res['data']['user'];
        $host = trim((string) ($params['serverhostname'] ?? 'vsms.softcents.com')) ?: 'vsms.softcents.com';

        softcents_vsms_saveServiceProperties($params, [
            'username' => (string) $user['username'],
            'password' => !empty($res['data']['created']) ? $password : (string) ($params['password'] ?? ''),
            'domain' => $host,
            'subscriptionid' => (string) $user['id'],
        ]);

        return 'success';
    } catch (\Throwable $e) {
        return $e->getMessage();
    }
}

function softcents_vsms_SuspendAccount(array $params): string
{
    try {
        $client = ProvisioningClient::fromParams($params);
        $userId = softcents_vsms_resolveUserId($client, $params);
        if (!$userId) {
            return 'Could not locate Voice SMS account ID for this service.';
        }

        $res = $client->suspendAccount($userId);

        return $res['success'] ? 'success' : ($res['message'] ?: 'Failed to suspend account.');
    } catch (\Throwable $e) {
        return $e->getMessage();
    }
}

function softcents_vsms_UnsuspendAccount(array $params): string
{
    try {
        $client = ProvisioningClient::fromParams($params);
        $userId = softcents_vsms_resolveUserId($client, $params);
        if (!$userId) {
            return 'Could not locate Voice SMS account ID for this service.';
        }

        $res = $client->unsuspendAccount($userId);

        return $res['success'] ? 'success' : ($res['message'] ?: 'Failed to unsuspend account.');
    } catch (\Throwable $e) {
        return $e->getMessage();
    }
}

function softcents_vsms_TerminateAccount(array $params): string
{
    try {
        $client = ProvisioningClient::fromParams($params);
        $userId = softcents_vsms_resolveUserId($client, $params);
        if (!$userId) {
            return 'Could not locate Voice SMS account ID for this service.';
        }

        $res = $client->terminateAccount($userId, true);
        if (!$res['success']) {
            return $res['message'] ?: 'Failed to terminate account.';
        }

        if (!empty($params['serviceid'])) {
            Capsule::table('tblhosting')
                ->where('id', (int) $params['serviceid'])
                ->update(['subscriptionid' => '']);
        }

        return 'success';
    } catch (\Throwable $e) {
        return $e->getMessage();
    }
}

function softcents_vsms_ChangePassword(array $params): string
{
    try {
        $newPassword = (string) ($params['password'] ?? '');
        if (strlen($newPassword) < 6) {
            return 'Password must be at least 6 characters.';
        }

        $client = ProvisioningClient::fromParams($params);
        $userId = softcents_vsms_resolveUserId($client, $params);
        if (!$userId) {
            return 'Could not locate Voice SMS account ID for this service.';
        }

        $res = $client->changePassword($userId, $newPassword);

        return $res['success'] ? 'success' : ($res['message'] ?: 'Failed to change password.');
    } catch (\Throwable $e) {
        return $e->getMessage();
    }
}

function softcents_vsms_ChangePackage(array $params): string
{
    try {
        $client = ProvisioningClient::fromParams($params);
        $userId = softcents_vsms_resolveUserId($client, $params);
        if (!$userId) {
            return 'Could not locate Voice SMS account ID for this service.';
        }

        $overrides = softcents_vsms_extractConfigurableOverrides($params);
        $accountType = $overrides['account_type'] ?? ((string) ($params['configoption1'] ?? 'user') ?: 'user');
        $manualPlanId = trim((string) ($params['configoption3'] ?? ''));
        $tariffPlanId = $overrides['tariff_plan_id'] ?? ($manualPlanId !== '' ? (int) $manualPlanId : (int) ($params['configoption2'] ?? 0));
        $callerIds = softcents_vsms_collectCallerIds($params, $overrides['caller_ids'] ?? []);

        $payload = [
            'account_type' => $accountType,
        ];
        if ($tariffPlanId > 0) {
            $payload['tariff_plan_id'] = $tariffPlanId;
        }
        if (!empty($callerIds)) {
            $payload['caller_ids'] = $callerIds;
        }

        $pulseRate = trim((string) ($params['configoption8'] ?? ''));
        $pulseDuration = trim((string) ($params['configoption9'] ?? ''));
        if ($pulseRate !== '' && is_numeric($pulseRate)) {
            $payload['pulse_rate'] = (float) $pulseRate;
        }
        if ($pulseDuration !== '' && is_numeric($pulseDuration)) {
            $payload['pulse_duration'] = (int) $pulseDuration;
        }

        $res = $client->changePackage($userId, $payload);

        return $res['success'] ? 'success' : ($res['message'] ?: 'Failed to change package.');
    } catch (\Throwable $e) {
        return $e->getMessage();
    }
}

function softcents_vsms_Renew(array $params): string
{
    try {
        $client = ProvisioningClient::fromParams($params);
        $userId = softcents_vsms_resolveUserId($client, $params);
        if (!$userId) {
            return 'Could not locate Voice SMS account ID for this service.';
        }

        $overrides = softcents_vsms_extractConfigurableOverrides($params);
        $renewalBalance = (float) ($params['configoption5'] ?? 0);
        if ($renewalBalance <= 0 && isset($overrides['balance'])) {
            $renewalBalance = (float) $overrides['balance'];
        }
        if (!empty($overrides['extra_balance'])) {
            $renewalBalance += (float) $overrides['extra_balance'];
        }

        if ($renewalBalance <= 0) {
            return 'success';
        }

        $serviceId = (int) ($params['serviceid'] ?? 0);
        $invoiceId = softcents_vsms_findLatestPaidInvoiceId($serviceId);
        $reference = $invoiceId > 0
            ? "renew_svc_{$serviceId}_inv_{$invoiceId}"
            : "renew_svc_{$serviceId}_" . date('YmdH');

        $res = $client->creditAccount(
            $userId,
            round($renewalBalance, 4),
            $reference,
            "WHMCS renewal credit (Service #{$serviceId}" . ($invoiceId > 0 ? ", Invoice #{$invoiceId}" : '') . ')',
            [
                'whmcs_service_id' => $serviceId > 0 ? (string) $serviceId : null,
                'whmcs_invoice_id' => $invoiceId > 0 ? (string) $invoiceId : null,
            ]
        );

        return $res['success'] ? 'success' : ($res['message'] ?: 'Failed to apply renewal credit.');
    } catch (\Throwable $e) {
        return $e->getMessage();
    }
}

function softcents_vsms_ClientArea(array $params): array
{
    $host = trim((string) ($params['serverhostname'] ?? 'vsms.softcents.com')) ?: 'vsms.softcents.com';
    $scheme = !empty($params['serversecure']) ? 'https://' : 'http://';
    $portalUrl = preg_match('#^https?://#i', $host) ? rtrim($host, '/') . '/login' : $scheme . $host . '/login';

    $vars = [
        'serviceid' => (int) ($params['serviceid'] ?? 0),
        'vsms_portal_host' => preg_replace('#^https?://#i', '', $host),
        'vsms_portal_url' => $portalUrl,
        'vsms_username' => (string) ($params['username'] ?? ''),
        'vsms_email' => (string) ($params['clientsdetails']['email'] ?? ''),
        'vsms_status' => '',
        'vsms_type_label' => 'Customer',
        'vsms_balance' => 0.0,
        'vsms_pulse_rate' => 0.0,
        'vsms_pulse_duration' => 30,
        'vsms_tariff_name' => '',
        'vsms_callers' => [],
        'sso_available' => false,
        'error_message' => '',
    ];

    try {
        $client = ProvisioningClient::fromParams($params);
        $userId = softcents_vsms_resolveUserId($client, $params);
        if ($userId) {
            $res = $client->getAccount($userId);
            if ($res['success'] && !empty($res['data']['user'])) {
                $u = $res['data']['user'];
                $vars['vsms_username'] = (string) ($u['username'] ?? $vars['vsms_username']);
                $vars['vsms_email'] = (string) ($u['email'] ?? $vars['vsms_email']);
                $vars['vsms_status'] = (string) ($u['status'] ?? '');
                $vars['vsms_balance'] = (float) ($u['balance'] ?? 0);
                $vars['vsms_pulse_rate'] = (float) ($u['pulse_rate'] ?? 0);
                $vars['vsms_pulse_duration'] = (int) ($u['pulse_duration'] ?? 30);
                $vars['vsms_tariff_name'] = (string) ($u['tariff_plan']['name'] ?? '');
                $vars['vsms_callers'] = is_array($u['callers'] ?? null) ? $u['callers'] : [];
                $vars['vsms_type_label'] = match ((string) ($u['type'] ?? 'user')) {
                    'sp' => 'Reseller (SP)',
                    'ssp' => 'Sub-Reseller (SSP)',
                    default => 'Customer',
                };
                $vars['sso_available'] = ($vars['vsms_status'] !== 'banned');
            } else {
                $vars['error_message'] = $res['message'] ?: 'Unable to fetch live account details.';
            }
        } else {
            $vars['error_message'] = 'Voice SMS account has not been provisioned yet.';
        }
    } catch (\Throwable $e) {
        $vars['error_message'] = $e->getMessage();
    }

    return [
        'tabOverviewReplacementTemplate' => 'templates/overview.tpl',
        'templateVariables' => $vars,
    ];
}

function softcents_vsms_ClientAreaCustomButtonArray(): array
{
    return [
        'Login to Voice SMS Portal' => 'ssoLogin',
    ];
}

function softcents_vsms_ssoLogin(array $params): string
{
    try {
        $client = ProvisioningClient::fromParams($params);
        $userId = softcents_vsms_resolveUserId($client, $params);
        if (!$userId) {
            return 'Voice SMS account not found for SSO.';
        }

        $res = $client->generateSsoUrl($userId);
        if ($res['success'] && !empty($res['data']['sso_url'])) {
            header('Location: ' . $res['data']['sso_url']);
            exit;
        }

        return $res['message'] ?: 'Failed to generate SSO link.';
    } catch (\Throwable $e) {
        return $e->getMessage();
    }
}

function softcents_vsms_ServiceSingleSignOn(array $params): array
{
    try {
        $client = ProvisioningClient::fromParams($params);
        $userId = softcents_vsms_resolveUserId($client, $params);
        if (!$userId) {
            return ['success' => false, 'errorMsg' => 'Voice SMS account not found.'];
        }

        $res = $client->generateSsoUrl($userId);
        if ($res['success'] && !empty($res['data']['sso_url'])) {
            return ['success' => true, 'redirectTo' => $res['data']['sso_url']];
        }

        return ['success' => false, 'errorMsg' => $res['message'] ?: 'SSO failed.'];
    } catch (\Throwable $e) {
        return ['success' => false, 'errorMsg' => $e->getMessage()];
    }
}

function softcents_vsms_AdminSingleSignOn(array $params): array
{
    return softcents_vsms_ServiceSingleSignOn($params);
}

function softcents_vsms_AdminServicesTabFields(array $params): array
{
    try {
        $client = ProvisioningClient::fromParams($params);
        $userId = softcents_vsms_resolveUserId($client, $params);
        if (!$userId) {
            return ['Voice SMS Status' => '<span style="color:#b91c1c;">Not provisioned / not linked</span>'];
        }

        $res = $client->getAccount($userId);
        if (!$res['success'] || empty($res['data']['user'])) {
            return [
                'Voice SMS User ID' => (string) $userId,
                'Sync Error' => htmlspecialchars($res['message'] ?: 'Unable to load account.'),
            ];
        }

        $u = $res['data']['user'];
        $callers = [];
        foreach (($u['callers'] ?? []) as $c) {
            $callers[] = htmlspecialchars(($c['caller_name'] ?? '') . ' (' . ($c['caller_number'] ?? '') . ')');
        }

        return [
            'Voice SMS User ID' => '#' . (int) $u['id'],
            'Portal Username' => '<code>' . htmlspecialchars((string) $u['username']) . '</code>',
            'Account Role / Status' => htmlspecialchars(strtoupper((string) $u['type']) . ' / ' . ucfirst((string) $u['status'])),
            'Live Wallet Balance' => '<strong style="color:#059669;">' . number_format((float) $u['balance'], 2) . ' BDT</strong>',
            'Tariff & Pulse' => htmlspecialchars(($u['tariff_plan']['name'] ?? 'Custom') . ' (' . number_format((float) $u['pulse_rate'], 2) . ' BDT / ' . (int) $u['pulse_duration'] . 's)'),
            'Assigned Caller IDs' => !empty($callers) ? implode(', ', $callers) : '<em>None</em>',
        ];
    } catch (\Throwable $e) {
        return ['Voice SMS Error' => htmlspecialchars($e->getMessage())];
    }
}

function softcents_vsms_AdminCustomButtonArray(): array
{
    return [
        'Sync Account' => 'adminSync',
        'Login as Customer (SSO)' => 'ssoLogin',
    ];
}

function softcents_vsms_adminSync(array $params): string
{
    try {
        $client = ProvisioningClient::fromParams($params);
        $userId = softcents_vsms_resolveUserId($client, $params);
        if (!$userId) {
            return 'Voice SMS account not found on platform.';
        }

        $res = $client->getAccount($userId);
        if (!$res['success'] || empty($res['data']['user'])) {
            return $res['message'] ?: 'Sync failed.';
        }

        $u = $res['data']['user'];
        softcents_vsms_saveServiceProperties($params, [
            'username' => (string) $u['username'],
            'subscriptionid' => (string) $u['id'],
        ]);

        return 'success';
    } catch (\Throwable $e) {
        return $e->getMessage();
    }
}

/* --------------------------------------------------------------------------
 * Internal Helper Functions
 * -------------------------------------------------------------------------- */

function softcents_vsms_resolveServerParams(array $params): array
{
    if (!empty($params['serverhostname']) && (!empty($params['serveraccesshash']) || !empty($params['serverpassword']))) {
        return $params;
    }

    try {
        $pid = (int) ($params['pid'] ?? $params['packageid'] ?? 0);
        if ($pid > 0) {
            $serverGroup = (int) Capsule::table('tblproducts')->where('id', $pid)->value('servergroup');
            if ($serverGroup > 0) {
                $server = Capsule::table('tblservers')
                    ->join('tblservergroupsrel', 'tblservers.id', '=', 'tblservergroupsrel.serverid')
                    ->where('tblservergroupsrel.groupid', $serverGroup)
                    ->where('tblservers.type', 'softcents_vsms')
                    ->where('tblservers.disabled', 0)
                    ->select('tblservers.*')
                    ->first();
                if ($server) {
                    return softcents_vsms_serverRowToParams($server);
                }
            }
        }

        $server = Capsule::table('tblservers')
            ->where('type', 'softcents_vsms')
            ->where('disabled', 0)
            ->orderByDesc('active')
            ->first();
        if ($server) {
            return softcents_vsms_serverRowToParams($server);
        }
    } catch (\Throwable $e) {
        // Ignore DB lookup errors outside product edit screen
    }

    return $params;
}

function softcents_vsms_serverRowToParams(object $server): array
{
    $password = (string) ($server->password ?? '');
    if ($password !== '' && function_exists('decrypt')) {
        $password = decrypt($password);
    }

    return [
        'serverhostname' => (string) ($server->hostname ?: $server->ipaddress ?: 'vsms.softcents.com'),
        'serveraccesshash' => (string) ($server->accesshash ?? ''),
        'serverpassword' => $password,
        'serversecure' => !empty($server->secure),
        'serverport' => (int) ($server->port ?? 0),
    ];
}

function softcents_vsms_resolveUserId(ProvisioningClient $client, array $params): ?int
{
    $subId = '';
    if (isset($params['model']) && isset($params['model']->subscriptionId)) {
        $subId = trim((string) $params['model']->subscriptionId);
    }

    if ($subId === '' && !empty($params['serviceid'])) {
        try {
            $subId = trim((string) Capsule::table('tblhosting')
                ->where('id', (int) $params['serviceid'])
                ->value('subscriptionid'));
        } catch (\Throwable $e) {
            $subId = '';
        }
    }

    if ($subId !== '' && ctype_digit($subId) && (int) $subId > 0) {
        return (int) $subId;
    }

    $username = trim((string) ($params['username'] ?? ''));
    $email = trim((string) ($params['clientsdetails']['email'] ?? ''));

    $lookup = ['success' => false];
    if ($username !== '') {
        $lookup = $client->lookupAccount('', $username);
    }
    if (!$lookup['success'] && $email !== '') {
        $lookup = $client->lookupAccount($email, '');
    }

    if ($lookup['success'] && !empty($lookup['data']['user']['id'])) {
        $foundId = (int) $lookup['data']['user']['id'];
        softcents_vsms_saveServiceProperties($params, [
            'subscriptionid' => (string) $foundId,
            'username' => (string) ($lookup['data']['user']['username'] ?? $username),
        ]);
        return $foundId;
    }

    return null;
}

function softcents_vsms_saveServiceProperties(array $params, array $props): void
{
    $serviceId = (int) ($params['serviceid'] ?? 0);

    if (isset($params['model']) && is_object($params['model']) && isset($params['model']->serviceProperties)) {
        $saveData = [];
        foreach (['username', 'password', 'domain', 'subscriptionid'] as $key) {
            if (array_key_exists($key, $props) && $props[$key] !== '') {
                $saveData[$key] = $props[$key];
            }
        }
        if (!empty($saveData)) {
            $params['model']->serviceProperties->save($saveData);
            return;
        }
    }

    if ($serviceId > 0) {
        $dbUpdates = [];
        if (!empty($props['username'])) {
            $dbUpdates['username'] = $props['username'];
        }
        if (!empty($props['domain'])) {
            $dbUpdates['domain'] = $props['domain'];
        }
        if (!empty($props['subscriptionid'])) {
            $dbUpdates['subscriptionid'] = $props['subscriptionid'];
        }
        if (!empty($props['password']) && function_exists('encrypt')) {
            $dbUpdates['password'] = encrypt($props['password']);
        }
        if (!empty($dbUpdates)) {
            Capsule::table('tblhosting')->where('id', $serviceId)->update($dbUpdates);
        }
    }
}

function softcents_vsms_extractConfigurableOverrides(array $params): array
{
    $overrides = [];
    $configOptions = $params['configoptions'] ?? [];
    if (!is_array($configOptions)) {
        return $overrides;
    }

    foreach ($configOptions as $rawKey => $rawVal) {
        $key = strtolower(trim((string) $rawKey));
        $val = is_string($rawVal) ? trim($rawVal) : $rawVal;
        if ($val === '' || $val === null) {
            continue;
        }

        if (preg_match('/^(extra|addon)[ _-]*(balance|credit|credits|amount)/i', $key)) {
            $num = softcents_vsms_parseNumeric($val);
            if ($num > 0) {
                $overrides['extra_balance'] = ($overrides['extra_balance'] ?? 0.0) + $num;
            }
            continue;
        }

        if (preg_match('/(balance|credit|credits|amount|topup|top-up)/i', $key)) {
            $num = softcents_vsms_parseNumeric($val);
            if ($num > 0) {
                $overrides['balance'] = $num;
            }
            continue;
        }

        if (preg_match('/(tariff|plan)/i', $key)) {
            $id = (int) softcents_vsms_parseNumeric($val);
            if ($id > 0) {
                $overrides['tariff_plan_id'] = $id;
            }
            continue;
        }

        if (preg_match('/caller/i', $key)) {
            $ids = preg_split('/[\s,;]+/', (string) $val, -1, PREG_SPLIT_NO_EMPTY);
            foreach ($ids as $id) {
                if (is_numeric($id) && (int) $id > 0) {
                    $overrides['caller_ids'][] = (int) $id;
                }
            }
            continue;
        }

        if (preg_match('/(account[ _-]*type|role)/i', $key)) {
            $v = strtolower((string) $val);
            if (in_array($v, ['user', 'sp', 'ssp'], true)) {
                $overrides['account_type'] = $v;
            }
        }
    }

    return $overrides;
}

function softcents_vsms_collectCallerIds(array $params, array $extraOverrides = []): array
{
    $ids = [];
    $primary = trim((string) ($params['configoption6'] ?? ''));
    if ($primary !== '' && is_numeric($primary) && (int) $primary > 0) {
        $ids[] = (int) $primary;
    }

    $extra = trim((string) ($params['configoption7'] ?? ''));
    if ($extra !== '') {
        foreach (preg_split('/[\s,;]+/', $extra, -1, PREG_SPLIT_NO_EMPTY) as $id) {
            if (is_numeric($id) && (int) $id > 0) {
                $ids[] = (int) $id;
            }
        }
    }

    foreach ($extraOverrides as $id) {
        if ((int) $id > 0) {
            $ids[] = (int) $id;
        }
    }

    return array_values(array_unique($ids));
}

function softcents_vsms_parseNumeric($val): float
{
    if (is_numeric($val)) {
        return (float) $val;
    }

    if (preg_match('/([0-9]+(?:\.[0-9]+)?)/', (string) $val, $m)) {
        return (float) $m[1];
    }

    return 0.0;
}

function softcents_vsms_findLatestPaidInvoiceId(int $serviceId): int
{
    if ($serviceId <= 0) {
        return 0;
    }

    try {
        $invoiceId = Capsule::table('tblinvoiceitems')
            ->join('tblinvoices', 'tblinvoices.id', '=', 'tblinvoiceitems.invoiceid')
            ->where('tblinvoiceitems.relid', $serviceId)
            ->where('tblinvoiceitems.type', 'Hosting')
            ->where('tblinvoices.status', 'Paid')
            ->orderByDesc('tblinvoices.id')
            ->value('tblinvoices.id');

        return (int) ($invoiceId ?: 0);
    } catch (\Throwable $e) {
        return 0;
    }
}

function softcents_vsms_generatePassword(int $length = 12): string
{
    $chars = 'abcdefghjkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    $out = '';
    $max = strlen($chars) - 1;
    for ($i = 0; $i < $length; $i++) {
        $out .= $chars[random_int(0, $max)];
    }
    return $out;
}
