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
        Schema::create('stock_batches', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->uuid('product_id');
            $table->uuid('outlet_id');

            $table->decimal('qty_in', 15, 3);        // jumlah masuk batch ini
            $table->decimal('qty_remaining', 15, 3); // sisa yang belum terpakai (FIFO pointer)
            $table->decimal('cost_per_unit', 15, 2); // HPP per unit untuk batch ini

            $table->timestamp('received_at');       // waktu barang diterima (urutan FIFO)
            $table->timestamps();

            $table->index(['product_id', 'received_at']);
            $table->index(['outlet_id', 'received_at']);

            $table->foreign('product_id')
                ->references('id')
                ->on('products')
                ->cascadeOnDelete();

            $table->foreign('outlet_id')
                ->references('id')
                ->on('outlets')
                ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_batches');
    }
};
