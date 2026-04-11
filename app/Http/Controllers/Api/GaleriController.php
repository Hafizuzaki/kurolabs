<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Galeri;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GaleriController extends Controller
{
    /**
     * GET /api/galeri
     */
    public function index(Request $request): JsonResponse
    {
        $query = Galeri::published()->with('user:id,name,avatar');

        if ($request->has('file_type')) {
            $query->where('file_type', 'like', $request->file_type . '%');
        }

        $items = $query->orderByDesc('created_at')
            ->paginate($request->get('per_page', 20));

        return response()->json([
            'success' => true,
            'data' => $items,
        ]);
    }

    /**
     * GET /api/galeri/{id}
     */
    public function show(int $id): JsonResponse
    {
        $item = Galeri::with('user:id,name,avatar')->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $item,
        ]);
    }

    /**
     * POST /api/galeri
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'file'        => 'required|file|mimes:jpg,jpeg,png,gif,webp,mp4,mov,pdf|max:20480', // 20MB
        ]);

        $file = $request->file('file');
        $path = $file->store('galeri', 'public');

        $item = Galeri::create([
            'user_id'     => auth('api')->id(),
            'title'       => $validated['title'],
            'description' => $validated['description'] ?? null,
            'file_path'   => $path,
            'file_type'   => $file->getMimeType(),
            'file_size'   => $file->getSize(),
        ]);

        ActivityLog::log('created', 'Galeri', $item->id, null, $item->toArray());

        return response()->json([
            'success' => true,
            'message' => 'Gallery item uploaded.',
            'data' => $item->load('user:id,name,avatar'),
        ], 201);
    }

    /**
     * PUT /api/galeri/{id}
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $item = Galeri::findOrFail($id);
        $user = auth('api')->user();

        if ($item->user_id !== $user->id && !$user->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'You can only edit your own content.',
            ], 403);
        }

        $validated = $request->validate([
            'title'       => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'file'        => 'nullable|file|mimes:jpg,jpeg,png,gif,webp,mp4,mov,pdf|max:20480', // 20MB
        ]);

        if ($request->hasFile('file')) {
            if ($item->file_path) {
                Storage::disk('public')->delete($item->file_path);
            }

            $file = $request->file('file');
            $path = $file->store('galeri', 'public');

            $validated['file_path'] = $path;
            $validated['file_type'] = $file->getMimeType();
            $validated['file_size'] = $file->getSize();
        }

        $oldValues = $item->toArray();
        $item->update($validated);

        ActivityLog::log('updated', 'Galeri', $item->id, $oldValues, $item->fresh()->toArray());

        return response()->json([
            'success' => true,
            'message' => 'Gallery item updated.',
            'data' => $item->fresh(),
        ]);
    }

    /**
     * DELETE /api/galeri/{id}
     */
    public function destroy(int $id): JsonResponse
    {
        $item = Galeri::findOrFail($id);
        $user = auth('api')->user();

        if ($item->user_id !== $user->id && !$user->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'You can only delete your own content.',
            ], 403);
        }

        Storage::disk('public')->delete($item->file_path);

        ActivityLog::log('deleted', 'Galeri', $item->id, $item->toArray());

        $item->delete();

        return response()->json([
            'success' => true,
            'message' => 'Gallery item deleted.',
        ]);
    }

    /**
     * PATCH /api/admin/galeri/{id}/status
     */
    public function moderate(Request $request, int $id): JsonResponse
    {
        $item = Galeri::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:published,flagged,removed',
        ]);

        $oldStatus = $item->status;
        $item->update($validated);

        ActivityLog::log('moderated', 'Galeri', $item->id,
            ['status' => $oldStatus],
            ['status' => $validated['status']]
        );

        return response()->json([
            'success' => true,
            'message' => "Galeri item status changed to {$validated['status']}.",
            'data' => $item,
        ]);
    }
}
