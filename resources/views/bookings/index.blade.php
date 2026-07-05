<x-app-layout>
    <div class="min-h-screen py-12 bg-slate-950 text-slate-100">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
          <!-- සක්සස් මැසේජ් එක වසා දැමිය හැකි අයුරින් (With Close Button) -->
@if(session('success'))
    <div id="success-alert" class="max-w-6xl mx-auto flex justify-between items-center bg-emerald-500/10 border border-emerald-500 text-emerald-400 p-4 rounded-xl text-center mb-6">
        <span class="w-full text-center font-medium">{{ session('success') }}</span>
        
        <!-- Close Button (X) -->
        <button onclick="document.getElementById('success-alert').remove()" class="text-emerald-400 hover:text-emerald-200 font-bold px-2 cursor-pointer transition">
            ✕
        </button>
    </div>
@endif

            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-white">All Bookings</h2>
                <a href="{{ route('bookings.create') }}" class="bg-blue-600 hover:bg-blue-500 text-white px-4 py-2 rounded-lg text-sm font-semibold transition">
                    + Add New Booking
                </a>
            </div>

            <div class="bg-slate-800 rounded-xl border border-slate-700 overflow-hidden shadow-xl">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-700/50 text-slate-300 uppercase text-xs font-semibold tracking-wider border-b border-slate-700">
                            <th class="py-3 px-6">Customer</th>
                            <th class="py-3 px-6">Vehicle</th>
                            <th class="py-3 px-6">Date</th>
                            <th class="py-3 px-6">Time</th>
                            <th class="py-3 px-6 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-700/60 text-sm">
                        @if(isset($bookings) && count($bookings) > 0)
                            @foreach($bookings as $booking)
                                <tr class="text-slate-300 hover:bg-slate-700/20 transition-colors">
                                    <td class="py-3 px-6 font-semibold text-slate-200">{{ $booking->full_name }}</td>
                                    <td class="py-3 px-6 font-mono text-emerald-400">{{ $booking->vehicle_number }}</td>
                                    <td class="py-3 px-6 text-slate-400">{{ $booking->booking_date }}</td>
                                    <td class="py-3 px-6 text-slate-400">{{ $booking->booking_time }}</td>
                                    <td class="py-3 px-6 text-center">
                                        <div class="flex items-center justify-center gap-2">
                                            <a href="{{ route('bookings.edit', $booking->id) }}" class="bg-blue-600/20 text-blue-400 hover:bg-blue-600 hover:text-white px-2.5 py-1 rounded text-xs transition-all">Edit</a>
                                            
                                            <form action="{{ route('bookings.destroy', $booking->id) }}" method="POST" onsubmit="return confirm('Are you sure?');" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="bg-red-600/20 text-red-400 hover:bg-red-600 hover:text-white px-2.5 py-1 rounded text-xs transition-all cursor-pointer">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="5" class="py-6 text-center text-slate-500 text-xs">No bookings found.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>