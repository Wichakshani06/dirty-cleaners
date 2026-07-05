<?php

namespace App\Http\Controllers;

use App\Models\Technician;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TechnicianController extends Controller
{
   public function index()
{
    $technicians = Technician::orderBy('technician_id', 'desc')->get();

    return view('technicians.index', compact('technicians'));
}
// 👇 මේ කෑල්ල ඔයාගේ TechnicianController.php එක ඇතුළටම එකතු කරන්න
public function create()
{
    return view('technicians.create');
}

public function show($id)
{
    $technician = Technician::findOrFail($id);

    return view('technicians.show', compact('technician'));
}

public function edit($id)
{
    $technician = Technician::findOrFail($id);

    return view('technicians.edit', compact('technician'));
}

public function update(Request $request, $id)
{
    $technician = Technician::findOrFail($id);

    $data = $request->validate([
        'name' => 'required',
        'email' => 'required|email',
        'contact' => 'required',
        'specialization' => 'required',
        'profile_photo' => 'nullable|image'
    ]);

    if ($request->hasFile('profile_photo')) {
        $data['profile_photo'] =
            $request->file('profile_photo')
                    ->store('technicians', 'public');
    }

    $technician->update($data);

    return redirect()
            ->route('technicians.index')
            ->with('success','Technician updated successfully');
}
public function store(Request $request)
{
    // 1. Form එකෙන් එන Data ටික Validate කිරීම
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:technicians,email',
        'contact' => 'required|string',
        'specialization' => 'required|string',
        'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    // 2. අලුත් Technician කෙනෙක්ව Database එකට එකතු කිරීම
    $technician = new Technician();
    $technician->name = $request->name;
    $technician->email = $request->email;
    $technician->contact = $request->contact;
    $technician->specialization = $request->specialization;

    // 3. පින්තූරයක් Upload කරලා තියෙනවා නම් ඒක සේව් කිරීම
    if ($request->hasFile('profile_photo')) {
        $path = $request->file('profile_photo')->store('technicians', 'public');
        $technician->profile_photo = $path;
    }

    $technician->save();

    // 4. සාර්ථකව සේව් වූ පසු නැවත Technician ලැයිස්තුවට රීඩිරෙක්ට් කිරීම
    return redirect()->route('technicians.index')->with('success', 'Technician added successfully!');
}

public function destroy($id)
{
    $technician = Technician::findOrFail($id);

    $technician->delete();

    return redirect()
            ->route('technicians.index')
            ->with('success','Technician deleted successfully');
}}