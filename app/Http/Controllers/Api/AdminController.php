<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Event;
use App\Models\Place;
use App\Models\Plan;
use App\Models\Report;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    private function checkAdmin(Request $request)
    {
        $user = $request->user();
        if (! $user || ! in_array($user->role, ['admin', 'moderator'])) {
            abort(403, 'Unauthorized. Admin privileges required.');
        }
    }

    public function stats(Request $request)
    {
        $this->checkAdmin($request);

        return response()->json([
            'status' => 'success',
            'data' => [
                'total_users' => User::count(),
                'total_places' => Place::count(),
                'total_events' => Event::count(),
                'active_plans' => Plan::where('status', 'active')->count(),
                'pending_reports' => Report::where('status', 'pending')->count(),
                'categories_count' => Category::count(),
                'verified_places' => Place::where('is_verified', true)->count(),
                'verified_events' => Event::where('organizer_verified', true)->count(),
            ],
        ]);
    }

    public function reports(Request $request)
    {
        $this->checkAdmin($request);

        $reports = Report::with('reporter:id,name,email')
            ->latest()
            ->paginate(20);

        return response()->json([
            'status' => 'success',
            'data' => $reports->items(),
            'pagination' => [
                'current_page' => $reports->currentPage(),
                'last_page' => $reports->lastPage(),
                'total' => $reports->total(),
            ],
        ]);
    }

    public function updateReport(Request $request, $id)
    {
        $this->checkAdmin($request);

        $report = Report::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:pending,reviewed,dismissed,actioned',
            'admin_notes' => 'nullable|string',
        ]);

        $report->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Report status updated.',
            'data' => $report,
        ]);
    }

    public function users(Request $request)
    {
        $this->checkAdmin($request);

        $query = User::latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%");
            });
        }

        $users = $query->paginate(20);

        return response()->json([
            'status' => 'success',
            'data' => $users->items(),
            'pagination' => [
                'current_page' => $users->currentPage(),
                'last_page' => $users->lastPage(),
                'total' => $users->total(),
            ],
        ]);
    }

    public function toggleUserSuspension(Request $request, $id)
    {
        $this->checkAdmin($request);

        $user = User::findOrFail($id);
        $user->is_suspended = ! $user->is_suspended;
        $user->save();

        return response()->json([
            'status' => 'success',
            'message' => $user->is_suspended ? 'User account suspended.' : 'User account reactivated.',
            'user' => $user,
        ]);
    }

    public function savePlace(Request $request, $id = null)
    {
        $this->checkAdmin($request);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'subcategory' => 'nullable|string',
            'city' => 'required|string',
            'area' => 'required|string',
            'address' => 'required|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'estimated_cost' => 'nullable|numeric',
            'price_range' => 'nullable|integer|between:1,4',
            'cover_image' => 'nullable|string',
            'tags' => 'nullable|array',
            'facilities' => 'nullable|array',
            'best_time_to_visit' => 'nullable|string',
            'is_featured' => 'nullable|boolean',
            'is_verified' => 'nullable|boolean',
        ]);

        if ($id) {
            $place = Place::findOrFail($id);
            $place->update($validated);
            $message = 'Place updated successfully.';
        } else {
            $validated['slug'] = Str::slug($validated['name']) . '-' . Str::random(4);
            $validated['created_by'] = $request->user()->id;
            $place = Place::create($validated);
            $message = 'New place created successfully.';
        }

        return response()->json([
            'status' => 'success',
            'message' => $message,
            'data' => $place,
        ]);
    }

    public function deletePlace(Request $request, $id)
    {
        $this->checkAdmin($request);

        $place = Place::findOrFail($id);
        $place->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Place removed.',
        ]);
    }
}
