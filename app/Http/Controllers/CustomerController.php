<?php
namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
public function index()
{
    // 🚨 මොනවා වුනත් ඔයා Manager නිසා අපි කෙලින්ම පේජ් එක ලෝඩ් කරමු!
    $customers = \App\Models\Customer::all(); 
    return view('customers.index', compact('customers'));
}
public function create()
{
    return view('customers.create'); // ඔබේ blade file එකේ නම (customers/create.blade.php නම්)
}
// 1. Customer කෙනෙක්ව Add කරද්දී
public function store(Request $request)
{
    // 1. Validation එක (Email එක දැනටමත් තියෙනවද කියලා check කරනවා)
    $request->validate([
        'name' => 'required|string|max:255',
        'phone' => 'required|string|max:20',
        'email' => 'required|string|email|max:255|unique:users,email', // users table එකේ unique වෙන්න ඕනේ
    ], [
        'email.unique' => 'This email is already registered!',
    ]);

    // 2. 💥 වැදගත්ම හරිය: Customer table එක වෙනුවට කෙලින්ම Users table එකට Customer කෙනෙක් විදිහට සේව් කරනවා
    \App\Models\User::create([
        'name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
        'role' => 'customer', // එතකොට මේ Table එකට ලස්සනට වැටෙනවා
        'password' => \Illuminate\Support\Facades\Hash::make('Password123'), // Default password එකක් (ඕන නම් පස්සේ මාරු කරන්න පුළුවන්)
    ]);

    return redirect()->route('customers.index')->with('success', 'Customer registered successfully!');
}

public function destroy($id)
{
    // 1. අදාළ Customer ව ID එකෙන් හොයාගන්නවා
    $customer = \App\Models\Customer::find($id);

    // 2. එහෙම කෙනෙක් ඉන්නවා නම් විතරක් ඩේටාබේස් එකෙන් සදහටම මකනවා
    if ($customer) {
        $customer->delete();
        return redirect()->route('customers.index')->with('success', 'Customer deleted successfully!');
    }

    // 3. කෙනෙක් හොයාගන්න බැරි වුනොත් Error එකක් දෙනවා
    return redirect()->route('customers.index')->with('error', 'Customer not found!');
}

// 2. Customer කෙනෙක්ව Edit (Update) කරද්දී
public function update(\Illuminate\Http\Request $request, $id)
{
    // 1. Form එකෙන් එන දත්ත Validate කිරීම
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email',
        'phone' => 'nullable',
    ]);

    // 2. Customer ව සොයා ගැනීම
    $customer = \App\Models\User::where('role', 'customer')->findOrFail($id);

    // 3. Database එකේ සේව් කරන්න යන දත්ත ටික ලැයිස්තුගත කිරීම
    $updateData = [
        'name' => $request->name,
        'email' => $request->email,
    ];

    // 💡 සුපිරිම Trick එක: ඔබේ users table එකේ 'phone' කියලා column එකක් තියෙනවා නම් විතරක් එය එකතු කරයි
    $hasPhoneColumn = \Illuminate\Support\Facades\Schema::hasColumn('users', 'phone');
    
    if ($hasPhoneColumn) {
        $updateData['phone'] = $request->phone;
    }

    // 4. දත්ත පමණක් Update කිරීම (දැන් කිසිසේත්ම crash වෙන්නේ නැත)
    $customer->update($updateData);

    // 5. නැවත ලැයිස්තුවට යැවීම
    return redirect('/customers')->with('success', 'Customer updated successfully!');
}
  
    // පාරිභෝගික විස්තර බැලීමට (View)
public function show($id) {
    $customer = Customer::findOrFail($id);
    return view('customers.show', compact('customer'));
}


public function edit($id)
{
    // 💡 ID එකට අදාළ Customer ව සොයනවා, නැත්නම් Fail නොවී පේජ් එකට යනවා
    $customer = \App\Models\User::where('role', 'customer')->find($id);
    
    if (!$customer) {
        return redirect('/customers')->with('error', 'Customer not found!');
    }

    return view('customers.edit', compact('customer'));
}
}
