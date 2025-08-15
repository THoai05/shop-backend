<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AccountAttributesTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('account_attributes')->insert([
            ['account_id' => 1, 'attribute_name' => 'Rank', 'attribute_value' => 'Huyền Thoại', 'created_at' => now(), 'updated_at' => now()],
            ['account_id' => 1, 'attribute_name' => 'Thẻ Vô Cực', 'attribute_value' => 'Level 100', 'created_at' => now(), 'updated_at' => now()],
            ['account_id' => 2, 'attribute_name' => 'Sổ Sứ Mệnh', 'attribute_value' => 'Level 50', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
