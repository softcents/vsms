<?php

declare(strict_types=1);

use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PaymentWebhookController;
use Illuminate\Support\Facades\Route;

Route::get("/admin/login", fn () => redirect("/superadmin/login"));
Route::get("/admin", fn () => redirect("/superadmin"));
Route::get("/superman/login", fn () => redirect("/superadmin/login"));
Route::get("/superman", fn () => redirect("/superadmin"));
Route::get("/reseller/login", fn () => redirect("/sp/login"));
Route::get("/reseller", fn () => redirect("/sp"));
Route::get("/subreseller/login", fn () => redirect("/ssp/login"));
Route::get("/subreseller", fn () => redirect("/ssp"));
Route::get("/customer/login", fn () => redirect("/login"));
Route::get("/customer", fn () => redirect("/"));
Route::get("/user/login", fn () => redirect("/login"));

Route::get("/", function () {
    $settingsPath = storage_path("app/landing_page_settings.json");
    $settings = file_exists($settingsPath) ? (json_decode(file_get_contents($settingsPath), true) ?: []) : [];
    return view("welcome", compact("settings"));
})->name("home");
Route::view("/terms", "terms")->name("terms");
Route::view("/docs", "docs")->name("docs");

Route::get("/download-module/{platform}", function (string $platform) {
    $files = [
        "wordpress"  => "whiteinfobd-voice-wordpress.zip",
        "whmcs"      => "whiteinfobd-voice-whmcs.zip",
        "perfex-crm" => "whiteinfobd-voice-perfex.zip",
        "rise-crm"   => "whiteinfobd-voice-rise.zip",
    ];

    if (! isset($files[$platform])) {
        abort(404);
    }

    $path = public_path("downloads/" . $files[$platform]);
    if (! file_exists($path)) {
        abort(404);
    }

    return response()->download($path, $files[$platform], [
        "Content-Type" => "application/zip",
    ]);
})->name("modules.download");

Route::match(["post", "get"], "payments/{gateway}/callback/{deposit}", PaymentController::class)
    ->name("payments.callback")
    ->middleware(["auth"])
    ->whereIn("gateway", ["piprapay"]);

Route::match(["post", "get"], "webhooks/payment/{gateway}", PaymentWebhookController::class)
    ->name("payments.webhook")
    ->whereIn("gateway", ["piprapay"]);

Route::middleware("auth")->get("/dashboard", function () {
    $user = auth()->user();
    if ($user?->isAdmin()) return redirect("/superadmin");
    if ($user?->isDirectSp() || $user?->isSp()) return redirect("/sp");
    if ($user?->isSsp()) return redirect("/ssp");
    return redirect("/");
})->name("dashboard");
