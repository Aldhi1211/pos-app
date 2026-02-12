<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $outlet = DB::table('outlets')->first();

        DB::table('products')->insert([
            'id' => Str::uuid(),
            'outlet_id' => $outlet->id,
            'sku' => 'SKU-001',
            'name' => 'Produk Test',
            'current_selling_price' => 15000,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
