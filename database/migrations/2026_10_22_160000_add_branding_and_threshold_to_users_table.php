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
            $table->string('brand_name')->nullable()->after('company_name');
            $table->string('support_phone')->nullable()->after('brand_name');
            $table->string('support_email')->nullable()->after('support_phone');
            $table->text('brand_announcement')->nullable()->after('support_email');
            $table->decimal('low_balance_threshold', 10, 2)->default(50.00)->after('balance');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'brand_name',
                'support_phone',
                'support_email',
                'brand_announcement',
                'low_balance_threshold',
            ]);
        });
    }
};
