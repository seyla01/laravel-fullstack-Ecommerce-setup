<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Payment;

class PaymentController extends Controller
{
    // GET /api/payments
    public function index()
    {
        return payment::all();
    }

    // POST /api/payments
    public function store(Request $request)
    {
        // Find order
        $order = Order::find($request->order_id);

        if (!$order) {
            return response()->json([
                'message' => 'Order not found'
            ], 404);
        }

        // Create payment//
        $payment = payment::create([
            'order_id' => $order->id,
            'amount' => $order->total_price, 
            'status' => 'paid',
            'method' => $request->method ?? 'COD'
        ]);

        // Update order
        $order->update([
            'status' => 'Paid'
        ]);

        return response()->json([
            'message' => 'Payment successful',
            'payment' => $payment
        ]);
    }
}