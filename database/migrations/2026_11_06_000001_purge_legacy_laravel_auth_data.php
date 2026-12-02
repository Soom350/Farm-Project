<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Supabase Auth is the sole identity provider. Local identities, their
     * password-reset tokens, pending credentials, and related order history
     * must not survive the cutover.
     */
    public function up(): void
    {
        DB::transaction(function () {
            DB::table('orders')->delete();
            DB::table('pending_registrations')->delete();
            DB::table('password_reset_tokens')->delete();
            DB::table('users')->delete();
        });
    }

    public function down(): void
    {
        // Intentionally irreversible: deleted identity and commercial data
        // cannot be reconstructed safely from a schema rollback.
    }
};
