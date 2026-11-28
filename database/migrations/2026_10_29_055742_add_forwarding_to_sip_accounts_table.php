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
        Schema::table('sip_accounts', function (Blueprint $table) {
            $table->string('forward_mobile')->nullable()->after('sip_domain');
            $table->boolean('forward_on_offline')->default(true)->after('forward_mobile');
        });
    }

    public function down(): void
    {
        Schema::table('sip_accounts', function (Blueprint $table) {
            $table->dropColumn(['forward_mobile', 'forward_on_offline']);
        });
    }
};
