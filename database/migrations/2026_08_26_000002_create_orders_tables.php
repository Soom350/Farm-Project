<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_ref')->unique();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->string('status');
            $table->string('currency', 8);
            $table->decimal('subtotal', 12, 2);
            $table->decimal('shipping', 12, 2);
            $table->decimal('taxes', 12, 2);
            $table->decimal('tax_rate', 8, 4);
            $table->decimal('total', 12, 2);
            $table->string('shipping_country');
            $table->string('shipping_line1');
            $table->string('shipping_line2')->nullable();
            $table->string('shipping_city');
            $table->string('shipping_region')->nullable();
            $table->string('shipping_postal_code');
            $table->string('delivery_method');
            $table->string('delivery_estimate_days');
            $table->string('payment_method');
            $table->string('payment_card_last4')->nullable();
            $table->string('stripe_checkout_session_id')->nullable();
            $table->string('stripe_payment_intent_id')->nullable();
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('sku');
            $table->string('name');
            $table->string('unit')->nullable();
            $table->decimal('unit_price', 12, 2);
            $table->unsignedInteger('qty');
            $table->decimal('line_total', 12, 2);
            $table->timestamps();
        });

        Schema::create('order_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('document_type');
            $table->string('file_path', 512);
            $table->timestamp('generated_at')->nullable();
            $table->unique(['order_id', 'document_type']);
            $table->index('order_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_documents');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};
