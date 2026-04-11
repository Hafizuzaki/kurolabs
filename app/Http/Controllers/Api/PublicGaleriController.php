<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Galeri;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PublicGaleriController extends Controller
{
    /**
     * GET /api/public/galeri
     * List published gallery items (public, read-only).
     */
    public function index(Request $request): JsonResponse
    {
        $query = Galeri::published()->with('user:id,name,avatar');

        if ($request->has('file_type')) {
            $query->where('file_type', 'like', $request->file_type . '%');
        }

        $items = $query->orderByDesc('created_at')->get();

        return response()->json([
            'success' => true,
            'data' => $items,
        ]);
    }

    /**
     * GET /api/public/galeri/{id}
     */
    public function show(int $id): JsonResponse
    {
        $item = Galeri::published()
            ->with('user:id,name,avatar')
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $item,
        ]);
    }
}

