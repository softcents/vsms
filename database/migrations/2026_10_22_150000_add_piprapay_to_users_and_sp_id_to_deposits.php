<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('piprapay_api_key')->nullable()->after('tariff_plan_id');
            $table->string('piprapay_base_url')->nullable()->after('piprapay_api_key');
            $table->boolean('is_piprapay_active')->default(false)->after('piprapay_base_url');
        });

        Schema::table('deposits', function (Blueprint $table) {
            $table->foreignId('sp_id')->nullable()->after('user_id')->constrained('users')->nullOnDelete();
            $table->index('sp_id');
        });
    }

    public function down(): void
    {
        Schema::table('deposits', function (Blueprint $table) {
            $table->dropForeign(['sp_id']);
            $table->dropColumn('sp_id');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'piprapay_api_key',
                'piprapay_base_url',
                'is_piprapay_active',
            ]);
        });
    }
};
