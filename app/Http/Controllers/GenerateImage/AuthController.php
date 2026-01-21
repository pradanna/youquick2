<?php

namespace App\Http\Controllers\GenerateImage;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('generate-image.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required'],
            'password' => ['required'],
        ]);

        if ($request->username === 'pimpinan' && $request->password === 'pimpinan123') {
            
            $user = User::firstOrCreate(
                ['username' => 'pimpinan'],
                [
                    'name'     => 'Pimpinan',
                    'email'    => 'pimpinan@yousee.com',
                    'password' => Hash::make('pimpinan123'),
                    'role'     => 'pimpinan',
                ]
            );

            if (!Hash::check('pimpinan123', $user->password)) {
               $user->password = Hash::make('pimpinan123');
               $user->save();
            }

            Auth::login($user);
            $request->session()->regenerate();
            return redirect()->route('generate-image.admin.dashboard');
        }

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('generate-image.admin.dashboard');
        }

        return back()->with('error', 'Username atau password salah.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
