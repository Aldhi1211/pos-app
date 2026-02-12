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
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->uuid('product_id');
            $table->uuid('outlet_id');
            $table->uuid('stock_batch_id'); // wajib untuk FIFO

            // Arah pergerakan, bukan jenis bisnis
            $table->enum('direction', ['IN', 'OUT']);

            // Selalu positif
            $table->decimal('qty', 15, 3);

            // Snapshot HPP per unit saat movement (untuk audit)
            $table->decimal('cost_per_unit_snapshot', 15, 2)->nullable();

            // Referensi ke transaksi ledger
            $table->uuid('transaction_id')->nullable();

            $table->uuid('performed_by')->nullable();
            $table->timestamp('occurred_at');
            $table->timestamps();

            $table->index(['product_id', 'occurred_at']);
            $table->index(['outlet_id', 'occurred_at']);
            $table->index('transaction_id');

            $table->foreign('product_id')
                ->references('id')
                ->on('products')
                ->restrictOnDelete();

            $table->foreign('outlet_id')
                ->references('id')
                ->on('outlets')
                ->restrictOnDelete();

            $table->foreign('stock_batch_id')
                ->references('id')
                ->on('stock_batches')
                ->restrictOnDelete();

            $table->foreign('transaction_id')
                ->references('id')
                ->on('transactions')
                ->nullOnDelete();

            $table->foreign('performed_by')
                ->references('id')
                ->on('users')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};
