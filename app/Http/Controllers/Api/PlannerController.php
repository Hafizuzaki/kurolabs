<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Planner;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PlannerController extends Controller
{
    /**
     * GET /api/planners
     */
    public function index(Request $request): JsonResponse
    {
        $query = Planner::where('user_id', auth('api')->id());

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter by date range
        if ($request->has('from')) {
            $query->where('start_date', '>=', $request->from);
        }
        if ($request->has('to')) {
            $query->where('start_date', '<=', $request->to);
        }

        // Filter by priority
        if ($request->has('priority')) {
            $query->byPriority($request->priority);
        }

        $planners = $query->orderBy('start_date')
                          ->orderBy('start_time')
                          ->get();

        return response()->json([
            'success' => true,
            'data' => $planners,
        ]);
    }

    /**
     * GET /api/planners/{id}
     */
    public function show(int $id): JsonResponse
    {
        $planner = Planner::findOrFail($id);
        $user = auth('api')->user();

        if ($planner->user_id !== $user->id && !$user->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'You can only view your own planner events.',
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => $planner,
        ]);
    }

    /**
     * POST /api/planners
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date'  => 'required|date',
            'end_date'    => 'nullable|date|after_or_equal:start_date',
            'start_time'  => 'nullable|date_format:H:i',
            'end_time'    => 'nullable|date_format:H:i',
            'priority'    => 'nullable|in:low,medium,high,urgent',
            'status'      => 'nullable|in:pending,in_progress,completed,cancelled',
            'color'       => 'nullable|string|max:7',
        ]);

        $validated['user_id'] = auth('api')->id();

        $planner = Planner::create($validated);

        ActivityLog::log('created', 'Planner', $planner->id);

        return response()->json([
            'success' => true,
            'message' => 'Planner event created.',
            'data' => $planner,
        ], 201);
    }

    /**
     * PUT /api/planners/{id}
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $planner = Planner::findOrFail($id);
        $user = auth('api')->user();

        if ($planner->user_id !== $user->id && !$user->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'You can only edit your own planner events.',
            ], 403);
        }

        $validated = $request->validate([
            'title'       => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'start_date'  => 'sometimes|date',
            'end_date'    => 'nullable|date|after_or_equal:start_date',
            'start_time'  => 'nullable|date_format:H:i',
            'end_time'    => 'nullable|date_format:H:i',
            'priority'    => 'nullable|in:low,medium,high,urgent',
            'status'      => 'nullable|in:pending,in_progress,completed,cancelled',
            'color'       => 'nullable|string|max:7',
        ]);

        $planner->update($validated);

        ActivityLog::log('updated', 'Planner', $planner->id);

        return response()->json([
            'success' => true,
            'message' => 'Planner event updated.',
            'data' => $planner->fresh(),
        ]);
    }

    /**
     * DELETE /api/planners/{id}
     */
    public function destroy(int $id): JsonResponse
    {
        $planner = Planner::findOrFail($id);
        $user = auth('api')->user();

        if ($planner->user_id !== $user->id && !$user->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'You can only delete your own planner events.',
            ], 403);
        }

        ActivityLog::log('deleted', 'Planner', $planner->id);

        $planner->delete();

        return response()->json([
            'success' => true,
            'message' => 'Planner event deleted.',
        ]);
    }
}
