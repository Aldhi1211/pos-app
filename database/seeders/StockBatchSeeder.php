<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class StockBatchSeeder extends Seeder
{
    public function run(): void
    {
        $product = DB::table('products')->first();
        $outlet  = DB::table('outlets')->first();

        DB::table('stock_batches')->insert([
            'id' => Str::uuid(),
            'product_id' => $product->id,
            'outlet_id' => $outlet->id,
            'qty_in' => 100,
            'qty_remaining' => 100,      // awalnya sama dengan qty_in
            'cost_per_unit' => 9000,     // HPP per unit
            'received_at' => now()->subDays(1), // supaya FIFO jelas
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
