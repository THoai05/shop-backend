<?php

namespace App\Http\Controllers\client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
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

    public function topUsers()
    {
        $topUsers = DB::table('payments as p')
            ->join('orders as o', 'p.order_id', '=', 'o.id')
            ->join('users as u', 'o.user_id', '=', 'u.id')
            ->select('u.id', 'u.username', DB::raw('SUM(p.amount) as total_amount'))
            ->where('p.status', 'paid')
            ->whereMonth('p.created_at', now()->month)
            ->whereYear('p.created_at', now()->year)
            ->groupBy('u.id', 'u.username')
            ->orderByDesc('total_amount')
            ->limit(10)
            ->get();

        return response()->json([
            'month' => now()->format('m/Y'),
            'data'  => $topUsers
        ]);
    }
}
