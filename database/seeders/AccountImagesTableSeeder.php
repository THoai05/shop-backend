<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AccountImagesTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('account_images')->insert([
            ['account_id' => 1, 'image_path' => 'accounts/ff_user_001_img1.jpg', 'caption' => 'Ảnh skin Free Fire', 'created_at' => now(), 'updated_at' => now()],
            ['account_id' => 1, 'image_path' => 'accounts/ff_user_001_img2.jpg', 'caption' => 'Ảnh rank Free Fire', 'created_at' => now(), 'updated_at' => now()],
            ['account_id' => 2, 'image_path' => 'accounts/lq_user_001_img1.jpg', 'caption' => 'Ảnh skin Liên Quân', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
