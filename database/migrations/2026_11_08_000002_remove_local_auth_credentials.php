<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('pending_registrations');
        Schema::dropIfExists('password_reset_tokens');

        Schema::table('users', function ($table) {
            $table->dropColumn('password');
        });
    }

    public function down(): void
    {
        Schema::table('users', function ($table) {
            $table->string('password')->nullable();
        });
    }
};
