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
        Schema::create('sip_accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('caller_id')->nullable()->constrained('callers')->nullOnDelete();
            $table->string('sip_username')->unique();
            $table->string('sip_password');
            $table->string('ip_whitelist')->nullable(); // Optional IP ACL for PBX/Vicidial
            $table->unsignedInteger('max_concurrency')->default(10);
            $table->string('user_context')->default('default');
            $table->string('allowed_codecs')->default('PCMU,PCMA,G729');
            $table->boolean('enabled')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sip_accounts');
    }
};
