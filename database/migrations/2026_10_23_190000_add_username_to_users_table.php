<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'username')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('username', 100)->nullable()->unique()->after('name');
            });
        }

        // Backfill existing users (Superadmin, SP, Customer) with unique usernames
        $users = DB::table('users')->orderBy('id')->get();
        $used = [];

        foreach ($users as $user) {
            if (! empty($user->username)) {
                $used[strtolower($user->username)] = true;
                continue;
            }

            $base = Str::slug((string) $user->name, '-');
            if ($base === '') {
                $base = Str::slug(explode('@', (string) $user->email)[0] ?? '', '-');
            }
            if ($base === '' || in_array($base, ['login', 'register', 'admin', 'sp', 'user', 'dashboard', 'api', 'payments', 'webhooks', 'terms', 'auth', 'livewire', 'storage', 'build'], true)) {
                if ($user->type === 'admin' && ! isset($used['superadmin'])) {
                    $base = 'superadmin';
                } elseif ($user->type === 'sp') {
                    $base = ($base !== '' ? $base : 'sp') . '-' . $user->id;
                } else {
                    $base = ($base !== '' ? $base : 'user') . '-' . $user->id;
                }
            }

            $candidate = $base;
            $counter = 1;
            while (isset($used[strtolower($candidate)]) || DB::table('users')->where('username', $candidate)->where('id', '!=', $user->id)->exists()) {
                $candidate = $base . '-' . ($counter === 1 ? $user->id : $user->id . '-' . $counter);
                $counter++;
            }

            $used[strtolower($candidate)] = true;

            DB::table('users')->where('id', $user->id)->update([
                'username' => $candidate,
            ]);
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'username')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropUnique(['username']);
                $table->dropColumn('username');
            });
        }
    }
};
