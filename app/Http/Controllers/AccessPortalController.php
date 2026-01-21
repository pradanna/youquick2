<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Exception;

class AccessPortalController extends Controller
{
    public function showLogin()
    {
        if (Auth::check() && !session('error')) {
            return redirect($this->getRedirectPath(Auth::user()));
        }
        return view('index'); // Reuse index as login page, will show error if present
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $user = Auth::user();

            // Return success with user data for client-side redirect logic
            return response()->json([
                'status' => 'success',
                'user' => $user,
                'redirect' => $this->getRedirectPath($user)
            ]);
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Username atau password salah.'
        ], 401);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    private function getRedirectPath($user)
    {
        // Define default redirects based on role
        if ($user->role === 'admin') return route('admin');

        // Check Permissions for Staff (Priority Order)
        $perms = $user->permissions ?? [];
        // Ensure perms is array (it should be casted by model, but safety check)
        if (!is_array($perms)) $perms = [];

        if (in_array(1, $perms)) return route('data-cleaning.index'); // Data Cleaning
        if (in_array(2, $perms)) return url('/auto-harga'); // Auto Harga
        if (in_array(3, $perms)) return route('generate-image.admin.dashboard'); // Gen Image

        // Fallback for old roles logic
        if ($user->role === 'data_cleaning' || $user->role === 'telemarketing') return route('data-cleaning.index');
        if ($user->role === 'auto_harga') return url('/auto-harga');
        if ($user->role === 'gen_image') return route('generate-image.admin.dashboard'); 

        return route('home');
    }
}
