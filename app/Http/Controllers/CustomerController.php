<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class CustomerController extends Controller
{
    /**
     * 1. සියලුම Customersලා පෙන්වීම (View List)
     */
    public function index()
    {
        // User table එකෙන් role එක customer වන අයව පමණක් ලබා ගනී
        $customers = User::where('role', 'customer')->get(); 

        // දත්ත ටික Blade View එකට pass කරයි
        return view('customers.index', compact('customers')); 
    }

    /**
     * 2. අලුත් Customer කෙනෙක්ව එකතු කිරීම (Save Data)
     */
    public function store(Request $request)
    {
        // Form Validation එක
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|string|email|max:255|unique:users,email', // users table එකේ email එක unique විය යුතුය
        ], [
            'email.unique' => 'This email is already registered!',
        ]);

        // Users table එකට Customer කෙනෙක් ලෙස දත්ත ඇතුළත් කිරීම
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'role' => 'customer',
            'password' => Hash::make('Password123'), // Default Password එකක්
        ]);

        return redirect()->route('customers.index')->with('success', 'Customer registered successfully!');
    }

    /**
     * 3. Customer කෙනෙක්ව Edit කිරීමට අවශ්‍ය දත්ත සෙවීම
     */
    public function edit($id)
    {
        // ID එකට අදාළව role එක customer වන පරිශීලකයා සොයයි
        $customer = User::where('role', 'customer')->find($id);
        
        if (!$customer) {
            return redirect('/customers')->with('error', 'Customer not found!');
        }

        return view('customers.edit', compact('customer'));
    }

    /**
     * 4. සොයාගත් Customerගේ දත්ත Update කිරීම
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable',
        ]);

        $customer = User::where('role', 'customer')->findOrFail($id);

        $updateData = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        // users table එකේ phone කියලා column එකක් තියෙනවා නම් පමණක් එය එකතු කරයි
        if (Schema::hasColumn('users', 'phone')) {
            $updateData['phone'] = $request->phone;
        }

        $customer->update($updateData);

        return redirect('/customers')->with('success', 'Customer updated successfully!');
    }

    /**
     * 5. Customer කෙනෙක්ව සිස්ටම් එකෙන් ඉවත් කිරීම (Delete)
     */
    public function destroy($id)
    {
        // User table එකෙන් අදාළ customerව සොයා ගනී
        $customer = User::where('role', 'customer')->find($id);

        if ($customer) {
            $customer->delete();
            return redirect()->route('customers.index')->with('success', 'Customer deleted successfully!');
        }

        return redirect()->route('customers.index')->with('error', 'Customer not found!');
    }
  
    /**
     * 6. පාරිභෝගිකයෙකුගේ තනි විස්තර බැලීමට (Optional View)
     */
    public function show($id) 
    {
        $customer = User::where('role', 'customer')->findOrFail($id);
        return view('customers.show', compact('customer'));
    }
}