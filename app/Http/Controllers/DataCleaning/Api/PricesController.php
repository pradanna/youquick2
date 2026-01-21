<?php

namespace App\Http\Controllers\DataCleaning\Api;

use App\Http\Controllers\Controller;
use App\Models\DataCleaning\Price;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PricesController extends Controller
{
    public function index()
    {
        try {
            $rows = Price::orderByDesc('created_at')->get();
            return response()->json($rows);
        } catch (\Throwable $e) {
            Log::error('Prices index error: '.$e->getMessage());
            return response()->json([], 200);
        }
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kategori'    => 'required|string|max:255',
            'hargaBrand'  => 'nullable|integer',
            'durasi'      => 'nullable|string|max:255',
            'p'           => 'nullable|string|max:255',
            'l'           => 'nullable|string|max:255',
            'hargaYousee' => 'nullable|integer',
        ]);
        $row = Price::create($data);
        return response()->json($row, 201);
    }

    // Import dari Excel -> FE akan kirim array JSON hasil parsing (tetap tidak ubah kode FE kamu)
    public function bulkImport(Request $request)
    {
        $items = $request->input('items', []); // [{kategori,hargaBrand,durasi,p,l,hargaYousee}, ...]
        if (!is_array($items)) $items = [];
        $ok = 0; $skip = 0;

        foreach ($items as $r) {
            try {
                $payload = [
                    'kategori'    => (string)($r['kategori'] ?? ''),
                    'hargaBrand'  => isset($r['hargaBrand']) ? (int)$r['hargaBrand'] : null,
                    'durasi'      => isset($r['durasi']) ? (string)$r['durasi'] : null,
                    'p'           => isset($r['p']) ? (string)$r['p'] : null,
                    'l'           => isset($r['l']) ? (string)$r['l'] : null,
                    'hargaYousee' => isset($r['hargaYousee']) ? (int)$r['hargaYousee'] : null,
                ];
                if (trim($payload['kategori']) === '') { $skip++; continue; }
                Price::create($payload);
                $ok++;
            } catch (\Throwable $e) {
                Log::warning('Import skip: '.$e->getMessage());
                $skip++;
            }
        }
        return response()->json(['added' => $ok, 'skipped' => $skip]);
    }

    public function update(Request $request, Price $price)
    {
        $data = $request->validate([
            'kategori'    => 'required|string|max:255',
            'hargaBrand'  => 'nullable|integer',
            'durasi'      => 'nullable|string|max:255',
            'p'           => 'nullable|string|max:255',
            'l'           => 'nullable|string|max:255',
            'hargaYousee' => 'nullable|integer',
        ]);
        $price->update($data);
        return response()->json($price);
    }

    public function destroy(Price $price)
    {
        $price->delete();
        return response()->json(['ok' => true]);
    }

    public function destroyAll()
    {
        Price::query()->delete();
        return response()->json(['ok' => true]);
    }
}
