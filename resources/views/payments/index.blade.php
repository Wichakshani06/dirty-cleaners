<x-app-layout>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <div class="p-6 min-h-screen bg-slate-900 text-white font-['Inter']" 
         x-data="{ 
            userRole: 'cashier', 
            showPayModal: false,
            selectedBooking: { id: '', amount: 0 },
            totalEarnings: {{ $totalEarnings }},
            payments: @json($payments),

            // 🔄 පසුබිමෙන් දත්ත Fetch කර update කරන function එක
            async fetchPayments() {
                try {
                    let response = await fetch('/api/payments-data');
                    if (response.ok) {
                        let data = await response.json();
                        this.totalEarnings = data.totalEarnings;
                        this.payments = data.payments;
                    }
                } catch (error) {
                    console.error('Error fetching real-time payments:', error);
                }
            }
         }">
         <!-- ⏱️ සෑම තත්පර 5කට වරක්ම පිටුව Refresh නොවී දත්ත අලුත් වේ -->
         x-init="setInterval(() => fetchPayments(), 5000)">

        <!-- TOP HEADER -->
        <div class="flex justify-between items-center border-b border-slate-800 pb-4 mb-6">
            <div>
                <h2 class="text-2xl font-bold flex items-center gap-2 text-white">
                    <i class="fa-solid fa-credit-card text-emerald-500"></i> Payment & Billing Management
                </h2>
                <p class="text-xs text-slate-400 mt-0.5">Track secure online client transactions, cash settlements and workspace revenues.</p>
            </div>
            
            <!-- Role Switcher -->
            <div class="flex bg-slate-800 p-1 rounded-xl text-xs">
                <button @click="userRole = 'cashier'" :class="userRole === 'cashier' ? 'bg-emerald-600 text-white' : 'text-slate-400'" class="px-3 py-1.5 rounded-lg font-medium transition-all">Cashier View</button>
                <button @click="userRole = 'customer'" :class="userRole === 'customer' ? 'bg-emerald-600 text-white' : 'text-slate-400'" class="px-3 py-1.5 rounded-lg font-medium transition-all">Customer View</button>
            </div>
        </div>

        <!-- ================= CASHIER VIEW ================= -->
        <div x-show="userRole === 'cashier'" class="space-y-6" x-transition>
            
            <!-- STATS CARDS -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-slate-950/60 border border-slate-800 rounded-2xl p-5 flex items-center justify-between">
                    <div>
                        <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Total Revenue</span>
                        <span class="text-2xl font-bold text-emerald-400 block mt-1" x-text="'LKR ' + Number(totalEarnings).toFixed(2)"></span>
                    </div>
                    <div class="w-12 h-12 bg-emerald-500/10 text-emerald-500 rounded-xl flex items-center justify-center text-xl"><i class="fa-solid fa-wallet"></i></div>
                </div>
                
                <div class="bg-slate-950/60 border border-slate-800 rounded-2xl p-5 flex items-center justify-between">
                    <div>
                        <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Completed Payments</span>
                        <span class="text-2xl font-bold text-white block mt-1" x-text="payments.filter(p => p.status === 'completed').length + ' Transactions'"></span>
                    </div>
                    <div class="w-12 h-12 bg-blue-500/10 text-blue-500 rounded-xl flex items-center justify-center text-xl"><i class="fa-solid fa-circle-check"></i></div>
                </div>

                <div class="bg-slate-950/60 border border-slate-800 rounded-2xl p-5 flex items-center justify-between">
                    <div>
                        <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Pending Actions</span>
                        <span class="text-2xl font-bold text-amber-500 block mt-1" x-text="payments.filter(p => p.status === 'pending').length + ' Pending'"></span>
                    </div>
                    <div class="w-12 h-12 bg-amber-500/10 text-amber-500 rounded-xl flex items-center justify-center text-xl"><i class="fa-solid fa-clock"></i></div>
                </div>
            </div>

            <!-- PAYMENTS TABLE -->
            <div class="bg-slate-950/40 border border-slate-800 rounded-3xl p-5">
                <h3 class="text-sm font-bold mb-4 flex items-center gap-2"><i class="fa-solid fa-list text-blue-500"></i> Cashier Ledger</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead>
                            <tr class="border-b border-slate-800 text-slate-400">
                                <th class="pb-3 font-semibold">Txn ID</th>
                                <th class="pb-3 font-semibold">Customer / Vehicle</th>
                                <th class="pb-3 font-semibold">Amount</th>
                                <th class="pb-3 font-semibold">Method</th>
                                <th class="pb-3 font-semibold">Status</th>
                                <th class="pb-3 font-semibold text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/40">
                            <template x-for="pay in payments" :key="pay.id">
                                <tr>
                                    <td class="py-3.5 font-mono text-slate-400" x-text="pay.transaction_id ? pay.transaction_id : '#TXN-' + pay.id"></td>
                                    <td class="py-3.5">
                                        <span class="font-bold block text-slate-200" x-text="pay.booking && pay.booking.user ? pay.booking.user.name : 'Unknown'"></span>
                                        <span class="text-[10px] text-slate-500 block" x-text="pay.booking && pay.booking.vehicle ? pay.booking.vehicle.vehicle_number : 'N/A'"></span>
                                    </td>
                                    <td class="py-3.5 font-semibold text-slate-200" x-text="'LKR ' + Number(pay.amount).toFixed(2)"></td>
                                    <td class="py-3.5">
                                        <span class="px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider" 
                                              :class="pay.payment_method === 'Online' ? 'bg-purple-500/10 text-purple-400 border border-purple-500/20' : 'bg-blue-500/10 text-blue-400 border border-blue-500/20'" 
                                              x-text="pay.payment_method"></span>
                                    </td>
                                    <td class="py-3.5">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold"
                                              :class="pay.status === 'completed' ? 'bg-emerald-500/10 text-emerald-400' : 'bg-amber-500/10 text-amber-400'"
                                              x-text="pay.status"></span>
                                    </td>
                                    <td class="py-3.5 text-right">
                                        <button x-show="pay.status === 'pending'" class="bg-emerald-600 hover:bg-emerald-700 text-white px-2.5 py-1 rounded-lg font-semibold transition-all text-[10px]">
                                            Mark as Paid
                                        </button>
                                        <button class="text-slate-400 hover:text-slate-200 ml-2"><i class="fa-solid fa-print"></i></button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ================= CUSTOMER VIEW ================= -->
<div x-show="userRole === 'customer'" class="max-w-xl mx-auto space-y-4" x-transition>
    <div class="bg-slate-950/40 border border-slate-800 rounded-3xl p-6 space-y-4">
        <div class="text-center space-y-1">
            <div class="w-12 h-12 bg-blue-500/10 text-blue-500 rounded-full flex items-center justify-center text-xl mx-auto mb-2">
                <i class="fa-solid fa-circle-info"></i>
            </div>
            <h3 class="text-sm font-bold">Your Pending Bookings</h3>
            <p class="text-[10px] text-slate-400">Please settle the payment online to confirm your service slot.</p>
        </div>

        <!-- 💡 Database එකේ ඇති බුකින් ලැයිස්තුව ලූප් එකක් හරහා පෙන්වීම -->
        @forelse($customerPendingBookings as $booking)
            <div class="border border-slate-800 rounded-2xl p-4 flex justify-between items-center bg-slate-900/60">
                <div>
                    <!-- බුකින් එකේ සර්විස් එක (ඔබේ ටේබල් එකේ නම අනුව service_type හෝ title ලෙස වෙනස් කරන්න) -->
                    <span class="text-xs font-bold block">{{ $booking->service_type ?? 'Vehicle Service' }}</span>
                    
                    <span class="text-[10px] text-slate-400 block mt-0.5">
                        <i class="fa-regular fa-calendar"></i> {{ $booking->date }} | 
                        <i class="fa-regular fa-clock"></i> {{ $booking->time }}
                    </span>
                    
                    <!-- වාහන අංකය -->
                    <span class="text-[10px] text-slate-500 block">Vehicle: {{ $booking->vehicle->vehicle_number ?? 'N/A' }}</span>
                    
                    <span class="text-xs font-bold text-emerald-400 block mt-2">LKR {{ number_format($booking->price ?? $booking->amount, 2) }}</span>
                </div>
                
                <!-- 🔄 ක්ලික් කරපු ගමන් අදාළ බුකින් ID එක සහ ගණන Modal එකට Pass කරනවා -->
                <button @click="selectedBooking = { id: {{ $booking->id }}, amount: {{ $booking->price ?? $booking->amount }} }; showPayModal = true" 
                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-xl text-xs font-bold transition-all shadow-md shadow-blue-500/10">
                    Pay Online Now
                </button>
            </div>
        @empty
            <!-- පෙන්ඩින් බුකින් නැත්නම් පෙන්වන මැසේජ් එක -->
            <p class="text-center text-xs text-slate-500 py-4">No pending bookings found for payment.</p>
        @endforelse
    </div>
</div>

        <!-- ONLINE PAYMENT MODAL GATEWAY -->
        <div x-show="showPayModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/70 backdrop-blur-sm" x-cloak x-transition>
            <div @click.away="showPayModal = false" class="w-full max-w-sm bg-slate-950 border border-slate-800 rounded-3xl p-6 text-white space-y-4">
                <div class="flex justify-between items-center border-b border-slate-800 pb-3">
                    <h3 class="text-sm font-bold flex items-center gap-2"><i class="fa-solid fa-shield-halved text-emerald-500"></i> Secure Checkout</h3>
                    <button @click="showPayModal = false" class="text-slate-400 hover:text-slate-200"><i class="fa-solid fa-xmark"></i></button>
                </div>

                                <!-- 🔄 වෙනස් කරන ලද Amount Due කොටස -->
               <!-- 🔄 වෙනස් කරන ලද Input Field එක (දැන් Type කරන්න පුළුවන්) -->
<div class="space-y-1">
    <label class="block text-[11px] text-slate-400 font-medium">Amount Due (LKR)</label>
    <div class="relative">
        <span class="absolute left-3 top-2.5 text-emerald-400 font-bold text-xs">LKR</span>
        <input type="number" 
               step="0.01"
               x-model="selectedBooking.amount" 
               class="w-full bg-slate-900 border border-slate-800 rounded-xl p-2.5 pl-12 outline-none focus:border-blue-500 transition-all text-emerald-400 font-bold text-sm" 
               placeholder="0.00" 
               required>
    </div>
</div>

                <form action="#" method="POST" class="space-y-3 text-xs" @submit.prevent="alert('Payment Successful!'); showPayModal = false">
                    <div class="space-y-1">
                        <label class="block text-[11px] text-slate-400 font-medium">Cardholder Name</label>
                        <input type="text" placeholder="John Doe" class="w-full bg-slate-900 border border-slate-800 rounded-xl p-2.5 outline-none focus:border-blue-500 transition-all text-white" required>
                    </div>
                    <div class="space-y-1">
                        <label class="block text-[11px] text-slate-400 font-medium">Card Number</label>
                        <input type="text" placeholder="4111 2222 3333 4444" class="w-full bg-slate-900 border border-slate-800 rounded-xl p-2.5 outline-none focus:border-blue-500 transition-all text-white font-mono" required>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <div class="space-y-1">
                            <label class="block text-[11px] text-slate-400 font-medium">Expiry</label>
                            <input type="text" placeholder="MM/YY" class="w-full bg-slate-900 border border-slate-800 rounded-xl p-2.5 outline-none focus:border-blue-500 transition-all text-white text-center" required>
                        </div>
                        <div class="space-y-1">
                            <label class="block text-[11px] text-slate-400 font-medium">CVC</label>
                            <input type="password" placeholder="•••" class="w-full bg-slate-900 border border-slate-800 rounded-xl p-2.5 outline-none focus:border-blue-500 transition-all text-white text-center" required>
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2.5 rounded-xl transition-all shadow-lg shadow-emerald-600/10 block text-center mt-4">
                        Authorize Safe Payment
                    </button>
                </form>
            </div>
        </div>

    </div>
</x-app-layout>