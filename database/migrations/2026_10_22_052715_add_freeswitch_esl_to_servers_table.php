<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('servers', function (Blueprint $table) {
            $table->string('server_type')->default('freeswitch')->after('name');
            $table->string('esl_host')->default('127.0.0.1')->after('server_type');
            $table->unsignedInteger('esl_port')->default(8021)->after('esl_host');
            $table->text('esl_password')->nullable()->after('esl_port');

            // Make old Asterisk columns nullable
            $table->string('ari_scheme')->nullable()->change();
            $table->string('ari_host')->nullable()->change();
            $table->string('ari_port')->nullable()->change();
            $table->string('ari_username')->nullable()->change();
            $table->text('ari_password')->nullable()->change();
            $table->string('database_host')->nullable()->change();
            $table->unsignedInteger('database_port')->nullable()->change();
            $table->string('database_username')->nullable()->change();
            $table->text('database_password')->nullable()->change();
        });

        // Update Server 69 to Docker FreeSWITCH
        DB::table('servers')->updateOrInsert(
            ['id' => 69],
            [
                'name' => 'Docker FreeSWITCH (Core)',
                'server_type' => 'freeswitch',
                'esl_host' => '127.0.0.1',
                'esl_port' => 8021,
                'esl_password' => Crypt::encryptString('ClueCon'),
                'max_concurrency' => 1000,
                'enabled' => true,
                'connected' => true,
                'updated_at' => now(),
            ]
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('servers', function (Blueprint $table) {
            $table->dropColumn(['server_type', 'esl_host', 'esl_port', 'esl_password']);
        });
    }
};
