<x-app-layout>
    <div class="p-8 max-w-lg mx-auto bg-slate-900 rounded-lg shadow-xl">
        <h2 class="text-2xl font-bold mb-6 text-white text-center">Edit Booking</h2>
        
        <form action="{{ route('bookings.update', $booking->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-4">
                <label class="text-white block mb-2">Full Name</label>
                <input type="text" name="full_name" value="{{ $booking->full_name }}" class="w-full !text-black !bg-white p-2 rounded border border-gray-300">
            </div>
            
            <div class="mb-4">
                <label class="text-white block mb-2">Vehicle Number</label>
                <input type="text" name="vehicle_number" value="{{ $booking->vehicle_number }}" class="w-full !text-black !bg-white p-2 rounded border border-gray-300">
            </div>

            <div class="mb-4">
                <label class="text-white block mb-2">Booking Date</label>
                <input type="date" name="booking_date" value="{{ $booking->booking_date }}" class="w-full !text-black !bg-white p-2 rounded border border-gray-300">
            </div>

            <div class="mb-4">
                <label class="text-white block mb-2">Booking Time</label>
                <input type="time" name="booking_time" value="{{$booking->booking_time }}" class="w-full !text-black !bg-white p-2 rounded border border-gray-300">
            </div>

            <div class="flex justify-between items-center mt-6">
                <a href="{{ route('bookings.index') }}" class="text-gray-400 hover:text-white">Cancel</a>
                <button type="submit" class="bg-yellow-600 hover:bg-yellow-500 text-black font-bold px-6 py-2 rounded">Update Booking</button>
            </div>
        </form>
    </div>
</x-app-layout>