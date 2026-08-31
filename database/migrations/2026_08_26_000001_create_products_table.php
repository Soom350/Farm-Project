<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('product_id')->unique();
            $table->string('sku')->unique();
            $table->string('name');
            $table->text('short_description')->nullable();
            $table->text('description')->nullable();
            $table->decimal('price', 12, 2);
            $table->string('currency', 8)->default('USD');
            $table->string('unit')->nullable();
            $table->string('availability')->default('in_stock');
            $table->unsignedInteger('stock_qty')->default(0);
            $table->text('category_slugs')->nullable();
            $table->text('tags')->nullable();
            $table->boolean('shipping_eligible')->default(true);
            $table->decimal('weight_kg', 10, 3)->nullable();
            $table->string('image')->nullable();
            $table->text('specs_json')->nullable();
            $table->text('compliance_json')->nullable();
            $table->string('status')->default('active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
