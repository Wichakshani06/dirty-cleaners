<x-app-layout>
    <main class="flex-1 p-8">
        <header class="flex justify-between items-center mb-8">
            <h2 class="text-2xl font-bold">Dashboard</h2>
            <div class="flex items-center gap-4 bg-slate-800 px-4 py-2 rounded-lg">
                <a href="{{ route('profile.edit') }}" class="hover:text-blue-400">
                    Welcome, {{ Auth::user()->name }}
                </a>
                <span class="bg-blue-500 text-white px-2 py-1 rounded text-sm">
                    {{ Auth::user()->role === 'staff' ? ucfirst(Auth::user()->position) : 'Customer' }}
                </span>
            </div>
        </header>

        <div class="grid grid-cols-4 gap-4 mb-8">
            <div class="bg-blue-600 p-4 rounded-lg font-bold">Bookings: {{ $data['booking'] }}</div>
            <div class="bg-green-600 p-4 rounded-lg font-bold">Vehicles: {{ $data['vehicle'] }}</div>
            <div class="bg-orange-600 p-4 rounded-lg font-bold">Services: {{ $data['services'] }}</div>
            <div class="bg-purple-600 p-4 rounded-lg font-bold">Revenue: {{ number_format($data['revenue']) }}</div>
        </div>

        <div class="bg-slate-800 p-6 rounded-lg">
            <h3 class="font-bold mb-4">Today's Service Highlights</h3>
            <div class="flex gap-6">
                <div class="w-1/2 h-80 rounded overflow-hidden">
                    <img src="{{ asset('images/highlight.png') }}" alt="Service image" class="w-full h-full object-cover">
                </div>
                <div class="w-1/2 space-y-2 text-sm text-slate-300">
                    <p>Full Service Appointments (4): ...</p>
                    <p>Pending Technician Assignments (8): ...</p>
                    <p>Parts Backorder Status (3 items): ...</p>
                </div>
            </div>
        </div>
    </main>
</x-app-layout>