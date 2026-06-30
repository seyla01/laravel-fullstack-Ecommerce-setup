<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    // GET /api/shop
    public function index(Request $request)
    {
        $query = Product::query();

        // Filter by category
        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        // Search product
        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Price filter (optional)
        if ($request->min_price) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->max_price) {
            $query->where('price', '<=', $request->max_price);
        }

        return response()->json([
            'products' => $query->latest()->get(),
            'categories' => Category::all()
        ]);
    }
}