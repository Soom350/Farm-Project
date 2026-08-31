<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->string('password');
            $table->string('full_name');
            $table->string('phone')->nullable();
            $table->string('company_name')->nullable();
            $table->string('locale')->default('fr-FR');
            $table->string('timezone')->default('UTC');
            $table->string('default_shipping_country')->nullable();
            $table->string('default_shipping_line1')->nullable();
            $table->string('default_shipping_line2')->nullable();
            $table->string('default_shipping_city')->nullable();
            $table->string('default_shipping_region')->nullable();
            $table->string('default_shipping_postal_code')->nullable();
            $table->string('default_billing_country')->nullable();
            $table->string('default_billing_line1')->nullable();
            $table->string('default_billing_line2')->nullable();
            $table->string('default_billing_city')->nullable();
            $table->string('default_billing_region')->nullable();
            $table->string('default_billing_postal_code')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->boolean('is_admin')->default(false);
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });

        Schema::create('login_attempts', function (Blueprint $table) {
            $table->id();
            $table->string('email')->nullable();
            $table->string('ip')->nullable();
            $table->boolean('success')->default(false);
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('login_attempts');
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
    }
};
