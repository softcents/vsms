<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

final class UserSyncController extends Controller
{
    public function sync(Request $request)
    {
        // Auto-creation of accounts here when created on external platforms (e.g. sms.whiteinfobd.com) has been disabled per user request
        Log::info('Incoming user sync request rejected (feature disabled): '.($request->input('email') ?? 'no-email'));

        return response()->json([
            'success' => false,
            'message' => 'External user auto-creation has been disabled.',
        ], 200);
    }
}
