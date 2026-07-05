<x-app-layout>
    <div class="min-h-screen py-12 bg-slate-950 text-slate-100">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="relative p-1 rounded-2xl bg-gradient-to-r from-blue-500 to-purple-600 shadow-2xl">
                <div class="bg-slate-900 rounded-xl p-8 text-white">
                    
                    <h2 class="text-3xl font-extrabold mb-8 text-center text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-purple-400">
                        Make a New Booking
                    </h2>
                    
                    <!-- 💡 මෙතන තියෙන්නේ පිරිසිදු POST එකක් විතරයි, කිසිම DELETE එකක් මෙතන නැහැ -->
                    <form action="{{ route('bookings.store') }}" method="POST" class="space-y-6">
                        @csrf
                        
                        <div>
                            <label class="block mb-2 font-semibold text-slate-300">Full Name</label>
                            <input type="text" name="full_name" placeholder="John Doe" class="w-full bg-slate-800 border border-slate-700 rounded-lg p-3 text-white focus:ring-2 focus:ring-blue-500 outline-none transition" required>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block mb-2 font-semibold text-slate-300">Phone Number</label>
                                <input type="text" name="phone_number" placeholder="07XXXXXXXX" class="w-full bg-slate-800 border border-slate-700 rounded-lg p-3 text-white focus:ring-2 focus:ring-blue-500 outline-none transition" required>
                            </div>
                            <div>
                                <label class="block mb-2 font-semibold text-slate-300">Vehicle Number</label>
                                <input type="text" name="vehicle_number" placeholder="WP-CAX-XXXX" class="w-full bg-slate-800 border border-slate-700 rounded-lg p-3 text-white focus:ring-2 focus:ring-blue-500 outline-none transition" required>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block mb-2 font-semibold text-slate-300">Booking Date</label>
                                <input type="date" name="booking_date" class="w-full bg-slate-800 border border-slate-700 rounded-lg p-3 text-white focus:ring-2 focus:ring-purple-500 outline-none transition" required>
                            </div>
                            <div>
                                <label class="block mb-2 font-semibold text-slate-300">Booking Time</label>
                                <input type="time" name="booking_time" class="w-full bg-slate-800 border border-slate-700 rounded-lg p-3 text-white focus:ring-2 focus:ring-purple-500 outline-none transition" required>
                            </div>
                        </div>
                    
                        <div>
                            <label class="block mb-2 font-semibold text-slate-300">Service Amount (LKR)</label>
                            <input type="number" name="amount" placeholder="4500.00" class="w-full bg-slate-800 border border-slate-700 rounded-lg p-3 text-white focus:ring-2 focus:ring-blue-500 outline-none transition" required>
                        </div>

                        <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-500 text-white font-semibold py-3 px-4 rounded-lg shadow-lg transition-all duration-200 cursor-pointer text-center">
                            Confirm Booking
                        </button>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>