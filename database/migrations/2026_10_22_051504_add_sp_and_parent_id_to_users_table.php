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
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('parent_id')
                ->nullable()
                ->after('id')
                ->constrained('users')
                ->nullOnDelete();
        });

        // Modify enum to include 'sp'
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE users DROP CONSTRAINT IF EXISTS users_type_check');
            DB::statement("ALTER TABLE users ADD CONSTRAINT users_type_check CHECK (type IN ('admin', 'sp', 'user'))");
        } else {
            DB::statement("ALTER TABLE users MODIFY COLUMN type ENUM('admin', 'sp', 'user') NOT NULL DEFAULT 'user'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('parent_id');
        });

        DB::statement("ALTER TABLE users MODIFY COLUMN type ENUM('admin', 'user') NOT NULL DEFAULT 'user'");
    }
};
