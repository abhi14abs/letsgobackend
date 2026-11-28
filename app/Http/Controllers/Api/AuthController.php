<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Collection;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
            'city' => 'nullable|string',
        ]);

        $usernameBase = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', explode('@', $validated['email'])[0]));
        $username = $usernameBase;
        $counter = 1;
        while (User::where('username', $username)->exists()) {
            $username = $usernameBase . $counter++;
        }

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'username' => $username,
            'password' => Hash::make($validated['password']),
            'city' => $validated['city'] ?? 'Mumbai',
            'avatar_url' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=200&auto=format&fit=crop&q=80',
            'interests' => ['Cafes', 'Rooftops', 'Live Music', 'Sunset Spots'],
            'budget_preference' => 'moderate',
            'role' => 'user',
        ]);

        // Create initial default collections
        Collection::create([
            'user_id' => $user->id,
            'title' => 'Mumbai Wishlist',
            'slug' => 'mumbai-wishlist',
            'description' => 'Places and experiences I want to explore soon',
            'is_public' => true,
        ]);

        Collection::create([
            'user_id' => $user->id,
            'title' => 'Weekend Vibes',
            'slug' => 'weekend-vibes',
            'description' => 'Chill spots and fun hangouts for Saturday and Sunday',
            'is_public' => true,
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'status' => 'success',
            'message' => 'Registration successful! Welcome to Let\'sGo.',
            'user' => $user,
            'token' => $token,
        ], 201);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials do not match our records.'],
            ]);
        }

        if ($user->is_suspended) {
            return response()->json([
                'status' => 'error',
                'message' => 'Your account has been suspended for safety and moderation reasons.',
            ], 403);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'status' => 'success',
            'message' => 'Welcome back to Let\'sGo!',
            'user' => $user,
            'token' => $token,
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Logged out successfully.',
        ]);
    }

    public function me(Request $request)
    {
        $user = $request->user();
        $unreadNotifications = $user->userNotifications()->where('is_read', false)->count();
        $hostedCount = $user->hostedPlans()->count();
        $joinedCount = $user->planParticipations()->where('status', 'approved')->count();
        $collectionsCount = $user->collections()->count();

        return response()->json([
            'status' => 'success',
            'user' => $user,
            'stats' => [
                'unread_notifications' => $unreadNotifications,
                'hosted_plans' => $hostedCount,
                'joined_plans' => $joinedCount,
                'collections_count' => $collectionsCount,
            ],
        ]);
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'username' => 'sometimes|nullable|string|max:50|unique:users,username,' . $user->id,
            'bio' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'budget_preference' => 'nullable|string|in:budget-friendly,moderate,premium,flexible',
            'avatar_url' => 'nullable|string|url',
            'interests' => 'nullable|array',
            'preferences' => 'nullable|array',
        ]);

        $user->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Profile updated successfully!',
            'user' => $user,
        ]);
    }

    public function onboarding(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'city' => 'required|string',
            'interests' => 'required|array|min:1',
            'budget_preference' => 'required|string|in:budget-friendly,moderate,premium,flexible',
            'preferences' => 'nullable|array',
        ]);

        $user->update([
            'city' => $validated['city'],
            'interests' => $validated['interests'],
            'budget_preference' => $validated['budget_preference'],
            'preferences' => $validated['preferences'] ?? [],
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Onboarding complete! Enjoy exploring your city.',
            'user' => $user,
        ]);
    }
}
