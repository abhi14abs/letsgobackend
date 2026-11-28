<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Place;
use Illuminate\Http\Request;

class PlaceController extends Controller
{
    public function index(Request $request)
    {
        $query = Place::with('category')->where('is_active', true);

        // Search query
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('area', 'like', "%{$search}%")
                  ->orWhere('subcategory', 'like', "%{$search}%");
            });
        }

        // Category filter
        if ($request->filled('category')) {
            $category = $request->category;
            $query->whereHas('category', function ($q) use ($category) {
                $q->where('slug', $category)->orWhere('id', $category);
            });
        }

        // Area / Neighborhood filter
        if ($request->filled('area')) {
            $query->where('area', $request->area);
        }

        // City filter
        if ($request->filled('city')) {
            $query->where('city', $request->city);
        }

        // Price range filter (1, 2, 3, 4)
        if ($request->filled('price_range')) {
            $query->where('price_range', $request->price_range);
        }

        // Rating min filter
        if ($request->filled('min_rating')) {
            $query->where('rating', '>=', (float) $request->min_rating);
        }

        // Featured filter
        if ($request->boolean('is_featured')) {
            $query->where('is_featured', true);
        }

        // Mood-based discovery filter
        if ($request->filled('mood')) {
            $mood = strtolower($request->mood);
            $query->where(function ($q) use ($mood) {
                match ($mood) {
                    'chill', 'let\'s chill', 'bored', 'i\'m bored' => $q->whereJsonContains('tags', 'chill')
                        ->orWhereJsonContains('tags', 'peaceful')
                        ->orWhereJsonContains('tags', 'cafe')
                        ->orWhereJsonContains('tags', 'sunset'),
                    'adventurous', 'feeling adventurous' => $q->whereJsonContains('tags', 'adventure')
                        ->orWhereJsonContains('tags', 'trek')
                        ->orWhereJsonContains('tags', 'outdoor'),
                    'socialize', 'social' => $q->whereJsonContains('tags', 'social')
                        ->orWhereJsonContains('tags', 'gaming')
                        ->orWhereJsonContains('tags', 'community'),
                    'date vibes', 'romantic' => $q->whereJsonContains('tags', 'romantic')
                        ->orWhereJsonContains('tags', 'rooftop')
                        ->orWhereJsonContains('tags', 'fine-dining'),
                    'food craving', 'foodie' => $q->whereJsonContains('tags', 'food')
                        ->orWhereJsonContains('tags', 'street-food')
                        ->orWhereJsonContains('tags', 'bakery'),
                    'budget-friendly', 'budget' => $q->where('price_range', '<=', 2)
                        ->orWhere('estimated_cost', '<=', 400),
                    default => $q->whereJsonContains('tags', $mood),
                };
            });
        }

        // Sorting
        $sort = $request->get('sort', 'featured');
        match ($sort) {
            'rating' => $query->orderBy('rating', 'desc'),
            'cost_low' => $query->orderBy('estimated_cost', 'asc'),
            'cost_high' => $query->orderBy('estimated_cost', 'desc'),
            'reviews' => $query->orderBy('review_count', 'desc'),
            'newest' => $query->latest(),
            default => $query->orderBy('is_featured', 'desc')->orderBy('rating', 'desc'),
        };

        $perPage = min((int) $request->get('per_page', 12), 50);
        $places = $query->paginate($perPage);

        return response()->json([
            'status' => 'success',
            'data' => $places->items(),
            'pagination' => [
                'current_page' => $places->currentPage(),
                'last_page' => $places->lastPage(),
                'per_page' => $places->perPage(),
                'total' => $places->total(),
            ],
        ]);
    }

    public function show($slug)
    {
        $place = Place::with(['category', 'creator'])
            ->where('slug', $slug)
            ->orWhere('id', $slug)
            ->firstOrFail();

        $reviews = $place->reviews()->with('user:id,name,username,avatar_url')->latest()->take(10)->get();

        $related = Place::with('category')
            ->where('id', '!=', $place->id)
            ->where(function ($q) use ($place) {
                $q->where('category_id', $place->category_id)
                  ->orWhere('area', $place->area);
            })
            ->where('is_active', true)
            ->take(4)
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $place,
            'reviews' => $reviews,
            'related' => $related,
        ]);
    }

    public function getNeighborhoods(Request $request)
    {
        $city = $request->get('city', 'Mumbai');
        $areas = Place::where('city', $city)
            ->select('area')
            ->distinct()
            ->orderBy('area')
            ->pluck('area');

        return response()->json([
            'status' => 'success',
            'data' => $areas,
        ]);
    }
}
