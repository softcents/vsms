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
            if (! Schema::hasColumn('users', 'user_photo')) {
                $table->string('user_photo')->nullable()->after('avatar_url');
            }
            if (! Schema::hasColumn('users', 'trade_license')) {
                $table->string('trade_license')->nullable()->after('back_nid');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['user_photo', 'trade_license']);
        });
    }
};
