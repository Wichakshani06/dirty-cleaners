<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-100 leading-tight">
            {{ __('Reports & Analytics') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-slate-900 border border-slate-800 overflow-hidden shadow-sm sm:rounded-2xl p-6">
                
                <!-- 📊 Reports Page Content -->
                <h3 class="text-lg font-bold mb-4 text-blue-400">Business Overview Reports</h3>
                <p class="text-slate-300 mb-6">Welcome to the reports section. Here you can analyze your sales, bookings, and performance data.</p>
                
                <!-- Placeholder for future charts/tables -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="border border-slate-800 p-4 rounded-xl bg-slate-950/50">
                        <h4 class="font-semibold text-slate-200 mb-2">💡 Sales Summary</h4>
                        <p class="text-sm text-slate-400">No recent sales reports available yet.</p>
                    </div>
                    <div class="border border-slate-800 p-4 rounded-xl bg-slate-950/50">
                        <h4 class="font-semibold text-slate-200 mb-2">🚗 Booking Insights</h4>
                        <p class="text-sm text-slate-400">Analytics charts will appear here.</p>
                    </div>
                   
            </div>

            <!-- 2. Main Analytics Grid (ප්‍රධාන දත්ත කාඩ් පුවරු 4) -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                
                <!-- Completed Tasks -->
                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-xl flex items-center">
                    <div class="p-3.5 bg-blue-500/10 text-blue-400 rounded-xl mr-4">
                        <i class="fa-solid fa-circle-check text-xl"></i>
                    </div>
                    <div>
                        <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Completed Tasks</span>
                        <h3 class="text-2xl font-black text-white mt-1">0</h3>
                    </div>
                </div>

                <!-- Total Revenue Generated -->
                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-xl flex items-center">
                    <div class="p-3.5 bg-emerald-500/10 text-emerald-400 rounded-xl mr-4">
                        <i class="fa-solid fa-wallet text-xl"></i>
                    </div>
                    <div>
                        <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Total Revenue</span>
                        <h3 class="text-2xl font-black text-emerald-400 mt-1">LKR 0.00</h3>
                    </div>
                </div>

                <!-- Pending Payments -->
                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-xl flex items-center">
                    <div class="p-3.5 bg-amber-500/10 text-amber-400 rounded-xl mr-4">
                        <i class="fa-solid fa-clock text-xl"></i>
                    </div>
                    <div>
                        <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Pending Payments</span>
                        <h3 class="text-2xl font-black text-amber-500 mt-1">LKR 0.00</h3>
                    </div>
                </div>

                <!-- Estimated Stock Value -->
                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-xl flex items-center">
                    <div class="p-3.5 bg-purple-500/10 text-purple-400 rounded-xl mr-4">
                        <i class="fa-solid fa-boxes-stacked text-xl"></i>
                    </div>
                    <div>
                        <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Est. Stock Value</span>
                        <h3 class="text-2xl font-black text-purple-400 mt-1">LKR 32,500.00</h3>
                    </div>
                </div>

            </div>

            <!-- 3. Bottom Section: Inventory Status & Recent Activity -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                
                <!-- Left: Stock Alerts Summary Card -->
                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-xl space-y-4 lg:col-span-1">
                    <h3 class="text-base font-bold text-white flex items-center gap-2">
                        <i class="fa-solid fa-triangle-exclamation text-red-500"></i> Stock Status Alerts
                    </h3>
                    <hr class="border-slate-800">
                    
                    <div class="space-y-3">
                        <div class="flex justify-between items-center p-3 bg-slate-800/40 rounded-xl border border-slate-850">
                            <span class="text-sm text-slate-400">Total Product Types</span>
                            <span class="text-sm font-bold text-white bg-slate-800 px-2.5 py-1 rounded-lg">2 Items</span>
                        </div>
                        <div class="flex justify-between items-center p-3 bg-red-500/5 rounded-xl border border-red-500/10">
                            <span class="text-sm text-red-400 font-medium">Critical Stock Alerts</span>
                            <span class="text-sm font-black text-red-400 bg-red-500/10 px-2.5 py-1 rounded-lg animate-pulse">1 Product</span>
                        </div>
                    </div>
                </div>

                <!-- Right: Recent Service Reports Log Area -->
                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-xl space-y-4 lg:col-span-2">
                    <h3 class="text-base font-bold text-white flex items-center gap-2">
                        <i class="fa-solid fa-file-invoice text-blue-500"></i> Recent Service Reports
                    </h3>
                    <hr class="border-slate-800">

                    <!-- Empty State Logs Table/Notice -->
                    <div class="flex flex-col items-center justify-center py-8 text-center space-y-2">
                        <div class="p-3 bg-slate-800/50 text-slate-600 rounded-full">
                            <i class="fa-solid fa-folder-open text-xl"></i>
                        </div>
                        <p class="text-xs text-slate-500 font-medium">No recent service statements or close-out records generated today.</p>
                    </div>
            
                </div>
                </div>
 <button onclick="window.print()" class="bg-slate-800 hover:bg-slate-700 text-slate-200 px-4 py-2.5 rounded-xl text-sm font-bold border border-slate-700 transition flex items-center gap-2 cursor-pointer">
                    <i class="fa-solid fa-print"></i> Print Report
                </button>
            </div>
        </div>
    </div>
</x-app-layout>