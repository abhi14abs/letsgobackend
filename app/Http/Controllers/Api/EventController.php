<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Carbon\Carbon;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $query = Event::with('category')->where('status', 'published');

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('venue_name', 'like', "%{$search}%")
                  ->orWhere('area', 'like', "%{$search}%");
            });
        }

        // Category filter
        if ($request->filled('category')) {
            $category = $request->category;
            $query->whereHas('category', function ($q) use ($category) {
                $q->where('slug', $category)->orWhere('id', $category);
            });
        }

        // Area filter
        if ($request->filled('area')) {
            $query->where('area', $request->area);
        }

        // City filter
        if ($request->filled('city')) {
            $query->where('city', $request->city);
        }

        // Free filter
        if ($request->has('is_free')) {
            $query->where('is_free', $request->boolean('is_free'));
        }

        // Timeframe filter (today, tomorrow, weekend)
        if ($request->filled('timeframe')) {
            $timeframe = strtolower($request->timeframe);
            $now = Carbon::now();

            if ($timeframe === 'today') {
                $query->whereDate('start_datetime', $now->toDateString());
            } elseif ($timeframe === 'tomorrow') {
                $query->whereDate('start_datetime', $now->copy()->addDay()->toDateString());
            } elseif ($timeframe === 'weekend' || $timeframe === 'this weekend') {
                $saturday = $now->copy()->next(Carbon::SATURDAY);
                $sunday = $now->copy()->next(Carbon::SUNDAY);
                if ($now->isSaturday() || $now->isSunday()) {
                    $query->whereDate('start_datetime', '>=', $now->toDateString())
                          ->whereDate('start_datetime', '<=', $now->copy()->endOfWeek()->toDateString());
                } else {
                    $query->whereDate('start_datetime', '>=', $saturday->toDateString())
                          ->whereDate('start_datetime', '<=', $sunday->toDateString());
                }
            }
        }

        // Featured filter
        if ($request->boolean('is_featured')) {
            $query->where('is_featured', true);
        }

        // Sorting
        $sort = $request->get('sort', 'date');
        match ($sort) {
            'price_low' => $query->orderBy('ticket_price', 'asc'),
            'price_high' => $query->orderBy('ticket_price', 'desc'),
            'attendees' => $query->orderBy('current_attendees', 'desc'),
            'featured' => $query->orderBy('is_featured', 'desc')->orderBy('start_datetime', 'asc'),
            default => $query->orderBy('start_datetime', 'asc'),
        };

        $perPage = min((int) $request->get('per_page', 12), 50);
        $events = $query->paginate($perPage);

        return response()->json([
            'status' => 'success',
            'data' => $events->items(),
            'pagination' => [
                'current_page' => $events->currentPage(),
                'last_page' => $events->lastPage(),
                'per_page' => $events->perPage(),
                'total' => $events->total(),
            ],
        ]);
    }

    public function show($slug)
    {
        $event = Event::with(['category', 'creator'])
            ->where('slug', $slug)
            ->orWhere('id', $slug)
            ->firstOrFail();

        $related = Event::with('category')
            ->where('id', '!=', $event->id)
            ->where('category_id', $event->category_id)
            ->where('status', 'published')
            ->orderBy('start_datetime', 'asc')
            ->take(4)
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $event,
            'related' => $related,
        ]);
    }

    public function rsvp(Request $request, $id)
    {
        $event = Event::findOrFail($id);

        if ($event->max_attendees && $event->current_attendees >= $event->max_attendees) {
            return response()->json([
                'status' => 'error',
                'message' => 'Sorry, this event is already fully booked!',
            ], 422);
        }

        $event->increment('current_attendees');

        return response()->json([
            'status' => 'success',
            'message' => 'You are on the guest list! RSVP confirmed.',
            'current_attendees' => $event->current_attendees,
        ]);
    }
}
