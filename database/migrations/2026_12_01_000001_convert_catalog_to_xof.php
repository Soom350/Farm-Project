<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // BCEAO reference rate for 2026-11-30. Historical orders retain their original currency.
        DB::table('products')->whereRaw("UPPER(currency) = 'USD'")->update([
            'price' => DB::raw('ROUND(price * 602.13, 0)'),
            'currency' => 'XOF',
        ]);
        Schema::table('products', function (Blueprint $table) {
            $table->string('currency', 8)->default('XOF')->change();
        });
    }
};
