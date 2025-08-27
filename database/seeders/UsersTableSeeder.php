<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class UsersTableSeeder extends Seeder
{
    public function run()
    {
        // Tắt kiểm tra khóa ngoạ
        User::create([
            'username' => 'admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('123456'),
            'role' => 'admin',
        ]);


        $now = Carbon::now();

        // Tạo 10 user để làm top
        for ($i = 1; $i <= 10; $i++) {
            DB::table('users')->insert([
                'email'      => "user{$i}@gmail.com",
                'username'   => "user{$i}",
                'password'   => Hash::make('123456'),
                'role'       => 'user',
                'balance'    => rand(100000, 1000000), // số dư ngẫu nhiên
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
