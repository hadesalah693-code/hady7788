<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * TEMPORARY diagnostics + admin repair. Publicly visible marker rows in
 * governorates (prefix diag-) exist for one deploy cycle only and are
 * removed by the follow-up cleanup migration. They encode, by their
 * presence in the public governorate dropdown:
 *   diag-run        - this migration executed at boot
 *   diag-admin-yes  - a users row with email admin@el-emdad.com exists
 *   diag-admin-no   - no such row
 *   diag-pw-ok      - that row stores a 60-char $2y$ bcrypt hash
 *   diag-pw-bad     - it stores something else
 * The repair block then forces the admin row to the required state
 * (same as 2026_11_29_000003), touching only that one row.
 */
return new class extends Migration
{
    public $withinTransaction = false;

    public function up(): void
    {
        if (! Schema::hasTable('governorates')) {
            return;
        }

        $now = now();
        $markers = ['diag-run'];

        $pw = null;
        $exists = false;
        if (Schema::hasTable('users')) {
            $pw = DB::table('users')->where('email', 'admin@el-emdad.com')->value('password');
            $exists = $pw !== null;
        }

        $markers[] = $exists ? 'diag-admin-yes' : 'diag-admin-no';
        if ($exists) {
            $markers[] = (strlen($pw) === 60 && str_starts_with($pw, '$2y$')) ? 'diag-pw-ok' : 'diag-pw-bad';
        }

        foreach ($markers as $slug) {
            DB::table('governorates')->insertOrIgnore([
                'slug' => $slug,
                'name_ar' => $slug,
                'name_en' => $slug,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // Repair the single admin row (same as migration 000003).
        if (Schema::hasTable('users')) {
            $hash = '$2y$12$puO4.N.X0d8YF6SmwRjs8eF5SNOHjU0ygmYZPiTpo4cRBRHn/CTyO';
            if ($exists) {
                DB::table('users')->where('email', 'admin@el-emdad.com')->update([
                    'password' => $hash,
                    'is_admin' => true,
                    'status' => 'active',
                    'email_verified_at' => now(),
                    'updated_at' => now(),
                ]);
            } else {
                DB::table('users')->insertOrIgnore([
                    'name' => 'مدير الإمداد',
                    'email' => 'admin@el-emdad.com',
                    'password' => $hash,
                    'is_admin' => true,
                    'account_type' => 'user',
                    'status' => 'active',
                    'email_verified_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        // Intentionally empty; diag markers are removed by the cleanup migration.
    }
};
