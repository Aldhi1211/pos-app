<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class OutletSeeder extends Seeder
{
    public function run(): void
    {
        $ownerId = DB::table('users')->first()->id;

        DB::table('outlets')->insert([
            'id' => Str::uuid(),
            'name' => 'Outlet Utama',
            'address' => 'Jl. Contoh No. 1',
            'owner_id' => $ownerId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
