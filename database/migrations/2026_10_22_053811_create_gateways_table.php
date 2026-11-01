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
        Schema::create('gateways', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->string('name')->unique();
            $table->string('proxy');
            $table->unsignedInteger('port')->default(5060);
            $table->string('username')->nullable();
            $table->string('password')->nullable();
            $table->string('realm')->nullable();
            $table->string('from_user')->nullable(); // Outbound Caller ID
            $table->string('from_domain')->nullable();
            $table->boolean('register')->default(true); // false = IP Trunk / Peering, true = Digest Register
            $table->string('register_transport')->default('udp');
            $table->unsignedInteger('expire_seconds')->default(3600);
            $table->unsignedInteger('retry_seconds')->default(30);
            $table->unsignedInteger('ping')->default(25);
            $table->boolean('caller_id_in_from')->default(true);
            $table->boolean('enabled')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gateways');
    }
};
