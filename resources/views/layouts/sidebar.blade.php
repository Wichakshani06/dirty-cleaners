<aside class="w-64 bg-slate-900 border-r border-slate-700 p-6 min-h-screen">
    <div class="text-center mb-8 mt-4">
        <img src="{{ asset('images/logo.png') }}" alt="VSM Logo" class="h-20 mx-auto mb-2">
        <h1 class="text-xl font-bold mb-8 text-blue-400 text-sm">DIRTY CLEANERS AUTO CARE</h1>
    </div>

    <nav class="space-y-3">
        @php
            // 💡 ඔයාගේ DB එකේ තියෙන position එක කැපිටල්/සිම්පල් කොහොම තිබ්බත් lowercase කරලා මෙතනට ගන්නවා
            $userPosition = strtolower(Auth::user()->position ?? '');
            $userRole = strtolower(Auth::user()->role ?? '');
        @endphp
        
        <!-- 1. Dashboard (Manager, Assistant, Cashier සැමටම) -->
        @if($userPosition === 'manager' || in_array($userRole, ['manager', 'assistant', 'cashier']))
            <a href="{{ route('dashboard') }}" 
               class="block p-2 rounded {{ request()->routeIs('dashboard') ? 'bg-blue-600' : 'hover:bg-slate-800' }} no-underline text-slate-200 text-sm font-medium">
                Dashboard
            </a>
        @endif

        <!-- 🔒 2. Assistant Pages (Assistant හෝ Manager හට පෙනේ) -->
        @if($userPosition === 'manager' || $userRole === 'assistant')
            <a href="{{ route('customers.index') }}" 
               class="block p-2 rounded {{ request()->routeIs('customers.index') ? 'bg-blue-600' : 'hover:bg-slate-800' }} no-underline text-slate-200 text-sm font-medium">
                Customers
            </a>
   
            <a href="{{ route('vehicles.index') }}" 
               class="block p-2 rounded {{ request()->routeIs('vehicles.index') ? 'bg-blue-600' : 'hover:bg-slate-800' }} no-underline text-slate-200 text-sm font-medium">
                Vehicles
            </a>

            <a href="{{ route('bookings.index') }}" 
               class="block p-2 rounded {{ request()->routeIs('bookings.index') ? 'bg-blue-600' : 'hover:bg-slate-800' }} no-underline text-slate-200 text-sm font-medium">
                Bookings
            </a>

            <a href="{{ route('services.index') }}" 
               class="block p-2 rounded {{ request()->routeIs('services.index') ? 'bg-blue-600' : 'hover:bg-slate-800' }} no-underline text-slate-200 text-sm font-medium">
                Services
            </a>
        @endif

        <!-- 🔒 3. Cashier Pages (Cashier හෝ Manager හට පෙනේ) -->
        @if($userPosition === 'manager' || $userRole === 'cashier')
            <a href="{{ route('payments.index') }}" 
               class="block p-2 rounded {{ request()->routeIs('payments.index') ? 'bg-blue-600' : 'hover:bg-slate-800' }} no-underline text-slate-200 text-sm font-medium">
                Payments
            </a>
            
            <a href="{{ route('reports.index') }}" 
               class="block p-2 rounded {{ request()->routeIs('reports.index') ? 'bg-blue-600' : 'hover:bg-slate-800' }} no-underline text-slate-200 text-sm font-medium">
                Reports
            </a>
        @endif

        <!-- 🔒 4. Technician Pages (Technician හෝ Manager හට පෙනේ) -->
        @if($userPosition === 'manager' || $userRole === 'technician')
            <a href="{{ route('technicians.index') }}" 
               class="block p-2 rounded {{ request()->routeIs('technicians.index') ? 'bg-blue-600' : 'hover:bg-slate-800' }} no-underline text-slate-200 text-sm font-medium">
                Technician
            </a>
        @endif

        <!-- 🔒 5. Manager ONLY (Manager හට පමණක්ම පෙනෙන පාලන ලින්ක්ස්) -->
        @if($userPosition === 'manager')
            <a href="{{ route('inventory.index') }}" 
               class="block p-2 rounded {{ request()->routeIs('inventory.index') ? 'bg-blue-600' : 'hover:bg-slate-800' }} no-underline text-slate-200 text-sm font-medium">
                Inventory
            </a>

            <a href="{{ route('users.index') }}" 
               class="block p-2 rounded {{ request()->routeIs('users.index') ? 'bg-blue-600' : 'hover:bg-slate-800' }} no-underline text-slate-200 text-sm font-medium">
                Users
            </a>
           
            <a href="{{ route('settings.index') }}" 
               class="block p-2 rounded {{ request()->routeIs('settings.index') ? 'bg-blue-600' : 'hover:bg-slate-800' }} no-underline text-slate-200 text-sm font-medium">
                Settings
            </a>
        @endif
        
    </nav>

    <!-- Logout Button -->
    <div class="mt-8 border-t border-slate-800 pt-4">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="flex items-center gap-2 p-2 text-red-400 hover:text-red-350 w-full transition-colors bg-transparent border-0 cursor-pointer text-left text-sm font-bold no-underline">
                <i class="fas fa-sign-out-alt"></i>
                Logout
            </button>
        </form>
    </div>
</aside>