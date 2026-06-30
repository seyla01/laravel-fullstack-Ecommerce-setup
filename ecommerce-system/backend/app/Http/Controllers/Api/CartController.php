<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // GET /api/carts
    public function index()
    {
        return Cart::all();
    }

    // GET /api/carts/{id}
    public function show($id)
    {
        $cart = Cart::find($id);

        if (!$cart) {
            return response()->json([
                'message' => 'Cart not found'
            ], 404);
        }

        return response()->json($cart);
    }
}