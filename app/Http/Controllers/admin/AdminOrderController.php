<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;

class AdminOrderController extends Controller
{
    /**
     * Display a listing of the resource.
     * GET /admin/orders
     */
    public function index(Request $request)
    {
        $query = Order::with('user');

        // lọc theo user_id
        if ($request->user_id) {
            $query->where('user_id', $request->user_id);
        }

        // lọc theo trạng thái đơn hàng
        if ($request->status) {
            $query->where('status', $request->status);
        }

        // lọc theo ngày tạo
        if ($request->start_date && $request->end_date) {
            $query->whereBetween('created_at', [$request->start_date, $request->end_date]);
        }

        return response()->json($query->latest()->get());
    }

    /**
     * Store a newly created resource in storage.
     * (Thông thường admin không cần tạo đơn hàng, 
     * nhưng mình vẫn để nếu bạn muốn admin thêm thủ công)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'total_price' => 'required|numeric|min:0',
            'status' => 'required|string|in:pending,processing,shipped,completed,canceled',
        ]);

        $order = Order::create($validated);

        return response()->json([
            'message' => 'Order created successfully',
            'data' => $order
        ], 201);
    }

    /**
     * Display the specified resource.
     * GET /admin/orders/{id}
     */
    public function show($id)
    {
        $order = Order::with(['user', 'orderItems.account'])->findOrFail($id);

        return response()->json($order);
    }

    /**
     * Update the specified resource in storage.
     * PUT /admin/orders/{id}
     */
    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $validated = $request->validate([
            'status' => 'nullable|string|in:pending,paid,canceled',
            'total_price' => 'nullable|numeric|min:0',
        ]);

        $order->update($validated);

        return response()->json([
            'message' => 'Order updated successfully',
            'data' => $order
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     * DELETE /admin/orders/{id}
     */
    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        $order->delete();

        return response()->json(['message' => 'Order deleted successfully']);
    }
}
