<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\User;
use App\Models\Category;

class AdminController extends Controller
{
    // 📊 GET /api/admin/dashboard
    public function dashboard()
    {
        return response()->json([
            'total_products' => Product::count(),
            'total_orders' => Order::count(),
            'total_users' => User::count(),
            'total_categories' => Category::count(),
        ]);
    }

    // 👤 GET /api/admin/users
    public function users()
    {
        return User::all();
    }

    // 📦 GET /api/admin/orders
    public function orders()
    {
        return Order::all();
    }

    // 🗑️ DELETE /api/admin/users/{id}
    public function deleteUser($id)
    {
        User::destroy($id);

        return response()->json([
            'message' => 'User deleted successfully'
        ]);
    }

    // 📦 UPDATE ORDER STATUS
    public function updateOrderStatus(Request $request, $id)
    {
        $order = Order::find($id);

        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        $order->update([
            'status' => $request->status
        ]);

        return response()->json([
            'message' => 'Order status updated',
            'order' => $order
        ]);
    }
}