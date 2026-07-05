<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\User; // User Model එක උඩින්ම එකතු කර ඇත

class SettingController extends Controller
{
    /**
     * Settings ප්‍රධාන පිටුව පෙන්වීම
     */
    public function index()
    {
        // 💡 IDE Error එක මඟහැරීමට සහ සෙටින්ග්ස් නිවැරදිව පෙන්වීමට User Model එක හරහාම දත්ත ලබා ගැනීම
        $user = User::find(Auth::id()); 

        // යම් හෙයකින් යූසර් කෙනෙක් ලොග් වී නැත්නම් හෝ දත්ත නැත්නම් current authenticated user ගන්නවා
        if (!$user) {
            $user = Auth::user();
        }

        // View එකට $user variable එක pass කිරීම
        return view('settings', compact('user'));
    }

    /**
     * Profile දත්ත සහ Avatar Update කිරීම
     */
    public function updateProfile(Request $request)
    {
        // 💡 IDE Error එක මඟහැරීමට User Model එක ලෙසම ඩේටා ලබාගන්නවා
        $user = User::find(Auth::id()); 

        if (!$user) {
            return redirect()->back()->with('error', 'User not found.');
        }

        // දත්ත පරික්ෂාව (Validation)
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6|confirmed',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // දත්ත වෙනස් කිරීම
        $user->name = $request->name;
        $user->email = $request->email;

        // මුරපදය (Password) වෙනස් කර ඇත්නම් පමණක් Update කිරීම
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        // Profile Photo එකක් Upload කර ඇත්නම්
        if ($request->hasFile('profile_photo')) {
            // පරණ ෆොටෝ එකක් ඩිරෙක්ටරි එකේ තිබ්බොත් ඒක Delete කිරීම
            if ($user->profile_photo_path) {
                Storage::disk('public')->delete($user->profile_photo_path);
            }
            
            // ಅලුත් ෆೊಟೋ එක storage/profile_photos ෆෝල්ඩර් එකට සේව් කිරීම
            $path = $request->file('profile_photo')->store('profile_photos', 'public');
            $user->profile_photo_path = $path;
        }

        // ඩේටාබේස් එකට සේව් කිරීම
        $user->save();

        return redirect()->back()->with('success', 'Profile updated successfully!');
    }

    /**
     * Toggle Preferences (Theme, Notifications) Update කිරීම
     */
    public function updatePreferences(Request $request)
    {
        // 💡 IDE Error එක මඟහැරීමට User Model එක ලෙස කෙලින්ම ලබාගන්නවා
        $user = User::find(Auth::id()); 

        if ($user) {
            // Automated Mail Alerts Toggle
            if ($request->has('notifications')) {
                // Request එකෙන් එන්නේ Boolean (true/false) එකක් නිසා ඒක 1 හෝ 0 ට හරවනවා
                $user->notifications = $request->notifications ? 1 : 0; 
            }

            // Dark Interface Mode Toggle
            if ($request->has('theme')) {
                $user->theme = $request->theme; 
            }

            $user->save(); // ඩේටාබේස් එකටම සාර්ථකව save වේවි!
        }

        return response()->json(['success' => true, 'message' => 'Preferences updated successfully!']);
    }
}