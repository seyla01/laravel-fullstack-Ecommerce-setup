<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Wishlist;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    // GET /api/wishlists
    public function index()
    {
        return Wishlist::all();
    }

    // GET /api/wishlists/{id}
    public function show($id)
    {
        $wishlist = Wishlist::find($id);

        if (!$wishlist) {
            return response()->json([
                'message' => 'Wishlist not found'
            ], 404);
        }

        return response()->json($wishlist);
    }
}