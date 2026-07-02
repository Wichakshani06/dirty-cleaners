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
        return view('settings.index', ['user' => Auth::user()]);
    }

    /**
     * පරිශීලකයාගේ Profile දත්ත Update කිරීම
     */
    public function updateProfile(Request $request)
    {
        /** @var User $user */
        // IDE එකට User Object එක නිවැරදිව හඳුන්වා දීමට ඉහත Comment එක සහ පහත ක්‍රමය භාවිතා කර ඇත
        $user = Auth::user(); 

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
            
            // අලුත් ෆොටෝ එක storage/profile_photos ෆෝල්ඩර් එකට සේව් කිරීම
            $path = $request->file('profile_photo')->store('profile_photos', 'public');
            $user->profile_photo_path = $path;
        }

        // ඩේටාබේස් එකට සේව් කිරීම (දැන් මෙතන Error පෙන්වන්නේ නැත)
        $user->save();

        return redirect()->route('settings.index')->with('success', 'Profile updated successfully!');
    }

    
public function updatePreferences(Request $request)
    {
        // 💡 IDE Error එක මඟහැරීමට User Model එක ලෙස කෙලින්ම ලබාගන්නවා
        $user = User::find(Auth::id()); 

        if ($user) {
            // Automated Mail Alerts Toggle
            if ($request->has('notifications')) {
                $user->notifications = $request->notifications ? 1 : 0; 
            }

            // Dark Interface Mode Toggle
            if ($request->has('theme')) {
                $user->theme = $request->theme; 
            }

            $user->save(); // දැන් database එකටම සාර්ථකව save වේවි!
        }

        return response()->json(['success' => true, 'message' => 'Preferences updated successfully!']);
    }
}