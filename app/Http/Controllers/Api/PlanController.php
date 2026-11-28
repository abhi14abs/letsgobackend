<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\Plan;
use App\Models\PlanParticipant;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PlanController extends Controller
{
    public function index(Request $request)
    {
        $query = Plan::with(['category', 'host:id,name,username,avatar_url'])
            ->where('is_public', true)
            ->where('status', '!=', 'cancelled');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('venue_name', 'like', "%{$search}%")
                  ->orWhere('area', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $category = $request->category;
            $query->whereHas('category', function ($q) use ($category) {
                $q->where('slug', $category)->orWhere('id', $category);
            });
        }

        if ($request->filled('area')) {
            $query->where('area', $request->area);
        }

        if ($request->filled('city')) {
            $query->where('city', $request->city);
        }

        if ($request->filled('max_budget')) {
            $query->where('estimated_budget', '<=', (float) $request->max_budget);
        }

        $perPage = min((int) $request->get('per_page', 12), 50);
        $plans = $query->orderBy('date', 'asc')->paginate($perPage);

        return response()->json([
            'status' => 'success',
            'data' => $plans->items(),
            'pagination' => [
                'current_page' => $plans->currentPage(),
                'last_page' => $plans->lastPage(),
                'per_page' => $plans->perPage(),
                'total' => $plans->total(),
            ],
        ]);
    }

    public function show($id)
    {
        $plan = Plan::with([
            'category',
            'host:id,name,username,avatar_url,bio,city',
            'participants.user:id,name,username,avatar_url',
        ])
        ->where('id', $id)
        ->orWhere('slug', $id)
        ->firstOrFail();

        return response()->json([
            'status' => 'success',
            'data' => $plan,
        ]);
    }

    public function store(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|string',
            'end_time' => 'nullable|string',
            'venue_name' => 'required|string',
            'address' => 'required|string',
            'city' => 'nullable|string',
            'area' => 'required|string',
            'estimated_budget' => 'nullable|numeric|min:0',
            'min_participants' => 'nullable|integer|min:2',
            'max_participants' => 'nullable|integer|min:2|max:50',
            'is_public' => 'nullable|boolean',
            'requires_approval' => 'nullable|boolean',
            'safety_notes' => 'nullable|string',
            'cover_image' => 'nullable|string',
            'tags' => 'nullable|array',
            'itinerary' => 'nullable|array',
        ]);

        $slugBase = Str::slug($validated['title']);
        $slug = $slugBase . '-' . Str::random(5);

        $plan = Plan::create([
            'title' => $validated['title'],
            'slug' => $slug,
            'description' => $validated['description'],
            'category_id' => $validated['category_id'],
            'host_id' => $user->id,
            'date' => $validated['date'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'] ?? null,
            'venue_name' => $validated['venue_name'],
            'address' => $validated['address'],
            'city' => $validated['city'] ?? 'Mumbai',
            'area' => $validated['area'],
            'estimated_budget' => $validated['estimated_budget'] ?? 0,
            'min_participants' => $validated['min_participants'] ?? 2,
            'max_participants' => $validated['max_participants'] ?? 10,
            'current_participants' => 1,
            'is_public' => $validated['is_public'] ?? true,
            'requires_approval' => $validated['requires_approval'] ?? true,
            'safety_notes' => $validated['safety_notes'] ?? 'Always meet in public spots and respect personal boundaries.',
            'cover_image' => $validated['cover_image'] ?? 'https://images.unsplash.com/photo-1511632765486-a01980e01a18?w=800&auto=format&fit=crop&q=80',
            'tags' => $validated['tags'] ?? ['Explore', 'Social', 'Weekend'],
            'itinerary' => $validated['itinerary'] ?? [],
            'status' => 'active',
        ]);

        // Add host as the initial approved participant
        PlanParticipant::create([
            'plan_id' => $plan->id,
            'user_id' => $user->id,
            'status' => 'approved',
            'role' => 'host',
            'note' => 'Plan organizer and host.',
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Plan created! Your outing is live on Let\'sGo.',
            'data' => $plan->load(['category', 'host', 'participants.user']),
        ], 201);
    }

    public function join(Request $request, $id)
    {
        $user = $request->user();
        $plan = Plan::findOrFail($id);

        if ($plan->status === 'cancelled') {
            return response()->json([
                'status' => 'error',
                'message' => 'This outing plan has been cancelled.',
            ], 422);
        }

        if ($plan->current_participants >= $plan->max_participants) {
            return response()->json([
                'status' => 'error',
                'message' => 'This plan is already full!',
            ], 422);
        }

        $existing = PlanParticipant::where('plan_id', $plan->id)
            ->where('user_id', $user->id)
            ->first();

        if ($existing) {
            if ($existing->status === 'approved') {
                return response()->json([
                    'status' => 'info',
                    'message' => 'You are already a confirmed participant!',
                ]);
            }
            if ($existing->status === 'pending') {
                return response()->json([
                    'status' => 'info',
                    'message' => 'Your join request is already pending host approval.',
                ]);
            }
        }

        $autoApprove = ! $plan->requires_approval;
        $status = $autoApprove ? 'approved' : 'pending';

        $participant = PlanParticipant::updateOrCreate(
            ['plan_id' => $plan->id, 'user_id' => $user->id],
            [
                'status' => $status,
                'role' => 'member',
                'note' => $request->input('note', 'Excited to join this activity!'),
            ]
        );

        if ($autoApprove) {
            $plan->increment('current_participants');
            if ($plan->current_participants >= $plan->max_participants) {
                $plan->update(['status' => 'full']);
            }
        }

        // Notify Host
        Notification::create([
            'user_id' => $plan->host_id,
            'type' => $autoApprove ? 'participant_joined' : 'join_request',
            'title' => $autoApprove ? "{$user->name} joined your plan!" : "New join request from {$user->name}",
            'message' => "{$user->name} wants to join \"{$plan->title}\".",
            'action_url' => "/plans/{$plan->id}",
            'data' => [
                'plan_id' => $plan->id,
                'user_id' => $user->id,
                'requires_approval' => $plan->requires_approval,
            ],
        ]);

        return response()->json([
            'status' => 'success',
            'message' => $autoApprove ? 'You have joined the plan!' : 'Join request sent to the host. You will be notified once approved.',
            'participant' => $participant,
            'plan_status' => $plan->status,
        ]);
    }

    public function respondRequest(Request $request, $id, $participantId)
    {
        $user = $request->user();
        $plan = Plan::findOrFail($id);

        if ($plan->host_id !== $user->id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized. Only the host can approve or reject join requests.',
            ], 403);
        }

        $participant = PlanParticipant::where('plan_id', $plan->id)
            ->where('id', $participantId)
            ->firstOrFail();

        $action = $request->input('action'); // 'approve' or 'reject'

        if ($action === 'approve') {
            if ($plan->current_participants >= $plan->max_participants) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Plan is at maximum capacity.',
                ], 422);
            }

            $participant->update(['status' => 'approved']);
            $plan->increment('current_participants');
            if ($plan->current_participants >= $plan->max_participants) {
                $plan->update(['status' => 'full']);
            }

            // Notify user
            Notification::create([
                'user_id' => $participant->user_id,
                'type' => 'request_approved',
                'title' => 'You are in! Join request approved.',
                'message' => "The host approved your request to join \"{$plan->title}\".",
                'action_url' => "/plans/{$plan->id}",
                'data' => ['plan_id' => $plan->id],
            ]);

            $message = 'Participant approved!';
        } else {
            $participant->update(['status' => 'rejected']);

            Notification::create([
                'user_id' => $participant->user_id,
                'type' => 'request_rejected',
                'title' => 'Join request update',
                'message' => "Your request to join \"{$plan->title}\" could not be approved at this time.",
                'action_url' => "/plans/{$plan->id}",
                'data' => ['plan_id' => $plan->id],
            ]);

            $message = 'Participant request rejected.';
        }

        return response()->json([
            'status' => 'success',
            'message' => $message,
            'participant' => $participant,
        ]);
    }

    public function cancelParticipation(Request $request, $id)
    {
        $user = $request->user();
        $plan = Plan::findOrFail($id);

        $participant = PlanParticipant::where('plan_id', $plan->id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        $wasApproved = $participant->status === 'approved';
        $participant->update(['status' => 'cancelled']);

        if ($wasApproved && $plan->current_participants > 1) {
            $plan->decrement('current_participants');
            if ($plan->status === 'full') {
                $plan->update(['status' => 'active']);
            }
        }

        return response()->json([
            'status' => 'success',
            'message' => 'You have left this plan.',
        ]);
    }
}
