<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['user', 'items'])->get();
        return response()->json($orders);
    }

    public function show($id)
    {
        $order = Order::with(['user', 'items'])->find($id);

        if (!$order) {
            return response()->json([
                'message' => 'Order not found'
            ], 404);
        }

        return response()->json($order);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'total_price' => 'required|numeric|min:0',
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled',
            'shipping_address' => 'required|array',
            'items' => 'required|array',
        ]);

        $order = Order::create($validated);
        
        return response()->json([
            'message' => 'Order created successfully',
            'order' => $order->load(['user', 'items'])
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $order = Order::find($id);

        if (!$order) {
            return response()->json([
                'message' => 'Order not found'
            ], 404);
        }

        $validated = $request->validate([
            'status' => 'sometimes|required|in:pending,processing,shipped,delivered,cancelled',
            'total_price' => 'sometimes|required|numeric|min:0',
            'shipping_address' => 'sometimes|required|array',
        ]);

        $order->update($validated);
        
        return response()->json([
            'message' => 'Order updated successfully',
            'order' => $order->load(['user', 'items'])
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $order = Order::find($id);

        if (!$order) {
            return response()->json([
                'message' => 'Order not found'
            ], 404);
        }

        $validated = $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled',
        ]);

        $order->update(['status' => $validated['status']]);
        
        return response()->json([
            'message' => 'Order status updated successfully',
            'order' => $order->load(['user', 'items'])
        ]);
    }

    public function destroy($id)
    {
        $order = Order::find($id);

        if (!$order) {
            return response()->json([
                'message' => 'Order not found'
            ], 404);
        }

        $order->delete();
        
        return response()->json([
            'message' => 'Order deleted successfully'
        ]);
    }
}