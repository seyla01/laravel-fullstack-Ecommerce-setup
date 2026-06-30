<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Order;
use App\Models\Wishlist;
use App\Models\Cart;

class UserFeatureController extends Controller
{
    // GET /api/user/dashboard
    public function dashboard(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'user' => $user,
            'total_orders' => Order::where('user_id', $user->id)->count(),
            'total_wishlist' => Wishlist::where('user_id', $user->id)->count(),
            'cart_items' => Cart::where('user_id', $user->id)->count(),
        ]);
    }

    // GET /api/user/profile
    public function profile(Request $request)
    {
        return response()->json($request->user());
    }

    // PUT /api/user/profile
    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        return response()->json([
            'message' => 'Profile updated',
            'user' => $user
        ]);
    }
}