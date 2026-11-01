<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tariff_plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->unsignedInteger('pulse_duration')->default(10)->comment('Pulse duration in seconds');
            $table->decimal('purchase_rate', 10, 4)->default(0.2000)->comment('Carrier cost / purchase rate per pulse (Admin Only)');
            $table->decimal('selling_rate', 10, 4)->default(0.2500)->comment('Customer billing rate per pulse');
            $table->boolean('is_default')->default(false)->index();
            $table->boolean('enabled')->default(true)->index();
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('tariff_plan_id')
                ->nullable()
                ->after('parent_id')
                ->constrained('tariff_plans')
                ->nullOnDelete();
        });

        // Insert initial default plan
        $planId = DB::table('tariff_plans')->insertGetId([
            'name' => 'Standard Voice Plan',
            'description' => 'Default voice broadcasting tariff plan (10-second pulse).',
            'pulse_duration' => 10,
            'purchase_rate' => 0.2000,
            'selling_rate' => 0.2500,
            'is_default' => true,
            'enabled' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Attach existing users to the default plan
        DB::table('users')->whereNull('tariff_plan_id')->update([
            'tariff_plan_id' => $planId,
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('tariff_plan_id');
        });

        Schema::dropIfExists('tariff_plans');
    }
};
