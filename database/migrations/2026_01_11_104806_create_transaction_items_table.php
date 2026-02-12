<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transaction_items', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->uuid('transaction_id');
            $table->uuid('product_id');
            $table->uuid('stock_batch_id')->nullable(); // wajib terisi untuk sale & void FIFO

            $table->decimal('qty', 15, 3); // signed: - untuk sale, + untuk void / correction in

            $table->decimal('selling_price_snapshot', 15, 2); // harga jual per unit saat itu
            $table->decimal('cost_price_snapshot', 15, 2);    // HPP per unit dari batch FIFO

            $table->decimal('total_cost_snapshot', 15, 2);   // qty * cost_price
            $table->decimal('total_gross_snapshot', 15, 2); // qty * selling_price
            $table->decimal('total_profit_snapshot', 15, 2);

            $table->timestamps();

            $table->index('transaction_id');
            $table->index('product_id');
            $table->index('stock_batch_id');

            $table->foreign('transaction_id')
                ->references('id')
                ->on('transactions')
                ->restrictOnDelete();

            $table->foreign('product_id')
                ->references('id')
                ->on('products')
                ->restrictOnDelete();

            $table->foreign('stock_batch_id')
                ->references('id')
                ->on('stock_batches')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaction_items');
    }
};
