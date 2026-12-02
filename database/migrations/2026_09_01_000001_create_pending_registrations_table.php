<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pending_registrations', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->string('password');
            $table->string('full_name');
            $table->string('phone')->nullable();
            $table->string('company_name')->nullable();
            $table->string('locale')->default('fr-FR');
            $table->string('default_shipping_line1')->nullable();
            $table->string('default_shipping_city')->nullable();
            $table->string('default_shipping_region')->nullable();
            $table->string('default_shipping_postal_code')->nullable();
            $table->string('default_shipping_country')->nullable();
            $table->timestamp('expires_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pending_registrations');
    }
};
