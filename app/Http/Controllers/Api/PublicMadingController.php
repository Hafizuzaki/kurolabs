<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MadingItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class PublicMadingController extends Controller
{
    private const string PRESENCE_CACHE_KEY = 'mading_board_presence_v1';

    private const int PRESENCE_ACTIVE_SECONDS = 75;

    private const string PRESENCE_LOCK_KEY = 'mading_presence_lock';
    /**
     * GET /api/public/mading
     * List all published mading items (public, read-only).
     */
    public function index(Request $request): JsonResponse
    {
        $query = MadingItem::published()
            ->with('user:id,name,avatar');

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
     * GET /api/public/mading/{id}
     */
    public function show(int $id): JsonResponse
    {
        $item = MadingItem::published()
            ->with('user:id,name,avatar')
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $item,
        ]);
    }

    /**
     * POST /api/public/mading/presence
     * Heartbeat: tab yang sedang membuka mading viewer (disimpan di cache, expires otomatis).
     */
    public function presencePing(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'visitor_id' => 'required|string|max:80',
            'display_name' => 'nullable|string|max:48',
        ]);

        $now = time();
        $name = trim((string) ($validated['display_name'] ?? ''));
        if ($name === '') {
            $name = $this->guestPresenceName($validated['visitor_id']);
        }

        Cache::lock(self::PRESENCE_LOCK_KEY, 5)->block(5, function () use ($validated, $now, $name): void {
            /** @var array<string, array{name: string, seen_at: int}> $data */
            $data = Cache::get(self::PRESENCE_CACHE_KEY, []);
            $data[$validated['visitor_id']] = ['name' => $name, 'seen_at' => $now];

            foreach ($data as $vid => $row) {
                if ($now - (int) $row['seen_at'] > self::PRESENCE_ACTIVE_SECONDS) {
                    unset($data[$vid]);
                }
            }

            Cache::put(self::PRESENCE_CACHE_KEY, $data, now()->addHours(2));
        });

        return response()->json(['success' => true]);
    }

    /**
     * GET /api/public/mading/presence
     * Daftar pengunjung yang heartbeat masih segar (≈ sedang membuka halaman).
     */
    public function presenceList(): JsonResponse
    {
        $now = time();
        /** @var array<string, array{name: string, seen_at: int}> $data */
        $data = Cache::get(self::PRESENCE_CACHE_KEY, []);

        $out = [];
        foreach ($data as $visitorId => $row) {
            if ($now - (int) $row['seen_at'] > self::PRESENCE_ACTIVE_SECONDS) {
                continue;
            }
            $name = (string) ($row['name'] ?? '');
            if ($name === '') {
                $name = $this->guestPresenceName($visitorId);
            }
            $out[] = [
                'visitor_id' => $visitorId,
                'name' => $name,
                'initial' => $this->presenceInitial($name),
                'hue' => $this->presenceHue($visitorId),
            ];
        }

        usort($out, fn (array $a, array $b): int => strcmp($a['name'], $b['name']));

        return response()->json([
            'success' => true,
            'data' => array_values($out),
        ]);
    }

    private function guestPresenceName(string $visitorId): string
    {
        $suffix = strtoupper(substr(str_replace('-', '', $visitorId), -4));
        if (strlen($suffix) < 2) {
            $suffix = strtoupper(substr(md5($visitorId), 0, 4));
        }

        return 'Pengunjung '.$suffix;
    }

    private function presenceInitial(string $name): string
    {
        $t = trim($name);
        if ($t === '') {
            return '?';
        }

        return mb_strtoupper(mb_substr($t, 0, 1));
    }

    private function presenceHue(string $visitorId): int
    {
        return abs(crc32($visitorId)) % 360;
    }
}

