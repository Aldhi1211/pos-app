<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class FifoTestSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            // ===== 0. Owner =====
            $ownerId = (string) Str::uuid();

            DB::table('users')->insert([
                'id' => $ownerId,
                'name' => 'Owner FIFO Test',
                'email' => 'owner_fifo@test.com',
                'password' => bcrypt('password'),
                'role' => 'owner',
                'outlet_id' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // ===== 1. Outlet =====
            $outletId = (string) Str::uuid();

            DB::table('outlets')->insert([
                'id' => $outletId,
                'owner_id' => $ownerId,
                'name' => 'Outlet Test FIFO',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // ===== 2. Product =====
            $productId = (string) Str::uuid();

            DB::table('products')->insert([
                'id' => $productId,
                'outlet_id' => $outletId,
                'sku' => 'FIFO-001',
                'name' => 'Produk FIFO Test',
                'current_selling_price' => 15000,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // ===== 3. Stock Batch A (lebih tua, lebih murah) =====
            DB::table('stock_batches')->insert([
                'id' => (string) Str::uuid(),
                'product_id' => $productId,
                'outlet_id' => $outletId,
                'qty_in' => 10,
                'qty_remaining' => 10,
                'cost_per_unit' => 10000,
                'received_at' => Carbon::now()->subDay(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // ===== 4. Stock Batch B (lebih baru, lebih mahal) =====
            DB::table('stock_batches')->insert([
                'id' => (string) Str::uuid(),
                'product_id' => $productId,
                'outlet_id' => $outletId,
                'qty_in' => 10,
                'qty_remaining' => 10,
                'cost_per_unit' => 12000,
                'received_at' => Carbon::now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // ===== 5. Stock Snapshot =====
            DB::table('stocks')->insert([
                'id' => (string) Str::uuid(),
                'product_id' => $productId,
                'outlet_id' => $outletId,
                'quantity_current' => 20,
                'min_stock' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            echo "FIFO Test Data Seeded\n";
            echo "Outlet: $outletId\n";
            echo "Product: $productId\n";
        });
    }
}
