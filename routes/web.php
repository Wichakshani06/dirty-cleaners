<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\TechnicianController;
use App\Http\Controllers\InventoryController;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\PaymentController;

Route::get('/', function () {
    return view('welcome');
});

//ligin
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

//register
Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
Route::post('/register', [RegisteredUserController::class, 'store']);

//dashboard
Route::get('/dashboard',[DashboardController::class, 'index'])
->middleware(['auth'])
->name('dashboard');


//profile
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
// 🔒 සාමාන්‍යයෙන් ලොග් වුන අයට විතරක් ඇතුල් වෙන්න දෙන සාමාන්‍ය ගෲප් එක
Route::middleware(['auth'])->group(function () {

    // 🟢 Customers Routes ටික මෙහෙම නිකන්ම තියන්න (මොකද අපි ආරක්ෂාව Controller එකට දැම්මා)
    Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
    Route::get('/customers/create', [CustomerController::class, 'create'])->name('customers.create');
    Route::post('/customers', [CustomerController::class, 'store'])->name('customers.store');
    Route::get('/customers/{id}/edit', [CustomerController::class, 'edit'])->name('customers.edit');
    Route::put('/customers/{id}', [CustomerController::class, 'update'])->name('customers.update');
    Route::delete('/customers/{id}', [CustomerController::class, 'destroy'])->name('customers.destroy');

});
    // Vehicles පේජ් එකත් Manager/Assistant ට විතරක් නම් ඒකත් මෙතනම තියන්න:
    Route::get('/vehicles', [VehicleController::class, 'index'])->name('vehicles.index');

// Vehicle Routes
Route::resource('vehicles', VehicleController::class);

Route::get('/bookings/success', [BookingController::class, 'success'])->name('bookings.success');
Route::get('/bookings/checkout', [BookingController::class, 'checkout'])->name('bookings.checkout');

// ප්‍රධාන Resource Route එක (මැද තිබුණු පරණ double resource routes සහ index/create routes අයින් කර ඇත)
Route::resource('bookings', BookingController::class);

Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::resource('services', ServiceController::class)->except(['index']);

// 1. ප්‍රධාන ලැයිස්තුව (Index)
Route::get('/technicians', [TechnicianController::class, 'index'])->name('technicians.index');

// 2. අලුත් කෙනෙක් ඇතුළත් කරන පිටුව (Create)
Route::get('/technicians/create', [TechnicianController::class, 'create'])->name('technicians.create');

// 3. දත්ත Save කරන එක (Store)
Route::post('/technicians', [TechnicianController::class, 'store'])->name('technicians.store');

// 4. (⚠️ මේවා නැති නිසයි Error එක ආවේ) Edit සහ Show Routes
Route::get('/technicians/{id}', [TechnicianController::class, 'show'])->name('technicians.show');
Route::get('/technicians/{id}/edit', [TechnicianController::class, 'edit'])->name('technicians.edit');
Route::put('/technicians/{id}', [TechnicianController::class, 'update'])->name('technicians.update');

// 5. අයින් කිරීම (Delete)
Route::delete('/technicians/{id}', [TechnicianController::class, 'destroy'])->name('technicians.destroy');


// 5. Inventory Routes
Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
Route::get('/inventory/create', [InventoryController::class, 'create'])->name('inventory.create');
Route::post('/inventory', [InventoryController::class, 'store'])->name('inventory.store');
Route::get('/inventory/{id}/edit', [InventoryController::class, 'edit'])->name('inventory.edit');
Route::put('/inventory/{id}', [InventoryController::class, 'update'])->name('inventory.update');
Route::delete('/inventory/{id}', [InventoryController::class, 'destroy'])->name('inventory.destroy');


// 💡 සටහන: ඔයාගේ Booking හෝ Job card Models තියෙනවා නම් ඒවා උඩින් import කරගන්න (उदा: use App\Models\Booking;)
Route::get('/reports', function () {
    // 1. Inventory / Stock Calculations (Auto-Update)
    $totalStockValue = Product::sum(DB::raw('price * quantity'));
    $totalProductTypes = Product::count();
    $criticalAlertsCount = Product::where('quantity', '<=', 5)->count();
    $fastMovingProducts = Product::orderBy('quantity', 'desc')->take(5)->get();
    $lowStockProducts = Product::where('quantity', '<=', 5)->get();

    // 2. Real-time Service Status (ඔයාගේ Bookings/Jobs Table එකෙන් Auto-Update වෙන්න)
    // ⚠️ 'status' සහ 'pending', 'ongoing', 'completed' කියන වචන ඔයා DB එකේ දාපු ඒවාට අනුව වෙනස් කරගන්න.
    $pendingServices   = DB::table('bookings')->where('status', 'pending')->count();
    $ongoingServices   = DB::table('bookings')->where('status', 'ongoing')->count();
    $completedServices = DB::table('bookings')->where('status', 'completed')->count();

    // 3. Real-time Payment & Revenue Reports (ඔයාගේ Payments Table එකෙන් Auto-Update වෙන්න)
    // ⚠️ 'payments' table එකේ මුළු එකතුව සහ ලැබෙන්න තියෙන දේවල් මෙතනින් හැදේ.
    $totalEarnings   = DB::table('payments')->where('status', 'paid')->sum('amount'); 
    $pendingPayments = DB::table('payments')->where('status', 'pending')->sum('amount');

    // 4. Recent Service Reports Table එකට දත්ත ලබාගැනීම
    $recentServices = DB::table('bookings')
                        ->orderBy('created_at', 'desc')
                        ->take(5)
                        ->get();

    return view('reports.index', compact(
        'totalStockValue', 'totalProductTypes', 'criticalAlertsCount', 
        'fastMovingProducts', 'lowStockProducts',
        'pendingServices', 'ongoingServices', 'completedServices',
        'totalEarnings', 'pendingPayments', 'recentServices'
    ));
})->name('reports.index');
// 1. කලින්ම specific route එක දාන්න
Route::get('/bookings/checkout', [BookingController::class, 'checkout'])->name('bookings.checkout');

// 2. ඉන්පසුව wildcard හෝ resource route එක දාන්න
Route::resource('bookings', BookingController::class); 

// Staff Users Management Routes
Route::get('/users', [UserController::class, 'index'])->name('users.index');
Route::post('/users', [UserController::class, 'store'])->name('users.store');
Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');



Route::middleware(['auth'])->group(function () {
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('/settings/preferences', [SettingController::class, 'updatePreferences'])->name('settings.preferences.update');
    Route::put('/settings/profile', [SettingController::class, 'updateProfile'])->name('settings.profile.update');
});


// Payment පිටුව බැලීමට (Cashier & Customer දෙන්නටම)
Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');

// Online Payment එකක් කරන්න
Route::post('/payments/online/{booking}', [PaymentController::class, 'processOnlinePayment'])->name('payments.online');
Route::get('/api/payments-data', function() {
    return response()->json([
        'totalEarnings' => \App\Models\Payment::where('status', 'completed')->sum('amount'),
        'payments' => \App\Models\Payment::with('booking.user')->latest()->get()
    ]);
});

    require __DIR__ . '/auth.php';