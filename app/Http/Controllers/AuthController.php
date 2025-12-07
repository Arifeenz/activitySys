<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'citizen_id' => ['required'],
            'password' => ['required'],
        ]);

        // Attempt to log in
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            // Redirect based on role? Or just generic dashboard
            // For now, generic dashboard
            return redirect()->intended('dashboard');
        }

        return back()->withErrors([
            'citizen_id' => 'The provided credentials do not match our records.',
        ])->onlyInput('citizen_id');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
