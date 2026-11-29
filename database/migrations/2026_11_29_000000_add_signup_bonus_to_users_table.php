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
            $table->decimal('signup_bonus_amount', 15, 4)->default(0)->after('balance');
            $table->timestamp('signup_bonus_granted_at')->nullable()->after('signup_bonus_amount');
            $table->timestamp('signup_bonus_expires_at')->nullable()->after('signup_bonus_granted_at');
            $table->timestamp('signup_bonus_expired_at')->nullable()->after('signup_bonus_expires_at');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'signup_bonus_amount',
                'signup_bonus_granted_at',
                'signup_bonus_expires_at',
                'signup_bonus_expired_at',
            ]);
        });
    }
};
