<x-app-layout>
    <div class="min-h-screen py-12 bg-slate-950 text-slate-100">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            <!-- සක්සස් මැසේජ් එක -->
            @if(session('success'))
                <div id="success-alert" class="flex justify-between items-center bg-emerald-500/10 border border-emerald-500 text-emerald-400 p-4 rounded-xl mb-6">
                    <span class="w-full text-center font-medium">{{ session('success') }}</span>
                    <button onclick="document.getElementById('success-alert').remove()" class="text-emerald-400 hover:text-emerald-200 font-bold px-2 cursor-pointer transition">✕</button>
                </div>
            @endif

            <!-- Dashboard Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-slate-900 border border-slate-800 rounded-xl p-6 shadow-xl">
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Today's Total Earnings</p>
                    <h3 class="text-3xl font-black text-emerald-400 mt-2">LKR {{ number_format($dailyTotal, 2) }}</h3>
                </div>
                <div class="bg-slate-900 border border-slate-800 rounded-xl p-6 shadow-xl">
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Today's Settled Orders</p>
                    <h3 class="text-3xl font-black text-blue-400 mt-2">{{ count($dailyPayments) }} Payments</h3>
                </div>
                <div class="bg-slate-900 border border-slate-800 rounded-xl p-6 shadow-xl">
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Pending Approvals</p>
                    <h3 class="text-3xl font-black text-amber-500 mt-2">{{ count($pendingBookings) }} Bookings</h3>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- වම් පැත්ත: Pending Bookings List -->
                <div class="lg:col-span-1 bg-slate-900 rounded-xl border border-slate-800 p-6 space-y-4">
                    <h3 class="text-lg font-bold text-slate-200 border-b border-slate-800 pb-2">💳 Settle Pending Bookings</h3>
                    <div class="space-y-3 max-h-[400px] overflow-y-auto pr-2">
                        @if(count($pendingBookings) > 0)
                            @foreach($pendingBookings as $booking)
                                <div class="bg-slate-800/50 border border-slate-700/60 rounded-lg p-4 flex flex-col justify-between gap-3">
                                    <div>
                                        <h4 class="font-bold text-slate-200">{{ $booking->full_name }}</h4>
                                        <p class="text-xs font-mono text-emerald-400 mt-0.5">{{ $booking->vehicle_number }}</p>
                                        <p class="text-sm font-semibold text-slate-300 mt-1">LKR {{ number_format($booking->price, 2) }}</p>
                                    </div>
                                    <button onclick="openPaymentModal('{{ $booking->id }}', '{{ $booking->full_name }}', '{{ $booking->price }}')" class="w-full bg-blue-600 hover:bg-blue-500 text-white font-medium py-2 rounded-lg text-xs transition cursor-pointer text-center">
                                        Pay via Card
                                    </button>
                                </div>
                            @endforeach
                        @else
                            <p class="text-slate-500 text-xs text-center py-4">No pending bookings found.</p>
                        @endif
                    </div>
                </div>

                <!-- දකුණු පැත්ත: Payment History & Daily Report -->
                <div class="lg:col-span-2 bg-slate-900 rounded-xl border border-slate-800 p-6 space-y-6">
                    <h3 class="text-lg font-bold text-slate-200">📊 Cashier Payment History</h3>
                    
                    <div class="overflow-x-auto rounded-lg border border-slate-800">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-800 text-slate-300 uppercase text-xs font-semibold tracking-wider border-b border-slate-700">
                                    <th class="py-3 px-4">Customer Details</th>
                                    <th class="py-3 px-4">Vehicle</th>
                                    <th class="py-3 px-4">Paid Amount</th>
                                    <th class="py-3 px-4 text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-800 text-sm">
                                @if(count($paymentHistory) > 0)
                                    @foreach($paymentHistory as $past)
                                        <tr class="text-slate-300 hover:bg-slate-800/40 transition-colors">
                                            <td class="py-3 px-4">
                                                <div class="font-semibold text-slate-200">{{ $past->full_name }}</div>
                                                <div class="text-xs text-slate-500">Paid: {{ $past->updated_at->diffForHumans() }}</div>
                                            </td>
                                            <td class="py-3 px-4 font-mono text-emerald-400">{{ $past->vehicle_number }}</td>
                                            <td class="py-3 px-4 font-bold text-slate-200">LKR {{ number_format($past->price, 2) }}</td>
                                            <td class="py-3 px-4 text-center">
                                                <span class="bg-emerald-500/10 text-emerald-400 border border-emerald-500/30 px-2.5 py-1 rounded-full text-xs font-medium">Success</span>
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="4" class="py-8 text-center text-slate-500 text-xs">No payment records found.</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- 🚨 CARD DETAILS POPUP MODAL 🚨 -->
    <div id="paymentModal" class="fixed inset-0 bg-black/80 flex items-center justify-center hidden z-50 p-4">
        <div class="bg-slate-900 border border-slate-800 rounded-2xl max-w-md w-full p-6 space-y-6 shadow-2xl relative animate-in fade-in zoom-in-95 duration-150">
            <div class="flex justify-between items-center border-b border-slate-800 pb-3">
                <h3 class="text-lg font-bold text-white">Enter Card Details</h3>
                <button onclick="closePaymentModal()" class="text-slate-400 hover:text-white font-bold text-xl cursor-pointer">✕</button>
            </div>

            <form action="{{ route('payments.store') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="booking_id" id="modal_booking_id">

                <div>
                    <label class="block mb-1 text-xs font-semibold text-slate-400">Customer Name</label>
                    <input type="text" id="modal_customer_name" class="w-full bg-slate-800 border border-slate-700 rounded-lg p-2.5 text-slate-400 outline-none" readonly>
                </div>

                <div>
                    <label class="block mb-1 text-xs font-semibold text-slate-400">Amount to Pay</label>
                    <input type="text" id="modal_amount" class="w-full bg-slate-800 border border-slate-700 rounded-lg p-2.5 text-emerald-400 font-bold outline-none" readonly>
                </div>

                <div>
                    <label class="block mb-1 text-xs font-semibold text-slate-300">Card Number</label>
                    <input type="text" name="card_number" placeholder="4111 2222 3333 4444" class="w-full bg-slate-800 border border-slate-700 rounded-lg p-2.5 text-white focus:ring-2 focus:ring-blue-500 outline-none" required>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block mb-1 text-xs font-semibold text-slate-300">Expiry Date</label>
                        <input type="text" name="expiry_date" placeholder="MM/YY" class="w-full bg-slate-800 border border-slate-700 rounded-lg p-2.5 text-white focus:ring-2 focus:ring-blue-500 outline-none" required>
                    </div>
                    <div>
                        <label class="block mb-1 text-xs font-semibold text-slate-300">CVV</label>
                        <input type="password" name="cvv" placeholder="123" maxlength="3" class="w-full bg-slate-800 border border-slate-700 rounded-lg p-2.5 text-white focus:ring-2 focus:ring-blue-500 outline-none" required>
                    </div>
                </div>

                <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-500 text-white font-bold py-3 rounded-lg shadow-lg transition cursor-pointer text-center mt-2">
                    Submit Payment 💳
                </button>
            </form>
        </div>
    </div>

    <!-- JavaScript For Modal Opening and Closing -->
    <script>
        function openPaymentModal(id, name, price) {
            document.getElementById('modal_booking_id').value = id;
            document.getElementById('modal_customer_name').value = name;
            document.getElementById('modal_amount').value = 'LKR ' + parseFloat(price).toLocaleString('en-US', {minimumFractionDigits: 2});
            document.getElementById('paymentModal').classList.remove('hidden');
        }

        function closePaymentModal() {
            document.getElementById('paymentModal').classList.add('hidden');
        }
    </script>
</x-app-layout>