<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
public function boot(): void
{
    // 💡 සිස්ටම් එකේ Permissions චෙක් කරන්න කලින් ලොග් වෙලා ඉන්න කෙනා Manager ද කියලා බලනවා
    Gate::before(function ($user, $ability) {
        // DB එකේ position එක 'manager' (සිම්පල් හෝ කැපිටල්) නම් එයාට හැම පේජ් එකක්ම බලන්න අවසර දෙනවා
        if (strtolower($user->position ?? '') === 'manager') {
            return true;
        }
    });

    // 2. Assistant Permissions
    Gate::define('access-assistant-pages', function ($user) {
        return $user->isAssistant(); // Customers, Vehicles, Bookings, Services
    });

    // 3. Cashier Permissions
    Gate::define('access-cashier-pages', function ($user) {
        return $user->isCashier(); // Payments, Reports
    });

    // 4. Technician Permissions
    Gate::define('access-technician-pages', function ($user) {
        return $user->isTechnician(); // View Bookings, Update Status
    });

    // 5. Customer Permissions
    Gate::define('access-customer-pages', function ($user) {
        return $user->isCustomer(); // Book Service, Status, History
    });
}
}