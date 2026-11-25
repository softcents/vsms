<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Actions\CreditBalance;
use App\Enums\DepositPaymentMethod;
use App\Enums\DepositStatus;
use App\Enums\TransactionType;
use App\Enums\UserStatus;
use App\Enums\UserType;
use App\Http\Controllers\Controller;
use App\Models\Caller;
use App\Models\Deposit;
use App\Models\TariffPlan;
use App\Models\User;
use App\Services\AffiliateService;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Throwable;

final class WhmcsProvisioningController extends Controller
{
    public function __construct(
        private readonly CreditBalance $creditBalance,
    ) {}

    public function ping(Request $request): JsonResponse
    {
        $operator = $this->authorizeOperator($request);

        return response()->json([
            'status' => 'success',
            'platform' => 'vsms.softcents.com',
            'operator' => [
                'id' => $operator->id,
                'name' => $operator->name,
                'username' => $operator->username,
                'email' => $operator->email,
                'type' => $operator->type->value,
                'balance' => (float) $operator->balance,
            ],
            'tariff_plans_count' => $this->scopedTariffPlansQuery($operator)->count(),
            'callers_count' => $this->scopedCallersQuery($operator)->count(),
        ]);
    }

    public function resources(Request $request): JsonResponse
    {
        $operator = $this->authorizeOperator($request);

        $plans = $this->scopedTariffPlansQuery($operator)
            ->orderByDesc('is_default')
            ->orderBy('id')
            ->get(['id', 'name', 'description', 'pulse_duration', 'selling_rate', 'is_default']);

        $callers = $this->scopedCallersQuery($operator)
            ->orderBy('id')
            ->get(['callers.id', 'callers.caller_name', 'callers.caller_number']);

        $accountTypes = match (true) {
            $operator->isAdmin() => [
                ['value' => UserType::User->value, 'label' => 'Customer (user)'],
                ['value' => UserType::Sp->value, 'label' => 'Reseller (sp)'],
                ['value' => UserType::Ssp->value, 'label' => 'Sub-Reseller (ssp)'],
            ],
            $operator->type === UserType::Sp => [
                ['value' => UserType::User->value, 'label' => 'Customer (user)'],
                ['value' => UserType::Ssp->value, 'label' => 'Sub-Reseller (ssp)'],
            ],
            default => [
                ['value' => UserType::User->value, 'label' => 'Customer (user)'],
            ],
        };

        return response()->json([
            'status' => 'success',
            'tariff_plans' => $plans->map(fn (TariffPlan $plan) => [
                'id' => $plan->id,
                'name' => $plan->name,
                'pulse_duration' => (int) $plan->pulse_duration,
                'selling_rate' => (float) $plan->selling_rate,
                'is_default' => (bool) $plan->is_default,
            ])->values(),
            'callers' => $callers->map(fn (Caller $caller) => [
                'id' => $caller->id,
                'caller_name' => $caller->caller_name,
                'caller_number' => $caller->caller_number,
                'label' => "{$caller->caller_name} ({$caller->caller_number})",
            ])->values(),
            'account_types' => $accountTypes,
        ]);
    }

    public function lookup(Request $request): JsonResponse
    {
        $operator = $this->authorizeOperator($request);

        $email = mb_trim((string) $request->query('email', ''));
        $username = mb_trim((string) $request->query('username', ''));

        if ($email === '' && $username === '') {
            return response()->json([
                'status' => 'error',
                'message' => 'Either email or username query parameter is required.',
            ], 422);
        }

        $query = User::query()->whereNull('deleted_at');
        if ($email !== '') {
            $query->whereRaw('LOWER(email) = ?', [mb_strtolower($email)]);
        } else {
            $query->whereRaw('LOWER(username) = ?', [mb_strtolower($username)]);
        }

        $target = $query->first();
        if (! $target) {
            return response()->json([
                'status' => 'error',
                'message' => 'Account not found.',
            ], 404);
        }

        $this->ensureCanManageTarget($operator, $target);

        return response()->json([
            'status' => 'success',
            'user' => $this->formatUserPayload($target),
        ]);
    }

    public function provision(Request $request): JsonResponse
    {
        $operator = $this->authorizeOperator($request);

        $allowedTypes = $this->allowedTargetTypes($operator);
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'company_name' => ['nullable', 'string', 'max:255'],
            'username' => ['nullable', 'string', 'max:100'],
            'password' => ['nullable', 'string', 'min:6', 'max:128'],
            'account_type' => ['nullable', 'string', Rule::in($allowedTypes)],
            'tariff_plan_id' => ['nullable', 'integer'],
            'pulse_rate' => ['nullable', 'numeric', 'min:0.0001'],
            'pulse_duration' => ['nullable', 'integer', 'min:1'],
            'caller_ids' => ['nullable'],
            'initial_balance' => ['nullable', 'numeric', 'min:0'],
            'existing_user_mode' => ['nullable', 'string', Rule::in(['reuse_and_credit', 'error'])],
            'reference' => ['nullable', 'string', 'max:150'],
            'whmcs_service_id' => ['nullable', 'string', 'max:64'],
            'whmcs_client_id' => ['nullable', 'string', 'max:64'],
            'auto_approve_audio' => ['nullable', 'boolean'],
            'auto_approve_campaigns' => ['nullable', 'boolean'],
            'update_password_if_exists' => ['nullable', 'boolean'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();
        $email = mb_strtolower(mb_trim((string) $data['email']));
        $accountType = UserType::from($data['account_type'] ?? UserType::User->value);
        $initialBalance = round((float) ($data['initial_balance'] ?? 0), 4);
        $existingMode = $data['existing_user_mode'] ?? 'reuse_and_credit';
        $reference = isset($data['reference']) ? mb_trim((string) $data['reference']) : null;

        $tariffPlan = $this->resolveTariffPlan(
            $operator,
            isset($data['tariff_plan_id']) ? (int) $data['tariff_plan_id'] : null,
            explicit: array_key_exists('tariff_plan_id', $data) && $data['tariff_plan_id'] !== null && (int) $data['tariff_plan_id'] > 0
        );

        $callerIds = $this->resolveAllowedCallerIds($operator, $data['caller_ids'] ?? null);

        $existingUser = User::query()
            ->whereNull('deleted_at')
            ->whereRaw('LOWER(email) = ?', [$email])
            ->first();

        if ($existingUser) {
            if ($existingMode === 'error') {
                return response()->json([
                    'status' => 'error',
                    'message' => "An account with email {$email} already exists.",
                ], 409);
            }

            $this->ensureCanManageTarget($operator, $existingUser);

            $creditResult = null;
            DB::transaction(function () use ($operator, $existingUser, $data, $tariffPlan, $callerIds, $initialBalance, $reference, &$creditResult): void {
                $updates = [];
                if ($existingUser->status !== UserStatus::Approved) {
                    $updates['status'] = UserStatus::Approved;
                }
                if (! empty($data['tariff_plan_id']) && $tariffPlan) {
                    $updates['tariff_plan_id'] = $tariffPlan->id;
                    $updates['pulse_rate'] = isset($data['pulse_rate']) ? (float) $data['pulse_rate'] : (float) $tariffPlan->selling_rate;
                    $updates['pulse_duration'] = isset($data['pulse_duration']) ? (int) $data['pulse_duration'] : (int) $tariffPlan->pulse_duration;
                } else {
                    if (isset($data['pulse_rate'])) {
                        $updates['pulse_rate'] = (float) $data['pulse_rate'];
                    }
                    if (isset($data['pulse_duration'])) {
                        $updates['pulse_duration'] = (int) $data['pulse_duration'];
                    }
                }
                if (! empty($data['password']) && ! empty($data['update_password_if_exists'])) {
                    $updates['password'] = $data['password'];
                }

                if ($updates !== []) {
                    $existingUser->update($updates);
                }

                if ($callerIds !== []) {
                    $existingUser->callers()->syncWithoutDetaching($callerIds);
                }

                if ($initialBalance > 0) {
                    $svcNote = ! empty($data['whmcs_service_id']) ? " (WHMCS Service #{$data['whmcs_service_id']})" : '';
                    $creditResult = $this->performBalanceCredit(
                        operator: $operator,
                        target: $existingUser,
                        amount: $initialBalance,
                        reference: $reference,
                        description: 'WHMCS order balance credit'.$svcNote,
                        meta: [
                            'whmcs_service_id' => $data['whmcs_service_id'] ?? null,
                            'whmcs_client_id' => $data['whmcs_client_id'] ?? null,
                        ],
                    );
                }
            });

            $existingUser->refresh();

            return response()->json([
                'status' => 'success',
                'created' => false,
                'message' => 'Existing Voice SMS account linked and updated.',
                'credit' => $creditResult,
                'user' => $this->formatUserPayload($existingUser),
                'portal_url' => url('/login'),
            ], 200);
        }

        $plainPassword = ! empty($data['password']) ? (string) $data['password'] : Str::password(12);
        $requestedUsername = ! empty($data['username']) ? Str::slug((string) $data['username'], '-') : null;
        if ($requestedUsername !== null && $requestedUsername !== '') {
            $usernameExists = User::query()
                ->whereNull('deleted_at')
                ->whereRaw('LOWER(username) = ?', [mb_strtolower($requestedUsername)])
                ->exists();
            if ($usernameExists) {
                $requestedUsername = User::generateUniqueUsername($requestedUsername, $email);
            }
        } else {
            $requestedUsername = User::generateUniqueUsername((string) $data['name'], $email);
        }

        $creditResult = null;
        /** @var User $newUser */
        $newUser = DB::transaction(function () use (
            $operator,
            $data,
            $email,
            $requestedUsername,
            $plainPassword,
            $accountType,
            $tariffPlan,
            $callerIds,
            $initialBalance,
            $reference,
            &$creditResult
        ): User {
            $user = User::create([
                'name' => mb_trim((string) $data['name']),
                'email' => $email,
                'username' => $requestedUsername,
                'phone' => ! empty($data['phone']) ? mb_trim((string) $data['phone']) : null,
                'company_name' => ! empty($data['company_name']) ? mb_trim((string) $data['company_name']) : null,
                'password' => $plainPassword,
                'type' => $accountType,
                'status' => UserStatus::Approved,
                'parent_id' => $operator->isAdmin() ? null : $operator->id,
                'tariff_plan_id' => $tariffPlan?->id,
                'pulse_rate' => isset($data['pulse_rate'])
                    ? (float) $data['pulse_rate']
                    : (float) ($tariffPlan?->selling_rate ?? 0.20),
                'pulse_duration' => isset($data['pulse_duration'])
                    ? (int) $data['pulse_duration']
                    : (int) ($tariffPlan?->pulse_duration ?? 30),
                'balance' => 0,
                'audio_type' => 'both',
                'auto_approve_audio' => array_key_exists('auto_approve_audio', $data) ? (bool) $data['auto_approve_audio'] : true,
                'auto_approve_campaigns' => array_key_exists('auto_approve_campaigns', $data) ? (bool) $data['auto_approve_campaigns'] : true,
                'email_verified_at' => now(),
            ]);

            if ($callerIds !== []) {
                $user->callers()->syncWithoutDetaching($callerIds);
            }

            if ($initialBalance > 0) {
                $svcNote = ! empty($data['whmcs_service_id']) ? " (WHMCS Service #{$data['whmcs_service_id']})" : '';
                $creditResult = $this->performBalanceCredit(
                    operator: $operator,
                    target: $user,
                    amount: $initialBalance,
                    reference: $reference,
                    description: 'Initial balance from WHMCS order'.$svcNote,
                    meta: [
                        'whmcs_service_id' => $data['whmcs_service_id'] ?? null,
                        'whmcs_client_id' => $data['whmcs_client_id'] ?? null,
                    ],
                );
            }

            return $user;
        });

        $newUser->refresh();

        return response()->json([
            'status' => 'success',
            'created' => true,
            'message' => 'Voice SMS account provisioned successfully.',
            'credit' => $creditResult,
            'user' => $this->formatUserPayload($newUser),
            'portal_url' => url('/login'),
        ], 201);
    }

    public function show(Request $request, int $userId): JsonResponse
    {
        $operator = $this->authorizeOperator($request);
        $target = $this->resolveTargetUser($operator, $userId);

        return response()->json([
            'status' => 'success',
            'user' => $this->formatUserPayload($target),
        ]);
    }

    public function credit(Request $request, int $userId): JsonResponse
    {
        $operator = $this->authorizeOperator($request);
        $target = $this->resolveTargetUser($operator, $userId);

        $validator = Validator::make($request->all(), [
            'amount' => ['required', 'numeric', 'min:0.01'],
            'reference' => ['nullable', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:255'],
            'whmcs_service_id' => ['nullable', 'string', 'max:64'],
            'whmcs_invoice_id' => ['nullable', 'string', 'max:64'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();
        $amount = round((float) $data['amount'], 4);
        $reference = isset($data['reference']) ? mb_trim((string) $data['reference']) : null;
        $description = ! empty($data['description'])
            ? mb_trim((string) $data['description'])
            : 'WHMCS balance credit';

        $creditResult = DB::transaction(fn () => $this->performBalanceCredit(
            operator: $operator,
            target: $target,
            amount: $amount,
            reference: $reference,
            description: $description,
            meta: [
                'whmcs_service_id' => $data['whmcs_service_id'] ?? null,
                'whmcs_invoice_id' => $data['whmcs_invoice_id'] ?? null,
            ],
        ));

        $target->refresh();

        return response()->json([
            'status' => 'success',
            'message' => ($creditResult['idempotent'] ?? false)
                ? 'Balance already credited for this reference.'
                : 'Balance credited successfully.',
            'credit' => $creditResult,
            'user' => $this->formatUserPayload($target),
        ]);
    }

    public function suspend(Request $request, int $userId): JsonResponse
    {
        $operator = $this->authorizeOperator($request);
        $target = $this->resolveTargetUser($operator, $userId);

        $target->update(['status' => UserStatus::Banned]);

        return response()->json([
            'status' => 'success',
            'message' => 'Account suspended successfully.',
            'user' => $this->formatUserPayload($target->fresh()),
        ]);
    }

    public function unsuspend(Request $request, int $userId): JsonResponse
    {
        $operator = $this->authorizeOperator($request);
        $target = $this->resolveTargetUser($operator, $userId);

        $target->update(['status' => UserStatus::Approved]);

        return response()->json([
            'status' => 'success',
            'message' => 'Account unsuspended successfully.',
            'user' => $this->formatUserPayload($target->fresh()),
        ]);
    }

    public function terminate(Request $request, int $userId): JsonResponse
    {
        $operator = $this->authorizeOperator($request);
        $target = $this->resolveTargetUser($operator, $userId);

        $softDelete = $request->boolean('soft_delete', true);

        DB::transaction(function () use ($target, $softDelete): void {
            $target->tokens()->delete();
            $target->update(['status' => UserStatus::Banned]);
            if ($softDelete) {
                $target->delete();
            }
        });

        return response()->json([
            'status' => 'success',
            'message' => 'Account terminated successfully.',
        ]);
    }

    public function changePackage(Request $request, int $userId): JsonResponse
    {
        $operator = $this->authorizeOperator($request);
        $target = $this->resolveTargetUser($operator, $userId);

        $allowedTypes = $this->allowedTargetTypes($operator);
        $validator = Validator::make($request->all(), [
            'account_type' => ['nullable', 'string', Rule::in($allowedTypes)],
            'tariff_plan_id' => ['nullable', 'integer'],
            'pulse_rate' => ['nullable', 'numeric', 'min:0.0001'],
            'pulse_duration' => ['nullable', 'integer', 'min:1'],
            'caller_ids' => ['nullable'],
            'sync_callers' => ['nullable', 'boolean'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();
        $tariffPlan = $this->resolveTariffPlan(
            $operator,
            isset($data['tariff_plan_id']) ? (int) $data['tariff_plan_id'] : null,
            explicit: array_key_exists('tariff_plan_id', $data) && $data['tariff_plan_id'] !== null && (int) $data['tariff_plan_id'] > 0
        );
        $callerIds = $this->resolveAllowedCallerIds($operator, $data['caller_ids'] ?? null);

        DB::transaction(function () use ($target, $data, $tariffPlan, $callerIds): void {
            $updates = [];
            if (! empty($data['account_type'])) {
                $updates['type'] = UserType::from($data['account_type']);
            }
            if (! empty($data['tariff_plan_id']) && $tariffPlan) {
                $updates['tariff_plan_id'] = $tariffPlan->id;
                $updates['pulse_rate'] = isset($data['pulse_rate']) ? (float) $data['pulse_rate'] : (float) $tariffPlan->selling_rate;
                $updates['pulse_duration'] = isset($data['pulse_duration']) ? (int) $data['pulse_duration'] : (int) $tariffPlan->pulse_duration;
            } else {
                if (isset($data['pulse_rate'])) {
                    $updates['pulse_rate'] = (float) $data['pulse_rate'];
                }
                if (isset($data['pulse_duration'])) {
                    $updates['pulse_duration'] = (int) $data['pulse_duration'];
                }
            }

            if ($updates !== []) {
                $target->update($updates);
            }

            if (array_key_exists('caller_ids', $data)) {
                if (! empty($data['sync_callers'])) {
                    $target->callers()->sync($callerIds);
                } elseif ($callerIds !== []) {
                    $target->callers()->syncWithoutDetaching($callerIds);
                }
            }
        });

        return response()->json([
            'status' => 'success',
            'message' => 'Package updated successfully.',
            'user' => $this->formatUserPayload($target->fresh()),
        ]);
    }

    public function changePassword(Request $request, int $userId): JsonResponse
    {
        $operator = $this->authorizeOperator($request);
        $target = $this->resolveTargetUser($operator, $userId);

        $validator = Validator::make($request->all(), [
            'password' => ['required', 'string', 'min:6', 'max:128'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors(),
            ], 422);
        }

        $target->update([
            'password' => $validator->validated()['password'],
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Password updated successfully.',
        ]);
    }

    private function authorizeOperator(Request $request): User
    {
        /** @var User|null $user */
        $user = $request->user();

        if (! $user) {
            throw new HttpResponseException(response()->json([
                'status' => 'error',
                'message' => 'Unauthenticated.',
            ], 401));
        }

        if ($user->status !== UserStatus::Approved) {
            throw new HttpResponseException(response()->json([
                'status' => 'error',
                'message' => 'Operator account is not active.',
            ], 403));
        }

        if (! $user->isAdmin() && ! $user->isSp()) {
            throw new HttpResponseException(response()->json([
                'status' => 'error',
                'message' => 'Only Admin or Reseller accounts are authorized to use WHMCS provisioning endpoints.',
            ], 403));
        }

        return $user;
    }

    private function resolveTargetUser(User $operator, int $userId): User
    {
        $target = User::query()->whereNull('deleted_at')->find($userId);

        if (! $target) {
            throw new HttpResponseException(response()->json([
                'status' => 'error',
                'message' => 'Voice SMS account not found.',
            ], 404));
        }

        $this->ensureCanManageTarget($operator, $target);

        return $target;
    }

    private function ensureCanManageTarget(User $operator, User $target): void
    {
        if ($target->isAdmin()) {
            throw new HttpResponseException(response()->json([
                'status' => 'error',
                'message' => 'Administrator accounts cannot be modified via WHMCS provisioning.',
            ], 403));
        }

        if (! $operator->isAdmin() && $target->parent_id !== $operator->id) {
            throw new HttpResponseException(response()->json([
                'status' => 'error',
                'message' => 'You are not authorized to manage this Voice SMS account.',
            ], 403));
        }
    }

    /**
     * @return list<string>
     */
    private function allowedTargetTypes(User $operator): array
    {
        if ($operator->isAdmin()) {
            return [UserType::User->value, UserType::Sp->value, UserType::Ssp->value];
        }

        if ($operator->type === UserType::Sp) {
            return [UserType::User->value, UserType::Ssp->value];
        }

        return [UserType::User->value];
    }

    private function scopedTariffPlansQuery(User $operator)
    {
        return TariffPlan::query()
            ->where('enabled', true)
            ->when(! $operator->isAdmin(), function ($q) use ($operator) {
                $q->where(fn ($sub) => $sub->where('user_id', $operator->id)->orWhereNull('user_id'));
            });
    }

    private function scopedCallersQuery(User $operator)
    {
        if ($operator->isAdmin()) {
            return Caller::query()->where('enabled', true);
        }

        return $operator->callers()->where('callers.enabled', true);
    }

    private function resolveTariffPlan(User $operator, ?int $planId, bool $explicit = false): ?TariffPlan
    {
        if ($planId !== null && $planId > 0) {
            $plan = $this->scopedTariffPlansQuery($operator)->where('id', $planId)->first();
            if (! $plan && $explicit) {
                throw new HttpResponseException(response()->json([
                    'status' => 'error',
                    'message' => "Tariff plan #{$planId} not found or not available to your account.",
                ], 422));
            }

            return $plan;
        }

        return $this->scopedTariffPlansQuery($operator)
            ->orderByRaw('user_id IS NOT NULL DESC')
            ->orderByDesc('is_default')
            ->first();
    }

    /**
     * @return list<int>
     */
    private function resolveAllowedCallerIds(User $operator, mixed $rawCallerIds): array
    {
        if ($rawCallerIds === null || $rawCallerIds === '' || $rawCallerIds === []) {
            return [];
        }

        $ids = is_array($rawCallerIds)
            ? $rawCallerIds
            : preg_split('/[\s,;]+/', (string) $rawCallerIds, -1, PREG_SPLIT_NO_EMPTY);

        $ids = array_values(array_unique(array_filter(array_map('intval', $ids), fn (int $id) => $id > 0)));
        if ($ids === []) {
            return [];
        }

        return $this->scopedCallersQuery($operator)
            ->whereIn('callers.id', $ids)
            ->pluck('callers.id')
            ->map(fn ($id) => (int) $id)
            ->all();
    }

    /**
     * @param  array<string, mixed>  $meta
     * @return array<string, mixed>
     */
    private function performBalanceCredit(
        User $operator,
        User $target,
        float $amount,
        ?string $reference,
        string $description,
        array $meta = [],
    ): array {
        $txRef = ($reference !== null && $reference !== '')
            ? 'whmcs_'.$operator->id.'_'.mb_substr($reference, 0, 160)
            : null;

        if ($txRef !== null) {
            $existing = Deposit::withTrashed()->where('transaction_id', $txRef)->first();
            if ($existing) {
                return [
                    'credited' => false,
                    'idempotent' => true,
                    'deposit_id' => $existing->id,
                    'amount' => (float) $existing->amount,
                    'balance' => (float) $target->fresh()->balance,
                ];
            }
        }

        if (! $operator->isAdmin()) {
            /** @var User $lockedOp */
            $lockedOp = User::query()->whereKey($operator->id)->lockForUpdate()->firstOrFail();
            $opBefore = (float) $lockedOp->balance;

            if ($opBefore < $amount) {
                throw new HttpResponseException(response()->json([
                    'status' => 'error',
                    'message' => "Insufficient reseller wallet balance. Required: {$amount} BDT, Available: {$opBefore} BDT.",
                ], 422));
            }

            $opAfter = $opBefore - $amount;
            $lockedOp->update(['balance' => $opAfter]);

            $lockedOp->transactions()->create([
                'type' => TransactionType::Debit,
                'amount' => $amount,
                'balance_before' => $opBefore,
                'balance_after' => $opAfter,
                'currency' => 'BDT',
                'description' => "WHMCS balance transfer to #{$target->id} ({$target->username})",
            ]);
        }

        $deposit = $target->deposits()->create([
            'sp_id' => $operator->isAdmin() ? null : $operator->id,
            'amount' => $amount,
            'currency' => 'BDT',
            'payment_method' => DepositPaymentMethod::Manual,
            'status' => DepositStatus::Completed,
            'transaction_id' => $txRef,
            'paid_at' => now(),
            'meta' => array_filter([
                'source' => 'whmcs',
                'operator_id' => $operator->id,
                'reference' => $reference,
                ...$meta,
            ], fn ($v) => $v !== null),
        ]);

        $transaction = $this->creditBalance->handle($target, $amount, $deposit, $description);

        try {
            app(AffiliateService::class)->processDepositCommission($deposit);
        } catch (Throwable) {
            // Do not fail provisioning if affiliate notification fails.
        }

        return [
            'credited' => true,
            'idempotent' => false,
            'deposit_id' => $deposit->id,
            'transaction_id' => $transaction->id,
            'amount' => $amount,
            'balance' => (float) $target->fresh()->balance,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function formatUserPayload(User $user): array
    {
        $user->loadMissing(['tariffPlan:id,name,pulse_duration,selling_rate', 'callers:id,caller_name,caller_number']);

        return [
            'id' => $user->id,
            'name' => $user->name,
            'username' => $user->username,
            'email' => $user->email,
            'phone' => $user->phone,
            'company_name' => $user->company_name,
            'type' => $user->type->value,
            'status' => $user->status->value,
            'balance' => (float) $user->balance,
            'pulse_rate' => (float) $user->pulse_rate,
            'pulse_duration' => (int) $user->pulse_duration,
            'tariff_plan_id' => $user->tariff_plan_id,
            'tariff_plan' => $user->tariffPlan ? [
                'id' => $user->tariffPlan->id,
                'name' => $user->tariffPlan->name,
                'pulse_duration' => (int) $user->tariffPlan->pulse_duration,
                'selling_rate' => (float) $user->tariffPlan->selling_rate,
            ] : null,
            'callers' => $user->callers->map(fn (Caller $caller) => [
                'id' => $caller->id,
                'caller_name' => $caller->caller_name,
                'caller_number' => $caller->caller_number,
            ])->values()->all(),
            'parent_id' => $user->parent_id,
            'created_at' => $user->created_at?->toIso8601String(),
        ];
    }
}
