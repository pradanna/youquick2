<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // 1. Check Role Direct Match (Legacy/Admin)
        if (in_array($user->role, $roles)) {
            return $next($request);
        }

        // 2. Check Permissions (New Staff Logic)
        // Map Middleware Role Strings to Permission IDs
        $roleToPermissionMap = [
            'data_cleaning' => 1,
            'auto_harga' => 2,
            'gen_image' => 3,
        ];

        $userPerms = $user->permissions ?? [];
        if (!is_array($userPerms)) $userPerms = [];

        foreach ($roles as $role) {
            if (isset($roleToPermissionMap[$role])) {
                $requiredId = $roleToPermissionMap[$role];
                if (in_array($requiredId, $userPerms)) {
                    return $next($request);
                }
            }
        }

        // Abort -> Redirect with error
        return redirect()->route('home')->with('error', 'Akses Ditolak: Akun (' . $user->username . ') tidak diizinkan mengakses halaman tersebut.');
    }
}
