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
        Schema::create('transactions', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->uuid('outlet_id');
            $table->uuid('cashier_id')->nullable();

            $table->enum('type', ['sale', 'void', 'correction']);
            $table->uuid('reference_transaction_id')->nullable(); // untuk void & correction

            $table->decimal('total_gross_snapshot', 15, 2);
            $table->decimal('total_cost_snapshot', 15, 2);
            $table->decimal('total_profit_snapshot', 15, 2);

            $table->string('payment_method'); // cash, qris, transfer, dll

            $table->timestamp('occurred_at');
            $table->timestamps();

            $table->index(['outlet_id', 'occurred_at']);
            $table->index(['type', 'occurred_at']);

            $table->foreign('outlet_id')
                ->references('id')
                ->on('outlets')
                ->restrictOnDelete();

            $table->foreign('cashier_id')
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
        Schema::dropIfExists('transactions');
    }
};
