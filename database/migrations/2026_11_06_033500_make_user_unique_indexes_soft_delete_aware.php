<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Email unique partial index
        DB::statement('ALTER TABLE users DROP CONSTRAINT IF EXISTS users_email_unique');
        DB::statement('DROP INDEX IF EXISTS users_email_unique');
        DB::statement('CREATE UNIQUE INDEX users_email_unique ON users (email) WHERE deleted_at IS NULL');

        // 2. Username unique partial index
        DB::statement('ALTER TABLE users DROP CONSTRAINT IF EXISTS users_username_unique');
        DB::statement('DROP INDEX IF EXISTS users_username_unique');
        DB::statement('CREATE UNIQUE INDEX users_username_unique ON users (username) WHERE deleted_at IS NULL');

        // 3. Custom domain unique partial index
        DB::statement('ALTER TABLE users DROP CONSTRAINT IF EXISTS users_custom_domain_unique');
        DB::statement('DROP INDEX IF EXISTS users_custom_domain_unique');
        DB::statement('CREATE UNIQUE INDEX users_custom_domain_unique ON users (custom_domain) WHERE deleted_at IS NULL');

        // 4. Referral code unique partial index
        DB::statement('ALTER TABLE users DROP CONSTRAINT IF EXISTS users_referral_code_unique');
        DB::statement('DROP INDEX IF EXISTS users_referral_code_unique');
        DB::statement('CREATE UNIQUE INDEX users_referral_code_unique ON users (referral_code) WHERE deleted_at IS NULL');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('DROP INDEX IF EXISTS users_email_unique');
        DB::statement('ALTER TABLE users ADD CONSTRAINT users_email_unique UNIQUE (email)');

        DB::statement('DROP INDEX IF EXISTS users_username_unique');
        DB::statement('ALTER TABLE users ADD CONSTRAINT users_username_unique UNIQUE (username)');

        DB::statement('DROP INDEX IF EXISTS users_custom_domain_unique');
        DB::statement('ALTER TABLE users ADD CONSTRAINT users_custom_domain_unique UNIQUE (custom_domain)');

        DB::statement('DROP INDEX IF EXISTS users_referral_code_unique');
        DB::statement('ALTER TABLE users ADD CONSTRAINT users_referral_code_unique UNIQUE (referral_code)');
    }
};
