<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TechnicianController;
use App\Http\Controllers\InventoryController;
use App\Models\Booking;
use App\Models\Vehicle;
use App\Models\Customer;
use App\Models\Service;
use App\Models\User;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

// Auth වූ පරිශීලකයින් සඳහා පමණි (Logged In Users Only)
Route::middleware(['auth', 'verified'])->group(function () {
    
    // 1. Common Dashboard (සියලුම කාර්ය මණ්ඩලයට සහ කළමනාකරුට)
    Route::get('/dashboard', function () {
        // 💡 Database එකෙන් Counts ටික අරන් $data එකට දානවා
        $data = [
            'booking' => Booking::count(),
            'vehicle' => Vehicle::count(),
            'customer' => Customer::count(),
            'services' => Service::count(),
            'revenue'  => 0,
        ];
        return view('dashboard', compact('data'));
    })->name('dashboard');

    // 2. Profile Management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // =======================================================================
    // ROLE-BASED ACCESS CONTROL (RBAC) - PERMISSION SECURED ROUTES
    // =======================================================================

    // 🔒 1. Assistant Permissions (Customers, Vehicles, Bookings, Services)
    Route::middleware(['can:access-assistant-pages'])->group(function () {
        Route::resource('customers', CustomerController::class);
        Route::resource('vehicles', VehicleController::class);
        Route::resource('bookings', BookingController::class);
        Route::resource('services', ServiceController::class);
    });

    // 🔒 2. Cashier Permissions (Payments, Reports)
    Route::middleware(['can:access-cashier-pages'])->group(function () {
        Route::resource('payments', PaymentController::class);
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    });

    // 🔒 3. Technician Permissions (View Bookings, Update Service Status)
    Route::middleware(['can:access-technician-pages'])->group(function () {
        Route::get('/technician/bookings', [TechnicianController::class, 'viewBookings'])->name('technician.bookings');
        Route::post('/technician/bookings/{id}/status', [TechnicianController::class, 'updateStatus'])->name('technician.updateStatus');
        Route::resource('technicians', TechnicianController::class)->except(['index', 'show']);
    });

    // 🔒 4. Customer Permissions (Book Service, View Status, Payment History)
    Route::middleware(['can:access-customer-pages'])->group(function () {
        Route::get('/customer/book', [BookingController::class, 'customerCreateBooking'])->name('customer.book.create');
        Route::post('/customer/book', [BookingController::class, 'customerStoreBooking'])->name('customer.book.store');
        Route::get('/customer/booking-status', [BookingController::class, 'customerBookingStatus'])->name('customer.booking.status');
        Route::get('/customer/payment-history', [PaymentController::class, 'customerPaymentHistory'])->name('customer.payments.history');
    });

    // 🔒 5. Manager ONLY & Extra Staff Routes (Technicians list & Inventory)
    Route::resource('technicians', TechnicianController::class);
    Route::resource('inventory', InventoryController::class);

  // 💡 Users ලිස්ට් එක පෙන්වන ප්‍රධාන පේජ් එක
    Route::get('/users', function () {
        $users = User::all(); 
        return view('users', compact('users'));
    })->name('users.index');

    // 💡 Delete, Edit වගේ වැඩ ඔක්කොම ටික (users.destroy, users.update) කරගන්න Resource Route එක
    // (ඔයා ළඟ UserController එකක් තියෙන නිසා මේක දාන්න)
    Route::resource('users', App\Http\Controllers\UserController::class)->except(['index']);

    Route::get('/settings', function () {
        return view('settings');
    })->name('settings.index');
    // Preferences update කරන්න අදාළ Route එක
Route::put('/settings/preferences', [App\Http\Controllers\SettingsController::class, 'updatePreferences'])->name('settings.preferences.update');

// කලින් කෝඩ් එකේ තිබ්බ Rating Submit කරන Route එක (ඕන නම් මේකත් දාගන්න)
Route::post('/settings/rate', [App\Http\Controllers\SettingsController::class, 'submitRating'])->name('settings.rate');
// Profile එක Update කරන්න අදාළ Route එක
Route::put('/settings/profile', [App\Http\Controllers\SettingsController::class, 'updateProfile'])->name('settings.profile.update');
Route::put('/settings/preferences', [App\Http\Controllers\SettingController::class, 'updatePreferences'])->name('settings.preferences.update');
}); // <-- 💡 මෙතනින් Middleware Group එක අවසන් වෙනවා!

// 🔐 Authentication Routes (Breeze/Jetstream එකෙන් එන Login/Register Routes)
require __DIR__.'/auth.php';