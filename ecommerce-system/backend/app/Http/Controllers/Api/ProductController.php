<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // GET /api/products
    public function index()
    {
        $products = Product::with(['category', 'olfactoryFamily'])->get();
        return response()->json($products);
    }

    // GET /api/products/{id}
    public function show($id)
    {
        $product = Product::with(['category', 'olfactoryFamily'])->find($id);

        if (!$product) {
            return response()->json([
                'message' => 'Product not found'
            ], 404);
        }

        return response()->json($product);
    }

    // POST /api/products
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'olfactory_family_id' => 'nullable|exists:olfactory_families,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'original_price' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|string',
            'intensity' => 'required|in:light,medium,strong',
            'volume' => 'nullable|string|max:50',
            'story' => 'nullable|string',
            'notes' => 'nullable|array',
            'concentration' => 'nullable|string|max:100',
            'longevity' => 'nullable|integer|min:1|max:24',
            'sillage' => 'nullable|integer|min:1|max:10',
            'is_limited_edition' => 'boolean',
            'is_bestseller' => 'boolean',
            'is_new_arrival' => 'boolean',
            'gender' => 'nullable|string|max:50',
            'season' => 'nullable|string|max:50',
        ]);

        $product = Product::create($validated);
        
        return response()->json([
            'message' => 'Product created successfully',
            'product' => $product->load(['category', 'olfactoryFamily'])
        ], 201);
    }

    // PUT /api/products/{id}
    public function update(Request $request, $id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'message' => 'Product not found'
            ], 404);
        }

        $validated = $request->validate([
            'category_id' => 'sometimes|required|exists:categories,id',
            'olfactory_family_id' => 'nullable|exists:olfactory_families,id',
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'sometimes|required|numeric|min:0',
            'original_price' => 'nullable|numeric|min:0',
            'stock' => 'sometimes|required|integer|min:0',
            'image' => 'nullable|string',
            'intensity' => 'sometimes|required|in:light,medium,strong',
            'volume' => 'nullable|string|max:50',
            'story' => 'nullable|string',
            'notes' => 'nullable|array',
            'concentration' => 'nullable|string|max:100',
            'longevity' => 'nullable|integer|min:1|max:24',
            'sillage' => 'nullable|integer|min:1|max:10',
            'is_limited_edition' => 'boolean',
            'is_bestseller' => 'boolean',
            'is_new_arrival' => 'boolean',
            'gender' => 'nullable|string|max:50',
            'season' => 'nullable|string|max:50',
        ]);

        $product->update($validated);
        
        return response()->json([
            'message' => 'Product updated successfully',
            'product' => $product->load(['category', 'olfactoryFamily'])
        ]);
    }

    // DELETE /api/products/{id}
    public function destroy($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'message' => 'Product not found'
            ], 404);
        }

        $product->delete();
        
        return response()->json([
            'message' => 'Product deleted successfully'
        ]);
    }
}