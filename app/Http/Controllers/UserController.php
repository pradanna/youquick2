<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;


class UserController extends Controller
{
    public function index()
    {
        return response()->json(User::all());
    }

    // Create single user
    public function store(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|unique:users,username',
            'name' => 'required',
            'password' => 'required',
            'role' => 'required',
            'permissions' => 'nullable|array'
        ]);

        $validated['email'] = $validated['username'] . '@yousee.id'; // Fake email if needed
        $validated['password'] = Hash::make($validated['password']);

        $user = User::create($validated);

        return response()->json(['success' => true, 'user' => $user]);
    }



    public function destroy($id)
    {
        $user = User::where('username', $id)->orWhere('id', $id)->first();
        if ($user) {
            // Protect Super Admin
            if ($user->role === 'admin' && $user->username === 'admin') {
                return response()->json(['success' => false, 'message' => 'Super Admin tidak bisa dihapus.'], 403);
            }
            $user->delete();
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false, 'message' => 'User not found.'], 404);
    }

    public function sync(Request $request)
    {
        $users = $request->input('users');
        if (!is_array($users)) {
            return response()->json(['success' => false, 'message' => 'Invalid data format.'], 400);
        }

        $syncedCount = 0;
        foreach ($users as $u) {
            // Check if exists
            $existing = User::where('username', $u['username'])->first();
            if (!$existing) {
                User::create([
                    'name' => $u['name'],
                    'username' => $u['username'],
                    'email' => $u['username'] . '@yousee.id',
                    'role' => $u['role'],
                    'password' => Hash::make($u['password']), // Note: LocalStorage has PLAIN TEXT password, so we hash it here
                    'permissions' => $u['access'] ?? []
                ]);
                $syncedCount++;
            } else {
                // Update permissions if existing? Or skip?
                // Let's safe update permissions only if they differ
                $existing->update([
                    'permissions' => $u['access'] ?? [],
                    // 'role' => $u['role'] // Optional
                ]);
            }
        }

        return response()->json(['success' => true, 'synced' => $syncedCount]);
    }
}
