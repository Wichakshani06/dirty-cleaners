<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    // ලැයිස්තුව පෙන්වීමට
    public function index()
    {
        $vehicles = Vehicle::all();
        return view('vehicles.index', compact('vehicles'));
    }

    // අලුතින් එකතු කරන පිටුව පෙන්වීමට
    public function create()
    {
        return view('vehicles.create');
    }

    // දත්ත ගබඩා කිරීමට
public function store(Request $request)
{
    // 1. Form එකේ තියෙන නම් ටික (Input Name) එලෙසම Validate කිරීම
    $request->validate([
        'vehicle_number' => 'required|unique:vehicles,reg_no', // Form එකේ vehicle_number -> DB එකේ reg_no වල unique ද බලයි
        'make' => 'required',
        'model' => 'required',
        'year' => 'required|numeric',
        'color' => 'nullable',
        'owner_name' => 'required', 
        'owner_phone' => 'required',
    ]);

    // 2. Form එකෙන් එන දත්ත ටික Database එකේ ඇත්තම Column වලට Map කරලා Save කිරීම
    \App\Models\Vehicle::create([
        'reg_no' => $request->vehicle_number,     // Form එකේ නම -> DB column නම (reg_no)
        'make' => $request->make,
        'model' => $request->model,
        'year' => $request->year,
        'color' => $request->color,
        'owner_name' => $request->owner_name,     // Form එකේ නම -> DB column නම (owner_name)
        'owner_phone' => $request->owner_phone, // Form එකේ නම -> DB column නම (customer_phone)
    ]);

    // 3. සාර්ථකව Save වූ පසු නැවත වාහන ලැයිස්තුවට යැවීම
    return redirect('/vehicles')->with('success', 'Vehicle added successfully!');
}

    // වාහනයක් වෙනස් කිරීමේ පිටුවට
    public function edit(Vehicle $vehicle)
    {
        return view('vehicles.edit', compact('vehicle'));
    }

    public function show(Vehicle $vehicle)
    {
        return view('vehicles.show', compact('vehicle'));
    }

    // වෙනස්කම් සුරැකීමට
    public function update(Request $request, Vehicle $vehicle)
    {
        $vehicle->update($request->all());
        return redirect()->route('vehicles.index')->with('success', 'Vehicle updated!');
    }

    // වාහනයක් ඉවත් කිරීමට
    public function destroy(Vehicle $vehicle)
    {
        $vehicle->delete();
        return redirect()->route('vehicles.index')->with('success', 'Vehicle deleted!');
    }
}