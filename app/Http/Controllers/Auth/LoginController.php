<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // Login page eka pennana method eka
    public function showLoginForm()
    {
        return view('login');
    }

    // Login process eka handle karana method eka
    public function login(Request $request)
    {
        // Validation (Email, Password check karanna)
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Attempt login
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $user = Auth::user();

            // Role eka staff nam staff dashboard ekata yawanna
            if ($user->role === 'staff') {
                return redirect()->intended('/dashboard'); 
            }

            // Customer nam normal dashboard ekata
            return redirect()->intended('/dashboard');
        }

        // Login wuna bari unoth error message ekak
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }
}