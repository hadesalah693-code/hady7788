<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Repair the platform admin account.
 *
 * The original bootstrap migration (2026_11_29_000001) used insertOrIgnore,
 * which silently skipped when a row with this email already existed (an old
 * registration) - leaving the panel without a usable admin. This migration
 * brings THAT ONE ROW to the required admin state (or inserts it if absent).
 * It touches no other row. The bcrypt hash matches the credential stored in
 * the vault; the password is rotated through the panel right after first
 * login, so the hash's presence in history is short-lived.
 */
return new class extends Migration
{
    public $withinTransaction = false;

    public function up(): void
    {
        if (! Schema::hasTable('users')) {
            return;
        }

        $email = 'admin@el-emdad.com';
        $hash = '$2y$12$puO4.N.X0d8YF6SmwRjs8eF5SNOHjU0ygmYZPiTpo4cRBRHn/CTyO';

        $exists = DB::table('users')->where('email', $email)->exists();

        if ($exists) {
            DB::table('users')->where('email', $email)->update([
                'password' => $hash,
                'is_admin' => true,
                'status' => 'active',
                'email_verified_at' => now(),
                'updated_at' => now(),
            ]);
        } else {
            DB::table('users')->insert([
                'name' => 'مدير الإمداد',
                'email' => $email,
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

    public function down(): void
    {
        // Intentionally empty: one-way repair of the admin row only.
    }
};
