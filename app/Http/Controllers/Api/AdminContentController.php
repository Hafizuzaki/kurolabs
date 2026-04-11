<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Galeri;
use App\Models\MadingItem;
use App\Models\Note;
use App\Models\Planner;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminContentController extends Controller
{
    /**
     * GET /api/admin/mading
     * List all mading items (all statuses) for admin dashboard.
     */
    public function mading(Request $request): JsonResponse
    {
        $query = MadingItem::query()->with('user:id,name,email,avatar');

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }
        if ($request->has('type')) {
            $query->byType($request->type);
        }

        $items = $query->orderByDesc('updated_at')
            ->limit((int) $request->get('limit', 200))
            ->get();

        return response()->json(['success' => true, 'data' => $items]);
    }

    /**
     * GET /api/admin/galeri
     * List all gallery items (all statuses) for admin dashboard.
     */
    public function galeri(Request $request): JsonResponse
    {
        $query = Galeri::query()->with('user:id,name,email,avatar');

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }
        if ($request->has('file_type')) {
            $query->where('file_type', 'like', $request->file_type . '%');
        }

        $items = $query->orderByDesc('created_at')
            ->limit((int) $request->get('limit', 200))
            ->get();

        return response()->json(['success' => true, 'data' => $items]);
    }

    /**
     * GET /api/admin/notes
     * List all notes (admin only).
     */
    public function notes(Request $request): JsonResponse
    {
        $query = Note::query()->with('user:id,name,email');

        if ($request->has('user_id')) {
            $query->where('user_id', $request->user_id);
        }
        if ($request->has('search')) {
            $s = $request->search;
            $query->where('title', 'like', "%{$s}%");
        }

        $notes = $query->orderByDesc('updated_at')
            ->limit((int) $request->get('limit', 200))
            ->get();

        return response()->json(['success' => true, 'data' => $notes]);
    }

    /**
     * GET /api/admin/planners
     * List all planners (admin only).
     */
    public function planners(Request $request): JsonResponse
    {
        $query = Planner::query()->with('user:id,name,email');

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }
        if ($request->has('priority')) {
            $query->byPriority($request->priority);
        }
        if ($request->has('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        $items = $query->orderByDesc('start_date')
            ->orderByDesc('start_time')
            ->limit((int) $request->get('limit', 200))
            ->get();

        return response()->json(['success' => true, 'data' => $items]);
    }
}

