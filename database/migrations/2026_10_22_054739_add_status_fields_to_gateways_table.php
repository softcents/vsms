<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('gateways', function (Blueprint $table) {
            $table->boolean('is_online')->default(false)->after('enabled');
            $table->string('last_status')->default('UNKNOWN')->after('is_online');
            $table->string('ping_time')->nullable()->after('last_status');
            $table->timestamp('last_checked_at')->nullable()->after('ping_time');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('gateways', function (Blueprint $table) {
            $table->dropColumn(['is_online', 'last_status', 'ping_time', 'last_checked_at']);
        });
    }
};
