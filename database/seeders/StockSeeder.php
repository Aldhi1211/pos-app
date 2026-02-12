<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class StockSeeder extends Seeder
{
    public function run(): void
    {
        $product = DB::table('products')->first();
        $outlet  = DB::table('outlets')->first();

        DB::table('stocks')->insert([
            'id' => Str::uuid(),
            'product_id' => $product->id,
            'outlet_id' => $outlet->id,
            'quantity_current' => 100, // harus konsisten dengan total batch
            'min_stock' => 10,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
