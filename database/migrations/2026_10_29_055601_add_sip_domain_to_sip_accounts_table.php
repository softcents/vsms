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
            $table->string('sip_domain')->nullable()->after('sip_password');
        });
    }

    public function down(): void
    {
        Schema::table('sip_accounts', function (Blueprint $table) {
            $table->dropColumn('sip_domain');
        });
    }
};
