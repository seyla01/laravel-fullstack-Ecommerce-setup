<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\OlfactoryFamily;
use Illuminate\Http\Request;

class OlfactoryFamilyController extends Controller
{
    public function index()
    {
        $families = OlfactoryFamily::active()->ordered()->with('products')->get();
        return response()->json($families);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|unique:olfactory_families,slug',
            'description' => 'nullable|string',
            'image' => 'nullable|string',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ]);

        $family = OlfactoryFamily::create($validated);
        
        return response()->json([
            'message' => 'Olfactory family created successfully',
            'family' => $family->load('products')
        ], 201);
    }

    public function show(string $id)
    {
        $family = OlfactoryFamily::with('products')->find($id);

        if (!$family) {
            return response()->json([
                'message' => 'Olfactory family not found'
            ], 404);
        }

        return response()->json($family);
    }

    public function update(Request $request, string $id)
    {
        $family = OlfactoryFamily::find($id);

        if (!$family) {
            return response()->json([
                'message' => 'Olfactory family not found'
            ], 404);
        }

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'slug' => 'sometimes|required|string|unique:olfactory_families,slug,'.$id,
            'description' => 'nullable|string',
            'image' => 'nullable|string',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ]);

        $family->update($validated);
        
        return response()->json([
            'message' => 'Olfactory family updated successfully',
            'family' => $family->load('products')
        ]);
    }

    public function destroy(string $id)
    {
        $family = OlfactoryFamily::find($id);

        if (!$family) {
            return response()->json([
                'message' => 'Olfactory family not found'
            ], 404);
        }

        $family->delete();
        
        return response()->json([
            'message' => 'Olfactory family deleted successfully'
        ]);
    }
}
