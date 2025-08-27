<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PaymentsTableSeeder extends Seeder
{
    public function run()
    {
        $now = Carbon::now();

        $orders = DB::table('orders')->get();

        foreach ($orders as $order) {
            DB::table('payments')->insert([
                'order_id'   => $order->id,
                'method'     => 'momo',
                'amount'     => $order->total_price,
                'status'     => $order->status === 'completed' ? 'paid' : 'unpaid',
                'transaction_id' => 'asdasd',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
