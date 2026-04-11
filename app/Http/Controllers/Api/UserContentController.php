<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Galeri;
use App\Models\MadingItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserContentController extends Controller
{
    /**
     * GET /api/user/mading
     * List mading items owned by current user (all statuses).
     */
    public function mading(Request $request): JsonResponse
    {
        $query = MadingItem::query()
            ->where('user_id', auth('api')->id())
            ->with('user:id,name,avatar');

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('type')) {
            $query->byType($request->type);
        }

        $items = $query->orderByDesc('z_index')
            ->orderByDesc('updated_at')
            ->limit((int) $request->get('limit', 200))
            ->get();

        return response()->json([
            'success' => true,
            'data' => $items,
        ]);
    }

    /**
     * GET /api/user/galeri
     * List gallery items owned by current user (all statuses).
     */
    public function galeri(Request $request): JsonResponse
    {
        $query = Galeri::query()
            ->where('user_id', auth('api')->id())
            ->with('user:id,name,avatar');

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('file_type')) {
            $query->where('file_type', 'like', $request->file_type . '%');
        }

        $items = $query->orderByDesc('created_at')
            ->limit((int) $request->get('limit', 200))
            ->get();

        return response()->json([
            'success' => true,
            'data' => $items,
        ]);
    }
}

