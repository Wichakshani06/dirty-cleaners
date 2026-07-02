<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // Login පෝරමය පෙන්වීම සඳහා
    public function showLoginForm()
    {
        return view('login');
    }

    // Login ක්‍රියාවලිය සඳහා
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // පරිශීලකයාගේ role එක අනුව යොමු කිරීම
            if (Auth::user()->role === 'staff') {
                return redirect()->intended('/dashboard');
            }

            return redirect()->intended('/home');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }
}