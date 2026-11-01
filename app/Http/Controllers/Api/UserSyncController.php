<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class UserSyncController extends Controller
{
    public function sync(Request $request)
    {
        $secret = config("services.sync.secret", "WI_SYNC_SECURE_TOKEN_2026");
        if ($request->header("X-Sync-Secret") !== $secret) {
            return response()->json(["error" => "Unauthorized"], 401);
        }

        $validated = $request->validate([
            "name" => "required|string",
            "email" => "required|email",
            "phone" => "nullable|string",
            "password" => "required|string",
            "company_name" => "nullable|string",
            "nid_number" => "nullable|string",
            "username" => "nullable|string",
            "email_verified_at" => "nullable",
            "front_nid" => "nullable|string",
            "back_nid" => "nullable|string",
            "user_photo" => "nullable|string",
            "live_photo" => "nullable|string",
            "trade_license" => "nullable|string",
            "files_data" => "nullable|array",
        ]);

        try {
            // Save base64-transferred document files if provided
            if (!empty($validated["files_data"]) && is_array($validated["files_data"])) {
                foreach ($validated["files_data"] as $field => $fileInfo) {
                    if (!empty($fileInfo["filename"]) && !empty($fileInfo["base64"])) {
                        $binary = base64_decode($fileInfo["base64"]);
                        if ($binary !== false) {
                            Storage::disk("public")->put($fileInfo["filename"], $binary);
                        }
                    }
                }
            }

            // Fallback: If filenames are given but file is not yet stored locally, download from SMS storage
            $docFields = ['front_nid', 'back_nid', 'user_photo', 'live_photo', 'trade_license'];
            foreach ($docFields as $docField) {
                $val = $validated[$docField] ?? null;
                if ($val && ! Storage::disk("public")->exists($val)) {
                    try {
                        $remoteUrl = "https://sms.whiteinfobd.com/storage/" . ltrim($val, "/");
                        $fileResp = \Illuminate\Support\Facades\Http::timeout(8)->get($remoteUrl);
                        if ($fileResp->successful()) {
                            Storage::disk("public")->put($val, $fileResp->body());
                        }
                    } catch (\Throwable $e) {
                        Log::warning("Could not auto-fetch {$docField} from SMS: " . $e->getMessage());
                    }
                }
            }

            $user = User::withoutGlobalScopes()->where("email", $validated["email"])->first();

            $rawUsername = $validated["username"] ?? strstr($validated["email"], "@", true);
            $baseUsername = $rawUsername ?: "user";
            $username = $baseUsername;
            $counter = 1;
            while (User::withoutGlobalScopes()->where("username", $username)->where("id", "!=", $user?->id ?? 0)->exists()) {
                $username = $baseUsername . $counter;
                $counter++;
            }

            if (! $user) {
                $user = new User();
                $user->email = $validated["email"];
            }

            $user->name = $validated["name"];
            $user->phone = $validated["phone"] ?? null;
            $user->password = $validated["password"];
            $user->username = $username;
            $user->company_name = $validated["company_name"] ?? null;
            $user->type = "user";
            $user->status = "approved";
            $user->audio_type = "upload";
            $user->auto_approve_audio = true;
            $user->auto_approve_campaigns = false;
            $user->balance = $user->balance ?? 0;
            $user->pulse_rate = $user->pulse_rate ?? 0;
            $user->pulse_duration = 10;
            $user->email_verified_at = ! empty($validated["email_verified_at"]) ? now() : null;

            // Sync KYC Documents
            if (!empty($validated["front_nid"])) $user->front_nid = $validated["front_nid"];
            if (!empty($validated["back_nid"])) $user->back_nid = $validated["back_nid"];
            if (!empty($validated["user_photo"])) $user->user_photo = $validated["user_photo"];
            if (!empty($validated["live_photo"])) $user->user_photo = $validated["live_photo"];
            if (!empty($validated["trade_license"])) $user->trade_license = $validated["trade_license"];

            $user->saveQuietly();

            return response()->json(["success" => true, "user_id" => $user->id]);
        } catch (\Throwable $e) {
            Log::error("Voice Sync Error: " . $e->getMessage());
            return response()->json(["error" => $e->getMessage()], 500);
        }
    }
}
