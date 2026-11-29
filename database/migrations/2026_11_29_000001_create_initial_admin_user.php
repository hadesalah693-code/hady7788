<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Neon can abort multi-statement transactions mid-flight, so each statement
     * runs independently (same reason the users table migration opts out).
     */
    public $withinTransaction = false;

    /**
     * One-time bootstrap of the platform administrator.
     *
     * Insert-only: an existing account with this email is never updated.
     * This file is removed in a follow-up commit once the account is verified.
     */
    public function up(): void
    {
        if (! Schema::hasTable('users') || ! Schema::hasColumn('users', 'is_admin')) {
            return;
        }

        DB::table('users')->insertOrIgnore([
            'name' => 'مدير الإمداد',
            'email' => 'admin@el-emdad.com',
            'email_verified_at' => now(),
            'password' => '$2y$12$puO4.N.X0d8YF6SmwRjs8eF5SNOHjU0ygmYZPiTpo4cRBRHn/CTyO',
            'is_admin' => true,
            'account_type' => 'user',
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        // Intentionally empty: a rollback must never delete the admin account.
    }
};
