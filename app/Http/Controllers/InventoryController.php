<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    // 1. භාණ්ඩ ලැයිස්තුව පෙන්වීම
    public function index()
    {
        $products = Product::latest()->get();
        return view('inventory.index', compact('products'));
    }

    // 2. අලුත් භාණ්ඩයක් දාන Form එක පෙන්වීම
    public function create()
    {
        return view('inventory.create');
    }

    // 3. අලුත් භාණ්ඩය Database එකට Save කිරීම
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string',
            'price' => 'required|numeric',
            'quantity' => 'required|integer',
        ]);

        Product::create($request->all());

        return redirect()->route('inventory.index')->with('success', 'Product added to inventory successfully!');
    }

    // 4. Edit Form එක පෙන්වීම
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('inventory.edit', compact('product'));
    }

    // 5. වෙනස් කරපු දත්ත Database එකේ Update කිරීම
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string',
            'price' => 'required|numeric',
            'quantity' => 'required|integer',
        ]);

        $product = Product::findOrFail($id);
        $product->update($request->all());

        return redirect()->route('inventory.index')->with('success', 'Product updated successfully!');
    }

    // 6. භාණ්ඩයක් අයින් කර දැමීම
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('inventory.index')->with('success', 'Product deleted from inventory!');
    }
}