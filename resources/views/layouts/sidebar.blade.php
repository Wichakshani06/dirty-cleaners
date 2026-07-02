<aside class="w-64 bg-slate-900 border-r border-slate-700 p-6">
        <div class="text-center mb-8 mt-4">
            <img src="{{ asset('images/logo.png') }}" alt="VSM Logo" class="h-20 mx-auto mb-2">
        <h1 class="text-xl font-bold mb-8 text-blue-400">DIRTY CLEANERS AUTO CARE</h1>
        <nav class="space-y-4">
            
            <a href="{{ route('dashboard') }}" 
            class="block p-2 rounded {{ request()->routeIs('dashboard') ? 'bg-blue-600' : 'hover:bg-slate-800' }}">
            Dashboard
            </a>

            <a href="{{ route('customers.index') }}" 
            class="block p-2 rounded {{ request()->routeIs('customers.index') ? 'bg-blue-600' : 'hover:bg-slate-800' }}">
            Customers
            </a>
   
            <a href="{{ route('vehicles.index') }}" 
            class="block p-2 rounded {{ request()->routeIs('vehicles.index') ? 'bg-blue-600' : 'hover:bg-slate-800' }}">
            Vehicles
            </a>

             <a href="{{ route('bookings.index') }}" 
            class="block p-2 rounded {{ request()->routeIs('bookings.index') ? 'bg-blue-600' : 'hover:bg-slate-800' }}">
            Bookings
            </a>

             <a href="{{ route('payments.index') }}" 
            class="block p-2 rounded {{ request()->routeIs('payments.index') ? 'bg-blue-600' : 'hover:bg-slate-800' }}">
            Payments
            </a>

             <a href="{{ route('services.index') }}" 
            class="block p-2 rounded {{ request()->routeIs('services.index') ? 'bg-blue-600' : 'hover:bg-slate-800' }}">
            Services
            </a>

            <a href="{{ route('technicians.index') }}" 
            class="block p-2 rounded {{ request()->routeIs('technicians.index') ? 'bg-blue-600' : 'hover:bg-slate-800' }}">
            Technician
            </a>

            <a href="{{ route('inventory.index') }}" 
            class="block p-2 rounded {{ request()->routeIs('inventory.index') ? 'bg-blue-600' : 'hover:bg-slate-800' }}">
            Inventory
            </a>
            
            <a href="{{ route('reports.index') }}" 
            class="block p-2 rounded {{ request()->routeIs('reports.index') ? 'bg-blue-600' : 'hover:bg-slate-800' }}">
            Reports
            </a>

            <a href="{{ route('users.index') }}" 
            class="block p-2 rounded {{ request()->routeIs('users.index') ? 'bg-blue-600' : 'hover:bg-slate-800' }}">
            Users
            </a>
           
            <a href="{{ route('settings.index') }}" 
            class="block p-2 rounded {{ request()->routeIs('settings.index') ? 'bg-blue-600' : 'hover:bg-slate-800' }}">
            Settings
            </a>
            
            <a href="#" class="block p-2 hover:bg-slate-800 rounded"></a>
        </nav>

         <!-- Logout Button -->
<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" class="flex items-center gap-3 p-3 text-red-400 hover:text-red-300 w-full transition-colors">
        <i class="fas fa-sign-out-alt"></i>
        Logout
    </button>
</form>
    </aside>