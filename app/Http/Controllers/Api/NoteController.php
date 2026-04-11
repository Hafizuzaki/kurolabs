<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Note;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class NoteController extends Controller
{
    /**
     * GET /api/notes
     * List own notes (User & Admin only).
     */
    public function index(): JsonResponse
    {
        $notes = Note::where('user_id', auth('api')->id())
            ->orderByDesc('is_pinned')
            ->orderByDesc('updated_at')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $notes,
        ]);
    }

    /**
     * GET /api/notes/{id}
     */
    public function show(int $id): JsonResponse
    {
        $note = Note::findOrFail($id);
        $user = auth('api')->user();

        if ($note->user_id !== $user->id && !$user->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'You can only view your own notes.',
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => $note,
        ]);
    }

    /**
     * POST /api/notes
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title'     => 'required|string|max:255',
            'content'   => 'nullable|string',
            'image'     => 'nullable|image|max:5120', // 5MB
            'color'     => 'nullable|string|max:7',
            'is_pinned' => 'nullable|boolean',
        ]);

        $validated['user_id'] = auth('api')->id();

        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')->store('notes/images', 'public');
        }

        $note = Note::create($validated);

        ActivityLog::log('created', 'Note', $note->id);

        return response()->json([
            'success' => true,
            'message' => 'Note created.',
            'data' => $note,
        ], 201);
    }

    /**
     * PUT /api/notes/{id}
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $note = Note::findOrFail($id);
        $user = auth('api')->user();

        if ($note->user_id !== $user->id && !$user->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'You can only edit your own notes.',
            ], 403);
        }

        $validated = $request->validate([
            'title'     => 'sometimes|string|max:255',
            'content'   => 'nullable|string',
            'image'     => 'nullable|image|max:5120', // 5MB
            'remove_image' => 'nullable|boolean',
            'color'     => 'nullable|string|max:7',
            'is_pinned' => 'nullable|boolean',
        ]);

        if (!empty($validated['remove_image'])) {
            if ($note->image_path) {
                Storage::disk('public')->delete($note->image_path);
            }
            $validated['image_path'] = null;
        }
        unset($validated['remove_image']);

        if ($request->hasFile('image')) {
            if ($note->image_path) {
                Storage::disk('public')->delete($note->image_path);
            }
            $validated['image_path'] = $request->file('image')->store('notes/images', 'public');
        }

        $note->update($validated);

        ActivityLog::log('updated', 'Note', $note->id);

        return response()->json([
            'success' => true,
            'message' => 'Note updated.',
            'data' => $note->fresh(),
        ]);
    }

    /**
     * DELETE /api/notes/{id}
     */
    public function destroy(int $id): JsonResponse
    {
        $note = Note::findOrFail($id);
        $user = auth('api')->user();

        if ($note->user_id !== $user->id && !$user->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'You can only delete your own notes.',
            ], 403);
        }

        ActivityLog::log('deleted', 'Note', $note->id);

        if ($note->image_path) {
            Storage::disk('public')->delete($note->image_path);
        }

        $note->delete();

        return response()->json([
            'success' => true,
            'message' => 'Note deleted.',
        ]);
    }
}
