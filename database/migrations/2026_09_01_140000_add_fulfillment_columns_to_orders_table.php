<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->timestamp('stock_decremented_at')->nullable()->after('stripe_payment_intent_id');
            $table->timestamp('placed_mail_sent_at')->nullable()->after('stock_decremented_at');
            $table->timestamp('paid_mail_sent_at')->nullable()->after('placed_mail_sent_at');
            $table->timestamp('shipped_mail_sent_at')->nullable()->after('paid_mail_sent_at');
            $table->timestamp('failed_mail_sent_at')->nullable()->after('shipped_mail_sent_at');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'stock_decremented_at',
                'placed_mail_sent_at',
                'paid_mail_sent_at',
                'shipped_mail_sent_at',
                'failed_mail_sent_at',
            ]);
        });
    }
};
