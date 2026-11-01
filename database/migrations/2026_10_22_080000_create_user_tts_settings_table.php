<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('user_tts_settings')) {
            Schema::create('user_tts_settings', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
                $table->string('default_engine')->default('azure');
                $table->text('azure_key')->nullable();
                $table->string('azure_region')->nullable()->default('southeastasia');
                $table->text('google_api_key')->nullable();
                $table->text('elevenlabs_api_key')->nullable();
                $table->string('elevenlabs_model_id')->default('eleven_multilingual_v2');
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('user_tts_settings');
    }
};
