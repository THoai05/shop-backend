<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Payment;
use App\Models\Order;

class PaymentsTableSeeder extends Seeder
{
    public function run()
    {


        // Lấy order đã tạo
        $order = Order::first();

        if ($order) {
            Payment::create([
                'order_id' => $order->id,
                'payment_method' => 'Credit Card',
                'amount' => $order->total_price,
                'status' => 'pending',
                'transaction_id' => 'TX123456789',
            ]);
        }
    }
}
