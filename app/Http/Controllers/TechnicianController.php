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

public function destroy($id)
{
    $technician = Technician::findOrFail($id);

    $technician->delete();

    return redirect()
            ->route('technicians.index')
            ->with('success','Technician deleted successfully');
}}