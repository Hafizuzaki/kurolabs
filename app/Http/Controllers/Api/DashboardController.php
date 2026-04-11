<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Galeri;
use App\Models\MadingItem;
use App\Models\Note;
use App\Models\Planner;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    /**
     * GET /api/dashboard
     * Dashboard summary — accessible to all authenticated users.
     */
    public function index(): JsonResponse
    {
        $user = auth('api')->user();
        $data = [];

        // Everyone sees basic stats
        $data['total_mading_items'] = MadingItem::published()->count();
        $data['total_galeri_items'] = Galeri::published()->count();

        // User & Admin see their own content counts
        if ($user->hasRole('user', 'admin')) {
            $data['my_mading_items'] = MadingItem::where('user_id', $user->id)->count();
            $data['my_galeri_items'] = Galeri::where('user_id', $user->id)->count();
            $data['my_notes'] = Note::where('user_id', $user->id)->count();
            $data['my_planners'] = Planner::where('user_id', $user->id)->count();
            $data['upcoming_events'] = Planner::where('user_id', $user->id)
                ->upcoming()
                ->limit(5)
                ->get(['id', 'title', 'start_date', 'priority', 'status']);
        }

        // Recent activity (own)
        $data['recent_activity'] = ActivityLog::where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->limit(10)
            ->get(['action', 'model_type', 'created_at']);

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    /**
     * GET /api/admin/dashboard/stats
     * Detailed admin statistics.
     */
    public function adminStats(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => [
                'total_users' => User::count(),
                'active_users' => User::where('status', 'active')->count(),
                'suspended_users' => User::where('status', 'suspended')->count(),
                'users_by_role' => User::selectRaw('role_id, COUNT(*) as count')
                    ->groupBy('role_id')
                    ->with('role:id,name')
                    ->get(),
                'total_mading_items' => MadingItem::count(),
                'flagged_mading_items' => MadingItem::where('status', 'flagged')->count(),
                'total_galeri_items' => Galeri::count(),
                'flagged_galeri_items' => Galeri::where('status', 'flagged')->count(),
                'total_notes' => Note::count(),
                'total_planners' => Planner::count(),
                'recent_signups' => User::orderByDesc('created_at')
                    ->limit(5)
                    ->get(['id', 'name', 'email', 'created_at']),
                'recent_activity' => ActivityLog::with('user:id,name')
                    ->orderByDesc('created_at')
                    ->limit(20)
                    ->get(),
            ],
        ]);
    }
}
