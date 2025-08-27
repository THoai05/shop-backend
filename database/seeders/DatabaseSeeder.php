<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        DB::table('payments')->truncate();
        DB::table('order_items')->truncate();
        DB::table('orders')->truncate();
        DB::table('games')->truncate();
        DB::table('accounts')->truncate();
        DB::table('users')->truncate();
        DB::table('account_attributes')->truncate();
        DB::table('account_images')->truncate();

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $this->call([
            UsersTableSeeder::class,
            GamesTableSeeder::class,
            AccountsTableSeeder::class,
            OrdersTableSeeder::class,  // Gồm luôn order_items tạo trong này
            PaymentsTableSeeder::class,
            AccountAttributesTableSeeder::class,
            AccountImagesTableSeeder::class,
        ]);
    }
}
