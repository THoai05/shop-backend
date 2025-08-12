<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Account;

class AccountsTableSeeder extends Seeder
{
    public function run()
    {

        Account::create([
            'game_type' => 'League of Legends',
            'rank' => 'Gold',
            'skin' => 'Dragon Slayer',
            'price' => 50.00,
            'description' => 'Account rank Gold có skin Dragon Slayer',
            'status' => 'available',
        ]);

        Account::create([
            'game_type' => 'Valorant',
            'rank' => 'Platinum',
            'skin' => 'Prime',
            'price' => 80.00,
            'description' => 'Account Valorant Platinum có skin Prime',
            'status' => 'available',
        ]);
    }
}
