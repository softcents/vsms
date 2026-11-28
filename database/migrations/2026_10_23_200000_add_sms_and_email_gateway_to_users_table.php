<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            if (! Schema::hasColumn('users', 'is_sms_gateway_active')) {
                $table->boolean('is_sms_gateway_active')->default(false)->after('is_piprapay_active');
            }
            if (! Schema::hasColumn('users', 'sms_require_signup_otp')) {
                $table->boolean('sms_require_signup_otp')->default(true)->after('is_sms_gateway_active');
            }
            if (! Schema::hasColumn('users', 'sms_gateway_settings')) {
                $table->json('sms_gateway_settings')->nullable()->after('sms_require_signup_otp');
            }
            if (! Schema::hasColumn('users', 'is_smtp_active')) {
                $table->boolean('is_smtp_active')->default(false)->after('sms_gateway_settings');
            }
            if (! Schema::hasColumn('users', 'smtp_settings')) {
                $table->json('smtp_settings')->nullable()->after('is_smtp_active');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn([
                'is_sms_gateway_active',
                'sms_require_signup_otp',
                'sms_gateway_settings',
                'is_smtp_active',
                'smtp_settings',
            ]);
        });
    }
};
