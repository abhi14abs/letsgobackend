<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Place;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'reviewable_type' => 'required|string|in:place,event',
            'reviewable_id' => 'required|integer',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|min:5|max:1000',
            'photos' => 'nullable|array',
        ]);

        $review = Review::create([
            'user_id' => $user->id,
            'reviewable_type' => $validated['reviewable_type'],
            'reviewable_id' => $validated['reviewable_id'],
            'rating' => $validated['rating'],
            'comment' => $validated['comment'],
            'photos' => $validated['photos'] ?? [],
        ]);

        // If reviewing a place, update place's aggregate rating and review count
        if ($validated['reviewable_type'] === 'place') {
            $place = Place::find($validated['reviewable_id']);
            if ($place) {
                $avgRating = Review::where('reviewable_type', 'place')
                    ->where('reviewable_id', $place->id)
                    ->avg('rating');
                $count = Review::where('reviewable_type', 'place')
                    ->where('reviewable_id', $place->id)
                    ->count();

                $place->update([
                    'rating' => round($avgRating, 1),
                    'review_count' => $count,
                ]);
            }
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Thank you! Your review has been published.',
            'data' => $review->load('user:id,name,username,avatar_url'),
        ], 201);
    }
}
