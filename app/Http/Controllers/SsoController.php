<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

final class SsoController extends Controller
{
    /**
     * Generate a one-time Single Sign-On (SSO) token.
     * Called by WHMCS backend using Bearer API Token.
     */
    public function generateToken(Request $request): JsonResponse
    {
        $authUser = $request->user();
        if (! $authUser) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthenticated',
            ], 401);
        }

        $targetUser = $authUser;
        $requestedTarget = $request->filled('user_id') || $request->filled('username') || $request->filled('email');

        // If caller is admin/reseller and requested a specific client
        if ($requestedTarget) {
            if (! $authUser->isAdmin() && ! $authUser->isSp()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Only Admin or Reseller accounts can generate SSO links for other users.',
                ], 403);
            }

            $query = User::query()->whereNull('deleted_at');
            if ($request->filled('user_id')) {
                $query->where('id', $request->input('user_id'));
            } elseif ($request->filled('username')) {
                $query->whereRaw('LOWER(username) = ?', [mb_strtolower((string) $request->input('username'))]);
            } elseif ($request->filled('email')) {
                $query->whereRaw('LOWER(email) = ?', [mb_strtolower((string) $request->input('email'))]);
            }

            $found = $query->first();
            if (! $found) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Target user account not found.',
                ], 404);
            }

            if (! $authUser->isAdmin() && $found->id !== $authUser->id && $found->parent_id !== $authUser->id) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'You are not authorized to access this user account.',
                ], 403);
            }

            $targetUser = $found;
        }

        if ($targetUser->status === UserStatus::Banned) {
            return response()->json([
                'status' => 'error',
                'message' => 'Target user account is suspended.',
            ], 403);
        }

        // Generate 64-char one-time token
        $token = Str::random(64);
        $cacheKey = 'vsms_sso_'.$token;

        Cache::put($cacheKey, [
            'user_id' => $targetUser->id,
            'created_at' => now()->timestamp,
        ], 120); // 120 seconds TTL

        $ssoUrl = url('/sso?token='.$token);

        return response()->json([
            'status' => 'success',
            'user' => [
                'id' => $targetUser->id,
                'name' => $targetUser->name,
                'username' => $targetUser->username,
                'email' => $targetUser->email,
                'type' => $targetUser->type->value ?? (string) $targetUser->type,
            ],
            'sso_url' => $ssoUrl,
            'expires_in' => 120,
        ]);
    }

    /**
     * Single Sign-On Receiver.
     * Consumes one-time token, authenticates target user, and redirects to dashboard.
     */
    public function login(Request $request): RedirectResponse
    {
        $token = (string) ($request->query('token') ?? $request->query('key') ?? '');
        if (empty($token) || mb_strlen($token) < 32) {
            return redirect('/login')->with('error', 'Invalid SSO token.');
        }

        $cacheKey = 'vsms_sso_'.$token;
        $data = Cache::pull($cacheKey); // Strictly one-time use!

        if (! $data || empty($data['user_id'])) {
            return redirect('/login')->with('error', 'SSO token has expired or has already been used.');
        }

        $user = User::find($data['user_id']);
        if (! $user || $user->trashed()) {
            return redirect('/login')->with('error', 'User account not found or suspended.');
        }

        // Clean out any existing session (prevents superadmin or old session bleed)
        if (Auth::guard('web')->check()) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        // Log in as the intended target user
        Auth::guard('web')->login($user, true);
        $request->session()->regenerate();

        // Target portal routing
        $redirectUrl = match (true) {
            $user->isAdmin() => '/superadmin',
            $user->isSsp() => '/ssp',
            $user->isDirectSp() || $user->isSp() => '/sp',
            default => '/dashboard',
        };

        return redirect($redirectUrl);
    }
}
