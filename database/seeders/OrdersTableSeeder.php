<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Models\Account;

class OrdersTableSeeder extends Seeder
{
    public function run()
    {
        // Lấy user đã có sẵn
        $user = User::where('username', 'user1')->first();

        // Lấy 2 account đã tạo
        $account1 = Account::where('game_type', 'League of Legends')->first();
        $account2 = Account::where('game_type', 'Valorant')->first();

        $totalPrice = $account1->price + $account2->price;

        // Tạo order
        $order = Order::create([
            'user_id' => $user->id,
            'total_price' => $totalPrice,
            'status' => 'pending',
        ]);

        // Tạo order items
        OrderItem::create([
            'order_id' => $order->id,
            'account_id' => $account1->id,
            'quantity' => 1,
            'price' => $account1->price,
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'account_id' => $account2->id,
            'quantity' => 1,
            'price' => $account2->price,
        ]);
    }
}
