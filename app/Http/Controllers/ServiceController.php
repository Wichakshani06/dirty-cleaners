<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    // සියලුම services පෙන්වීමට
    public function index()
    {
        $services = Service::paginate(5);
        return view('services.index', compact('services'));
    }

    // අලුත් සේවාවක් එකතු කිරීමේ පෝරමය පෙන්වීමට
    public function create()
    {
        return view('services.create');
    }

    // අලුත් සේවාවක් දත්ත ගබඩාවට සුරැකීමට
public function store(Request $request) 
{
    $request->validate([
        'name' => 'required',
        'category' => 'required', // මෙය අනිවාර්ය කරන්න
        'price' => 'required|numeric',
        'status' => 'required',
    ]);

    \App\Models\Service::create([
        'name' => $request->name,
        'category' => $request->category, // මෙය අනිවාර්යයෙන්ම එක් කරන්න
        'price' => $request->price,
        'status' => $request->status,
    ]);

    return redirect()->route('services.index')->with('success', 'Service added successfully!');
}

    // සේවාවක් edit කිරීමේ පෝරමය පෙන්වීමට
    public function edit(Service $service)
    {
        return view('services.edit', compact('service'));
    }

    // දත්ත ගබඩාවේ සේවාවක් update කිරීමට
    public function update(Request $request, Service $service)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
        ]);

        $service->update($request->all());

        return redirect()->route('services.index')->with('success', 'Service updated successfully!');
    }

    // සේවාවක් මකා දැමීමට
    public function destroy(Service $service)
    {
        $service->delete();

        return redirect()->route('services.index')->with('success', 'Service deleted successfully!');
    }
}