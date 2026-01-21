<?php

namespace App\Http\Controllers\DataCleaning\Api;

use App\Http\Controllers\Controller;
use App\Models\DataCleaning\Type;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TypesController extends Controller
{
    public function index()
    {
        try {
            $types = Type::orderBy('name')->get(['id', 'name', 'created_at']);
            return response()->json($types);
        } catch (\Throwable $e) {
            Log::error('Types index error: '.$e->getMessage());
            // minimal tetap balikin array supaya frontend tidak crash
            return response()->json([], 200);
        }
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255|unique:types,name']);
        $t = Type::create(['name' => trim($request->name)]);
        return response()->json($t, 201);
    }

    public function update(Request $request, Type $type)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:types,name,'.$type->id,
        ]);
        $type->name = trim($request->name);
        $type->save();
        return response()->json($type);
    }

    public function destroy(Type $type)
    {
        $type->delete();
        return response()->json(['ok' => true]);
    }
}
