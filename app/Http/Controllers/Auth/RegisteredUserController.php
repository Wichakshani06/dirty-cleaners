<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request; // 👈 මේ ලයින් එක අනිවාර්යයෙන්ම තියෙන්න ඕනේ
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        // 💥 1. Email එක දැනටමත් තියෙනවද කියලා check කරලා, ලස්සන මැසේජ් එකක් හදන්නේ
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed'],
        ], [
            'email.unique' => 'This email is already registered. Please save another name or email!',
        ]);

        // Staff Secret Key එක Check කරන කෑල්ල
        $staffSecretKey = 'DIRTY123'; // ඔයාගේ පරණ කෝඩ් එකේ තිබුණ Secret Key එක මෙතනට දාන්න
        $role = $request->role;
        
        if ($request->secret_key == $staffSecretKey){
            $role = 'staff';
        }

        // 2. ඩේටාබේස් එකට save කරන කොටස
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $role,
            'position' => $request->role === 'staff' ? $request->role_type : null,
        ]);
        // RegisteredUserController.php එකේ User::create එකට යටින් මේක දාන්න
if ($role === 'customer') {
    \App\Models\Customer::create([
        'name' => $user->name,
        'email' => $user->email,
        'phone' => $request->phone, // Register form එකේ phone එක
    ]);
}

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}