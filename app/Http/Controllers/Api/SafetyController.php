<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\UserBlock;
use Illuminate\Http\Request;

class SafetyController extends Controller
{
    public function report(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'reportable_type' => 'required|string|in:user,plan,event,place',
            'reportable_id' => 'required|integer',
            'reason' => 'required|string|max:255',
            'details' => 'nullable|string|max:1000',
        ]);

        $report = Report::create([
            'reporter_id' => $user->id,
            'reportable_type' => $validated['reportable_type'],
            'reportable_id' => $validated['reportable_id'],
            'reason' => $validated['reason'],
            'details' => $validated['details'] ?? null,
            'status' => 'pending',
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Report submitted. Our trust & safety team will review it shortly.',
            'data' => $report,
        ], 201);
    }

    public function blockUser(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'blocked_user_id' => 'required|exists:users,id',
        ]);

        if ($user->id === (int) $validated['blocked_user_id']) {
            return response()->json([
                'status' => 'error',
                'message' => 'You cannot block yourself.',
            ], 422);
        }

        UserBlock::firstOrCreate([
            'user_id' => $user->id,
            'blocked_user_id' => $validated['blocked_user_id'],
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'User blocked. You will no longer see content or plans from them.',
        ]);
    }

    public function unblockUser(Request $request, $blockedUserId)
    {
        $user = $request->user();

        UserBlock::where('user_id', $user->id)
            ->where('blocked_user_id', $blockedUserId)
            ->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'User unblocked.',
        ]);
    }

    public function guidelines()
    {
        return response()->json([
            'status' => 'success',
            'guidelines' => [
                [
                    'title' => 'Always Meet in Well-Lit Public Places',
                    'description' => 'For your first meetup, always pick vibrant public spots like busy cafes, public parks, or recognized venues. Never agree to meet in isolated or private residences.',
                ],
                [
                    'title' => 'Keep Communication on Let\'sGo',
                    'description' => 'Coordinate plan details through the platform before moving to personal contact channels.',
                ],
                [
                    'title' => 'Share Your Plans with Friends or Family',
                    'description' => 'Let someone you trust know where you are going, who you are meeting, and when you expect to return.',
                ],
                [
                    'title' => 'Zero Tolerance for Harassment',
                    'description' => 'Let\'sGo is an experience-first community, not a dating app. Inappropriate advances, harassment, or safety violations will result in an immediate account ban.',
                ],
                [
                    'title' => 'Emergency Helpline Numbers (Mumbai)',
                    'description' => 'Police: 100 / 112 | Women\'s Helpline: 1091 / 103 | Ambulance: 108',
                ],
            ],
        ]);
    }
}
