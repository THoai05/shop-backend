<?php

namespace App\Http\Controllers\client;

use App\Http\Controllers\Controller;
use App\Models\Account;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    //
    public function index()
    {
        return Order::all();
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.account_id' => 'required|integer|exists:accounts,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        $user = $request->user();

        $total = 0;

        foreach ($validated['items'] as $item) {
            $account = Account::find($item['account_id']);
            if (!$account || $account->status === 'sold') {
                return response()->json(['message' => 'Account không hợp lệ hoặc đã bán'], 400);
            }
            $total += $account->price * $item['quantity'];
        }

        DB::beginTransaction();

        try {
            $order = Order::create([
                'user_id' => $user->id,
                'total_price' => $total,
                'status' => 'pending',
            ]);

            foreach ($validated['items'] as $item) {
                $account = Account::find($item['account_id']);

                OrderItem::create([
                    'order_id' => $order->id,
                    'account_id' => $item['account_id'],
                    'quantity' => $item['quantity'],
                    'price' => $account->price,
                ]);

                $account->status = 'sold';
                $account->save();
            }

            DB::commit();

            return response()->json($order, 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Tạo đơn hàng thất bại', 'error' => $e->getMessage()], 500);
        }
    }


    //xem chi tiet don hang
    public function show($id, Request $request)
    {
        $order = Order::with('orderItems.account')->find($id);
        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        // Kiểm tra user chỉ xem được đơn của mình hoặc admin xem tất cả
        if ($request->user()->role !== 'admin' && $order->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return response()->json($order);
    }
}
