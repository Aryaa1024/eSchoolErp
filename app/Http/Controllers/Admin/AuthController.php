<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard.index');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'       => 'required|email',
            'password'    => 'required',
            'remember_me' => 'nullable|boolean',
        ]);

        $credentials = $request->only('email', 'password');
        $remember    = (bool) $request->input('remember_me', false);

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            $redirectTo = route('dashboard.index');

            if ($request->filled('redirect')) {
                $redirectTo = $request->input('redirect');
            }

            return response()->json([
                'status'       => true,
                'message'      => 'Logged in successfully.',
                'redirect_url' => $redirectTo,
                'data'         => [
                    'user' => Auth::user()
                ],
            ]);
        }

        return response()->json([
            'status'  => false,
            'message' => 'Invalid credentials.',
            'data'    => null,
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
