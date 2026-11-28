<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE users DROP CONSTRAINT IF EXISTS users_type_check');
            DB::statement("ALTER TABLE users ADD CONSTRAINT users_type_check CHECK (type IN ('admin', 'sp', 'ssp', 'user'))");
        } else {
            DB::statement("ALTER TABLE users MODIFY COLUMN type ENUM('admin', 'sp', 'ssp', 'user') NOT NULL DEFAULT 'user'");
        }

        // Convert any existing sub-resellers (type = 'sp' and parent_id IS NOT NULL) to 'ssp'
        DB::table('users')
            ->where('type', 'sp')
            ->whereNotNull('parent_id')
            ->update(['type' => 'ssp']);
    }

    public function down(): void
    {
        DB::table('users')
            ->where('type', 'ssp')
            ->update(['type' => 'sp']);

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE users DROP CONSTRAINT IF EXISTS users_type_check');
            DB::statement("ALTER TABLE users ADD CONSTRAINT users_type_check CHECK (type IN ('admin', 'sp', 'user'))");
        } else {
            DB::statement("ALTER TABLE users MODIFY COLUMN type ENUM('admin', 'sp', 'user') NOT NULL DEFAULT 'user'");
        }
    }
};
