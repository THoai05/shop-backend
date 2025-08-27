<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Order;

class OrdersTableSeeder extends Seeder
{
    public function run()
    {
        $now = Carbon::now();

        // giả sử có 10 user (id 1 -> 10)
        foreach (range(1, 10) as $userId) {
            $orderId = DB::table('orders')->insertGetId([
                'user_id'    => $userId,
                'total_price' => rand(50000, 500000),
                'status'     => 'completed',
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            // mỗi user có thêm 1 đơn hàng khác
            DB::table('orders')->insert([
                'user_id'    => $userId,
                'total_price' => rand(50000, 500000),
                'status'     => 'pending',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $orders = DB::table('orders')->get();

        foreach ($orders as $order) {
            // mỗi order có 2-3 sản phẩm
            $itemsCount = rand(2, 3);

            for ($i = 1; $i <= $itemsCount; $i++) {
                DB::table('order_items')->insert([
                    'order_id'   => $order->id,
                    'account_id' => rand(1, 2), // giả sử có 10 sản phẩm
                    'quantity'   => rand(1, 5),
                    'price'      => rand(10000, 200000),
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }
}
