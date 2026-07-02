<x-app-layout>
    <div class="py-12 bg-slate-950 min-h-screen">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            
            @if ($errors->any())
                <div class="bg-red-600 text-white p-4 rounded-lg mb-6 shadow-lg">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="bg-slate-900 rounded-xl p-8 text-white border border-slate-700 shadow-2xl">
                <h2 class="text-3xl font-bold mb-6 text-yellow-500 text-center">New Booking</h2>
                
                <form action="{{ route('bookings.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block mb-1 text-slate-300">Full Name</label>
                        <input type="text" name="full_name" class="w-full bg-slate-800 rounded p-3 border border-slate-600" required>
                    </div>
                    <div>
                        <label class="block mb-1 text-slate-300">Phone Number</label>
                        <input type="text" name="phone_number" class="w-full bg-slate-800 rounded p-3 border border-slate-600" required>
                    </div>
                    <div>
                        <label class="block mb-1 text-slate-300">Vehicle Number</label>
                        <input type="text" name="vehicle_number" class="w-full bg-slate-800 rounded p-3 border border-slate-600" required>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block mb-1 text-slate-300">Date</label>
                            <input type="date" name="booking_date" class="w-full bg-slate-800 rounded p-3 border border-slate-600" required>
                        </div>
                        <div>
                            <label class="block mb-1 text-slate-300">Time</label>
                            <input type="time" name="booking_time" class="w-full bg-slate-800 rounded p-3 border border-slate-600" required>
                        </div>
   
                    <button type="submit" class="w-full  text-white border hover:bg-blue-700 font-bold py-3 rounded-lg transition mt-4">
                        Confirm Booking
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>