<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Payment;

class PaymentController extends Controller
{
    //
    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|integer|exists:orders,id',
            'payment_method' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'status' => 'required|in:pending,success,failed',
            'transaction_id' => 'nullable|string',
        ]);

        $order = Order::find($validated['order_id']);
        if (!$order) {
            return response()->json(['message' => 'Order Không tồn tại'], 404);
        }

        if ($request->user()->role !== 'admin' && $order->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        try {
            $payment = Payment::create($validated);
            return response()->json($payment, 201);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Tạo thanh toán thất bại', 'error' => $e->getMessage()], 500);
        }
    }
}
