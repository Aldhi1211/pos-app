<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Owner
        $ownerId = Str::uuid();

        DB::table('users')->insert([
            'id' => $ownerId,
            'name' => 'Owner Utama',
            'email' => 'owner@smartpos.test',
            'password' => Hash::make('password'),
            'role' => 'owner',
            'outlet_id' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Cashier (nanti di-link ke outlet setelah outlet dibuat)
    }
}
