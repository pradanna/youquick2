<?php

namespace App\Http\Controllers\DataCleaning;

use App\Http\Controllers\Controller;
use App\Models\DataCleaning\ExtractionSession;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class ExtractionSessionController extends Controller
{
    /**
     * GET /sessions
     * List semua sesi untuk riwayat
     */
    public function index(Request $request)
    {
        $items = ExtractionSession::query()
            ->orderByDesc('created_at')
            ->get();

        // Normalisasi output agar cocok dengan helper front-end
        $data = $items->map(function(ExtractionSession $s){
            return $this->toFrontendPayload($s);
        });

        return response()->json($data);
    }

    /**
     * GET /sessions/{id}
     * Detail satu sesi
     */
    public function show(Request $request, string $id)
    {
        $s = ExtractionSession::findOrFail($id);
        return response()->json($this->toFrontendPayload($s));
    }

    /**
     * GET /share/session/{id}
     * View publik untuk share link (Read Only)
     */
    public function showPublicSession(string $id)
    {
        $s = ExtractionSession::findOrFail($id);
        // Pass payload JSON ke view agar bisa langsung dirender JS
        $payload = $this->toFrontendPayload($s);
        return view('data-cleaning.public-session', ['sessionData' => $payload]);
    }

    /**
     * DELETE /sessions/{id}
     */
    public function destroy(Request $request, string $id)
    {
        $s = ExtractionSession::findOrFail($id);
        $s->delete();
        return response()->json(['ok' => true]);
    }

    /**
     * POST /sessions
     * Simpan sesi baru. Menerima:
     * - id (opsional, tapi front-end kamu mengirim id custom)
     * - file_name, page_range
     * - stats (objek)  / stats_rows, stats_duration_ms (mirror)
     * - rows (array)
     * - layout { leftCount, rightCount } / left_count, right_count
     * - version
     */
    public function store(Request $request)
    {
        // Terima payload "longgar", karena front-end kamu bisa kirim variant key
        $payload = $request->all();

        // Ambil id (boleh null => auto-generate)
        $id = $payload['id'] ?? null;
        if (!$id) {
            // fallback generate id sederhana
            $id = 'sv_' . now()->format('Ymd_His') . '_' . substr(bin2hex(random_bytes(3)), 0, 6);
        }

        // Normalisasi/parse rows & stats (bisa string JSON di beberapa backend)
        $rows  = $this->parseDeepJson(Arr::get($payload, 'rows', Arr::get($payload, 'rows_json', [])), []);
        $stats = $this->parseDeepJson(Arr::get($payload, 'stats', []), []);

        // Turunan mirror untuk kompatibilitas front-end
        $statsRows = (int)($payload['stats_rows']
            ?? Arr::get($stats, 'rows')
            ?? (is_array($rows) ? count($rows) : 0));

        $statsDurMs = (int)($payload['stats_duration_ms']
            ?? Arr::get($stats, 'durationMs', 0));

        // Layout: bisa datang sebagai layout{leftCount,rightCount} atau left_count/right_count
        $lc = (int)($payload['left_count'] ?? Arr::get($payload, 'layout.leftCount', 0));
        $rc = (int)($payload['right_count'] ?? Arr::get($payload, 'layout.rightCount', 0));
        $layout = $this->parseDeepJson(Arr::get($payload, 'layout', [
            'leftCount'  => $lc,
            'rightCount' => $rc,
        ]), [
            'leftCount'  => $lc,
            'rightCount' => $rc,
        ]);

        // Simpan/replace by id (id dari client unik)
        $session = ExtractionSession::updateOrCreate(
            ['id' => $id],
            [
                'file_name'         => $payload['file_name'] ?? $payload['fileName'] ?? 'unknown.pdf',
                'page_range'        => $payload['page_range'] ?? $payload['pageRange'] ?? '-',
                'stats'             => is_array($stats) ? $stats : (object)[],
                'rows'              => is_array($rows) ? $rows  : [],
                'stats_rows'        => max(0, $statsRows),
                'stats_duration_ms' => max(0, $statsDurMs),
                'left_count'        => max(0, min(2, $lc)),
                'right_count'       => max(0, min(3, $rc)),
                'layout'            => [
                    'leftCount'  => max(0, min(2, (int)Arr::get($layout, 'leftCount', 0))),
                    'rightCount' => max(0, min(3, (int)Arr::get($layout, 'rightCount', 0))),
                ],
                'version'           => (int)($payload['version'] ?? 1),
            ]
        );

        // Jika client ikut mengirim created_at, hargai nilainya
        if (!empty($payload['created_at'])) {
            $session->created_at = $payload['created_at'];
            $session->save();
        }

        // Kembalikan payload yang ramah front-end (termasuk mirror fields)
        return response()->json($this->toFrontendPayload($session));
    }

    // -----------------------
    // Helpers
    // -----------------------

    private function parseDeepJson($val, $fallback)
    {
        $v = $val;
        for ($i = 0; $i < 3; $i++) {
            if ($v === null) return $fallback;
            if (is_string($v)) {
                $s = trim($v);
                if (($s !== '') && (($s[0] === '{' && str_ends_with($s, '}')) || ($s[0] === '[' && str_ends_with($s, ']')))) {
                    try {
                        $v = json_decode($s, true, 512, JSON_THROW_ON_ERROR);
                        continue;
                    } catch (\Throwable $e) {
                        return $fallback ?? $val;
                    }
                }
                return $fallback ?? $val;
            }
            return $v;
        }
        return $v ?? $fallback;
    }

    private function toFrontendPayload(ExtractionSession $s): array
    {
        // Keluarkan dalam bentuk yang dimengerti front-end-mu
        $rows  = $s->rows ?? [];
        $stats = $s->stats ?? [];

        // Pastikan mirror fields tersedia
        $statsRows  = $s->stats_rows ?? (is_array($rows) ? count($rows) : 0);
        $statsDurMs = $s->stats_duration_ms ?? 0;

        return [
            'id'          => $s->id,
            'created_at'  => $s->created_at?->toISOString(),
            'file_name'   => $s->file_name,
            'page_range'  => $s->page_range,
            'version'     => $s->version,

            // objek/array asli
            'rows'        => $rows,
            'stats'       => $stats,

            // mirror utk helper front-end (pickSessionRows/pickSessionStats)
            'rows_json'         => $rows,
            'stats_rows'        => $statsRows,
            'stats_duration_ms' => $statsDurMs,

            // layout persisten
            'left_count'  => (int)$s->left_count,
            'right_count' => (int)$s->right_count,
            'layout'      => [
                'leftCount'  => (int)Arr::get($s->layout, 'leftCount', $s->left_count),
                'rightCount' => (int)Arr::get($s->layout, 'rightCount', $s->right_count),
            ],
        ];
    }
}
