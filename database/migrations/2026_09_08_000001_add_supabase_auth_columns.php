<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('supabase_id', 36)->nullable()->unique();
        });

        Schema::table('pending_registrations', function (Blueprint $table) {
            $table->string('supabase_id', 36)->nullable();
            $table->text('supabase_token_hash')->nullable();
            $table->string('supabase_verify_type', 32)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['supabase_id']);
            $table->dropColumn('supabase_id');
        });

        Schema::table('pending_registrations', function (Blueprint $table) {
            $table->dropColumn(['supabase_id', 'supabase_token_hash', 'supabase_verify_type']);
        });
    }
};
