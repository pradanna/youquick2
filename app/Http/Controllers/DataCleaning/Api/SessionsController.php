<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ExtractSession;
use Illuminate\Http\Request;

class SessionsController extends Controller
{
    public function index()
    {
        $rows = ExtractSession::orderByDesc('created_at')
            ->get(['id','file_name','page_range','stats_rows','stats_duration_ms','created_at']);
        return response()->json($rows);
    }

    public function show($id)
    {
        $row = ExtractSession::findOrFail($id);
        return response()->json($row);
    }

    public function store(Request $request)
    {
        // FE kamu saat ini masih simpan ke IndexedDB; endpoint ini disiapkan jika nanti mau disimpan ke server
        $data = $request->validate([
            'file_name'         => 'nullable|string|max:255',
            'page_range'        => 'nullable|string|max:255',
            'stats_rows'        => 'nullable|integer',
            'stats_duration_ms' => 'nullable|integer',
            'rows_json'         => 'nullable|array',
        ]);
        $data['rows_json'] = $data['rows_json'] ?? [];
        $row = ExtractSession::create($data);
        return response()->json($row, 201);
    }

    public function destroy($id)
    {
        ExtractSession::where('id', $id)->delete();
        return response()->json(['ok' => true]);
    }
}
