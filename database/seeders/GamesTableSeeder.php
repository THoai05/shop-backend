<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GamesTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('games')->insert([
            [
                'name' => 'Free Fire',
                'slug' => 'free-fire',
                'description' => 'Game bắn súng sinh tồn',
                'image' => 'images/free-fire/free-fire.png',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Liên Quân Mobile',
                'slug' => 'lien-quan',
                'description' => 'MOBA trên mobile',
                'image' => 'images/lien-quan/lien-quan.png',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Liên Minh Huyền Thoại',
                'slug' => 'lien-minh',
                'description' => 'MOBA trên PC',
                'image' => 'images/lien-minh/lien-minh.png',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Minecraft',
                'slug' => 'minecraft',
                'description' => 'Game sinh tồn sáng tạo',
                'image' => 'images/minecraft/minecraft.png',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
