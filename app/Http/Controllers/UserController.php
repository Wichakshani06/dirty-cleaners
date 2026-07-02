<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::latest()->get(); // සියලුම යූසර්ස්ලා ලබා ගැනීම
        return view('users.index', compact('users'));
    }

  public function store(Request $request) 
{
    // 🛠️ 1. Email එක දැනටමත් තියෙනවද කියලා Check කරලා මැසේජ් එක හදන තැන
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users,email', // users table එකේ email එක unique වෙන්න ඕනේ
        'password' => 'required|string|min:6',
    ], [
        // 💥 දැනටමත් email එක තිබ්බොත් වැටෙන්න ඕන ලස්සන මැසේජ් එක
        'email.unique' => 'This email is already registered. Please use another email or name!',
    ]);

    // 2. Validation එක Pass වුණොත් විතරක් මෙතනට ඇවිත් Save වෙනවා
    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => bcrypt($request->password),
        'role' => $request->role ?? 'customer',
    ]);

    return redirect()->route('customers.index')->with('success', 'Customer registered successfully!');
}

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,'.$id,
            'role' => 'required|string',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();
        return redirect()->back()->with('success', 'User successfully updated!');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->back()->with('success', 'User successfully deleted!');
    }
}