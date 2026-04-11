<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * GET /api/admin/users
     */
    public function listUsers(Request $request): JsonResponse
    {
        $query = User::with('role:id,name,slug');

        if ($request->has('role')) {
            $query->whereHas('role', fn($q) => $q->where('slug', $request->role));
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->orderByDesc('created_at')
                       ->paginate($request->get('per_page', 20));

        return response()->json([
            'success' => true,
            'data' => $users,
        ]);
    }

    /**
     * PUT /api/admin/users/{id}/role
     */
    public function updateRole(Request $request, int $id): JsonResponse
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'role_id' => 'required|exists:roles,id',
        ]);

        $oldRole = $user->role_id;
        $user->update(['role_id' => $validated['role_id']]);

        ActivityLog::log('role_changed', 'User', $user->id,
            ['role_id' => $oldRole],
            ['role_id' => $validated['role_id']]
        );

        return response()->json([
            'success' => true,
            'message' => 'User role updated.',
            'data' => $user->fresh()->load('role'),
        ]);
    }

    /**
     * PATCH /api/admin/users/{id}/status
     */
    public function updateStatus(Request $request, int $id): JsonResponse
    {
        $user = User::findOrFail($id);

        // Prevent admin from suspending themselves
        if ($user->id === auth('api')->id()) {
            return response()->json([
                'success' => false,
                'message' => 'You cannot change your own status.',
            ], 422);
        }

        $validated = $request->validate([
            'status' => 'required|in:active,suspended,pending',
        ]);

        $oldStatus = $user->status;
        $user->update(['status' => $validated['status']]);

        ActivityLog::log('status_changed', 'User', $user->id,
            ['status' => $oldStatus],
            ['status' => $validated['status']]
        );

        return response()->json([
            'success' => true,
            'message' => "User status changed to {$validated['status']}.",
            'data' => $user->fresh(),
        ]);
    }

    /**
     * DELETE /api/admin/users/{id}
     */
    public function deleteUser(int $id): JsonResponse
    {
        $user = User::findOrFail($id);

        if ($user->id === auth('api')->id()) {
            return response()->json([
                'success' => false,
                'message' => 'You cannot delete your own account.',
            ], 422);
        }

        ActivityLog::log('deleted', 'User', $user->id, $user->toArray());

        $user->delete(); // soft delete

        return response()->json([
            'success' => true,
            'message' => 'User deleted.',
        ]);
    }

    /**
     * GET /api/admin/activity-logs
     */
    public function activityLogs(Request $request): JsonResponse
    {
        $query = ActivityLog::with('user:id,name,email');

        if ($request->has('action')) {
            $query->where('action', $request->action);
        }

        if ($request->has('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->has('model_type')) {
            $query->where('model_type', $request->model_type);
        }

        $logs = $query->orderByDesc('created_at')
                      ->paginate($request->get('per_page', 50));

        return response()->json([
            'success' => true,
            'data' => $logs,
        ]);
    }

    /**
     * GET /api/admin/roles
     */
    public function roles(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => Role::withCount('users')->get(),
        ]);
    }
}
