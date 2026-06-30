<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    // GET /api/checkouts
    public function index()
    {
        return Order::all();
    }

    // POST /api/checkouts
    public function store(Request $request)
    {
        $order = Order::create([
            'user_id' => $request->user_id,
            'total_price' => $request->total_price,
            'status' => 'Pending'
        ]);

        return response()->json([
            'message' => 'Checkout successful',
            'order' => $order
        ], 201);
    }
}