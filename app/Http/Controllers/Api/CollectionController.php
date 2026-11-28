<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Collection;
use App\Models\CollectionItem;
use App\Models\Place;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CollectionController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $collections = Collection::where('user_id', $user->id)
            ->withCount('items')
            ->latest()
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $collections,
        ]);
    }

    public function show(Request $request, $id)
    {
        $user = $request->user();

        $collection = Collection::where('id', $id)
            ->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)->orWhere('is_public', true);
            })
            ->firstOrFail();

        $items = CollectionItem::where('collection_id', $collection->id)->get()->map(function ($item) {
            return [
                'id' => $item->id,
                'item_type' => $item->item_type,
                'item_id' => $item->item_id,
                'notes' => $item->notes,
                'details' => $item->item,
            ];
        });

        return response()->json([
            'status' => 'success',
            'data' => $collection,
            'items' => $items,
        ]);
    }

    public function store(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_public' => 'nullable|boolean',
        ]);

        $collection = Collection::create([
            'user_id' => $user->id,
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']) . '-' . Str::random(4),
            'description' => $validated['description'] ?? null,
            'is_public' => $validated['is_public'] ?? true,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Collection created successfully!',
            'data' => $collection,
        ], 201);
    }

    public function toggleItem(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'item_type' => 'required|string|in:place,event,plan',
            'item_id' => 'required|integer',
            'collection_id' => 'nullable|exists:collections,id',
        ]);

        // If no collection specified, use or create user's default wishlist
        if (empty($validated['collection_id'])) {
            $collection = Collection::firstOrCreate(
                ['user_id' => $user->id, 'slug' => 'mumbai-wishlist'],
                [
                    'title' => 'Mumbai Wishlist',
                    'description' => 'Places and experiences I want to explore',
                    'is_public' => true,
                ]
            );
        } else {
            $collection = Collection::where('id', $validated['collection_id'])
                ->where('user_id', $user->id)
                ->firstOrFail();
        }

        $existing = CollectionItem::where('collection_id', $collection->id)
            ->where('item_type', $validated['item_type'])
            ->where('item_id', $validated['item_id'])
            ->first();

        if ($existing) {
            $existing->delete();
            return response()->json([
                'status' => 'success',
                'action' => 'removed',
                'message' => 'Item removed from your collection.',
                'is_saved' => false,
            ]);
        }

        CollectionItem::create([
            'collection_id' => $collection->id,
            'item_type' => $validated['item_type'],
            'item_id' => $validated['item_id'],
        ]);

        return response()->json([
            'status' => 'success',
            'action' => 'saved',
            'message' => "Saved to \"{$collection->title}\"!",
            'is_saved' => true,
        ]);
    }

    public function checkSaved(Request $request)
    {
        $user = $request->user();
        $itemType = $request->input('item_type');
        $itemId = $request->input('item_id');

        $isSaved = CollectionItem::whereHas('collection', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })
        ->where('item_type', $itemType)
        ->where('item_id', $itemId)
        ->exists();

        return response()->json([
            'is_saved' => $isSaved,
        ]);
    }
}
