<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;

class HomeController extends Controller
{
    // GET /api/home
    public function index()
    {
        return response()->json([
            'products' => Product::latest()->take(8)->get(),
            'categories' => Category::all()
        ]);
    }
}