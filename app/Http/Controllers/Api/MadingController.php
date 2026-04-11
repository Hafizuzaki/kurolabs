<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\MadingItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MadingController extends Controller
{
    /**
     * GET /api/mading
     * List all published mading items.
     */
    public function index(Request $request): JsonResponse
    {
        $query = MadingItem::published()
            ->with('user:id,name,avatar');

        // Optional filtering
        if ($request->has('type')) {
            $query->byType($request->type);
        }

        $items = $query->orderBy('z_index', 'desc')
            ->orderByDesc('updated_at')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $items,
        ]);
    }

    /**
     * GET /api/mading/{id}
     */
    public function show(int $id): JsonResponse
    {
        $item = MadingItem::with('user:id,name,avatar')->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $item,
        ]);
    }

    /**
     * POST /api/mading
     * Create a new mading item (User & Admin only).
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'type'        => 'required|in:sticky_note,story,image,text,drawing',
            'title'       => 'nullable|string|max:255',
            'content'     => 'nullable|string',
            'canvas_data' => 'nullable|json',
            'image'       => 'nullable|image|max:5120', // 5MB
            'position_x'  => 'nullable|integer',
            'position_y'  => 'nullable|integer',
            'width'       => 'nullable|integer|min:50',
            'height'      => 'nullable|integer|min:50',
            'z_index'     => 'nullable|integer',
        ]);

        $validated['user_id'] = auth('api')->id();

        // Handle image upload
        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')
                ->store('mading/images', 'public');
        }

        // Parse canvas_data from JSON string to array
        if (isset($validated['canvas_data'])) {
            $validated['canvas_data'] = json_decode($validated['canvas_data'], true);
        }

        $item = MadingItem::create($validated);

        ActivityLog::log('created', 'MadingItem', $item->id, null, $item->toArray());

        // Broadcast the event for real-time collaboration
        broadcast(new \App\Events\MadingItemUpdated($item, 'created'))->toOthers();

        return response()->json([
            'success' => true,
            'message' => 'Mading item created.',
            'data' => $item->load('user:id,name,avatar'),
        ], 201);
    }

    /**
     * PUT /api/mading/{id}
     * Update a mading item (Owner or Admin only).
     * Canvas properties (position, size, rotation) can only be edited by owner or admin.
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $item = MadingItem::findOrFail($id);
        $user = auth('api')->user();
        $isOwner = $item->user_id === $user->id;
        $isAdmin = $user->isAdmin();

        // General ownership check
        if (!$isOwner && !$isAdmin) {
            return response()->json([
                'success' => false,
                'message' => 'You can only edit your own content.',
            ], 403);
        }

        // Canvas layout properties - only owner or admin can edit
        $canvasProperties = ['canvas_data', 'position_x', 'position_y', 'width', 'height', 'z_index'];
        foreach ($canvasProperties as $prop) {
            if ($request->has($prop) && !$isOwner && !$isAdmin) {
                return response()->json([
                    'success' => false,
                    'message' => "Only the creator can modify layout properties. ($prop)",
                ], 403);
            }
        }

        $validated = $request->validate([
            'title'       => 'nullable|string|max:255',
            'content'     => 'nullable|string',
            'canvas_data' => 'nullable|json',
            'position_x'  => 'nullable|integer',
            'position_y'  => 'nullable|integer',
            'width'       => 'nullable|integer|min:50',
            'height'      => 'nullable|integer|min:50',
            'z_index'     => 'nullable|integer',
        ]);

        if (isset($validated['canvas_data'])) {
            $validated['canvas_data'] = json_decode($validated['canvas_data'], true);
        }

        $oldValues = $item->toArray();
        $item->update($validated);

        ActivityLog::log('updated', 'MadingItem', $item->id, $oldValues, $item->fresh()->toArray());

        broadcast(new \App\Events\MadingItemUpdated($item->fresh(), 'updated'))->toOthers();

        return response()->json([
            'success' => true,
            'message' => 'Mading item updated.',
            'data' => $item->fresh()->load('user:id,name,avatar'),
        ]);
    }

    /**
     * DELETE /api/mading/{id}
     * Delete a mading item (Owner or Admin only).
     */
    public function destroy(int $id): JsonResponse
    {
        $item = MadingItem::findOrFail($id);
        $user = auth('api')->user();

        if ($item->user_id !== $user->id && !$user->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'You can only delete your own content.',
            ], 403);
        }

        // Delete associated image if exists
        if ($item->image_path) {
            Storage::disk('public')->delete($item->image_path);
        }

        ActivityLog::log('deleted', 'MadingItem', $item->id, $item->toArray());

        broadcast(new \App\Events\MadingItemUpdated($item, 'deleted'))->toOthers();

        $item->delete(); // soft delete

        return response()->json([
            'success' => true,
            'message' => 'Mading item deleted.',
        ]);
    }

    /**
     * PATCH /api/admin/mading/{id}/status
     * Admin moderation — change item status (flag/remove/publish).
     */
    public function moderate(Request $request, int $id): JsonResponse
    {
        $item = MadingItem::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:published,flagged,removed',
        ]);

        $oldStatus = $item->status;
        $item->update($validated);

        ActivityLog::log(
            'moderated',
            'MadingItem',
            $item->id,
            ['status' => $oldStatus],
            ['status' => $validated['status']]
        );

        return response()->json([
            'success' => true,
            'message' => "Mading item status changed to {$validated['status']}.",
            'data' => $item,
        ]);
    }

    /**
     * POST /api/mading/canvas-presence/ping
     * Track active editors in the canvas editor
     */
    public function canvasPresencePing(Request $request): JsonResponse
    {
        $user = auth('api')->user();
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 401);
        }

        // Store user presence in cache with 45 second TTL
        $cacheKey = "mading_canvas_presence:{$user->id}";
        cache()->put($cacheKey, [
            'id' => $user->id,
            'name' => $user->name,
            'role' => $user->role?->slug,
            'avatar' => $user->avatar,
            'last_seen' => now(),
        ], now()->addSeconds(45));

        return response()->json([
            'success' => true,
            'message' => 'Presence updated',
        ]);
    }

    /**
     * GET /api/mading/canvas-presence/list
     * Get all active editors in canvas editor
     */
    public function canvasPresenceList(Request $request): JsonResponse
    {
        // Get all active presence entries
        $cachePattern = 'mading_canvas_presence:*';
        
        // Laravel doesn't have pattern matching for generic cache, so we need to track manually
        // For now, return empty - this can be extended with a database-backed presence system
        $presences = [];
        
        // In production, you'd want to store this in a table or Redis with pattern support
        // For now, we'll return users from cache keys we can enumerate
        // This is a simplified version - in real implementation use Redis directly
        
        return response()->json([
            'success' => true,
            'data' => $presences,
        ]);
    }
}

