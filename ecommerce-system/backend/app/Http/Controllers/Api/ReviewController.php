<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = Review::with(['user', 'product'])->get();
        return response()->json($reviews);
    }

    public function show($id)
    {
        $review = Review::with(['user', 'product'])->find($id);

        if (!$review) {
            return response()->json([
                'message' => 'Review not found'
            ], 404);
        }

        return response()->json($review);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'product_id' => 'required|exists:products,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string',
            'is_approved' => 'boolean',
        ]);

        $review = Review::create($validated);
        
        return response()->json([
            'message' => 'Review created successfully',
            'review' => $review->load(['user', 'product'])
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $review = Review::find($id);

        if (!$review) {
            return response()->json([
                'message' => 'Review not found'
            ], 404);
        }

        $validated = $request->validate([
            'rating' => 'sometimes|required|integer|min:1|max:5',
            'comment' => 'sometimes|required|string',
            'is_approved' => 'sometimes|boolean',
        ]);

        $review->update($validated);
        
        return response()->json([
            'message' => 'Review updated successfully',
            'review' => $review->load(['user', 'product'])
        ]);
    }

    public function approve(Request $request, $id)
    {
        $review = Review::find($id);

        if (!$review) {
            return response()->json([
                'message' => 'Review not found'
            ], 404);
        }

        $review->update(['is_approved' => true]);
        
        return response()->json([
            'message' => 'Review approved successfully',
            'review' => $review->load(['user', 'product'])
        ]);
    }

    public function reject(Request $request, $id)
    {
        $review = Review::find($id);

        if (!$review) {
            return response()->json([
                'message' => 'Review not found'
            ], 404);
        }

        $review->update(['is_approved' => false]);
        
        return response()->json([
            'message' => 'Review rejected successfully',
            'review' => $review->load(['user', 'product'])
        ]);
    }

    public function destroy($id)
    {
        $review = Review::find($id);

        if (!$review) {
            return response()->json([
                'message' => 'Review not found'
            ], 404);
        }

        $review->delete();
        
        return response()->json([
            'message' => 'Review deleted successfully'
        ]);
    }
}