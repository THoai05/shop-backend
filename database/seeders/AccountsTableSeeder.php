<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AccountsTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('accounts')->insert([
            [
                'game_id' => 1,
                'username' => 'ff_user_001',
                'password' => '123456',
                'register_type' => 'gmail',
                'price' => 50000,
                'status' => 'available',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'game_id' => 2,
                'username' => 'lq_user_001',
                'password' => '654321',
                'register_type' => 'facebook',
                'price' => 70000,
                'status' => 'available',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}
