<x-app-layout>
    <!-- Icon වලට විතරක් FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <div class="min-h-screen py-12 bg-slate-950 text-slate-100">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- 1. Top Header Component -->
            <div class="flex justify-between items-center bg-slate-900 border border-slate-800 p-6 rounded-2xl shadow-lg">
                <div>
                    <h2 class="text-xl font-bold text-white flex items-center gap-2">
                        <i class="fa-solid fa-box-open text-blue-500"></i> Add New Inventory Item
                    </h2>
                    <p class="text-xs text-slate-400 mt-1">Insert a new stock item, lubricant, or spare part into the system.</p>
                </div>
                <a href="{{ route('inventory.index') }}" class="text-xs bg-slate-800 hover:bg-slate-700 text-slate-300 px-3 py-2 rounded-xl border border-slate-700 transition no-underline flex items-center gap-1.5">
                    <i class="fa-solid fa-arrow-left"></i> Back to Stock
                </a>
            </div>

            <!-- 2. Modern Form Layout -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-8 shadow-2xl">
                <!-- 💡 Form Action එක ඔයාගේ Route එකට ගැලපෙනවද බලන්න -->
                <form action="{{ route('inventory.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        
                        <!-- Item Name -->
                        <div class="md:col-span-2">
                            <label class="block mb-1.5 text-xs font-bold text-slate-400 uppercase tracking-wider">Item Name / Description</label>
                            <input type="text" name="name" placeholder="e.g., Engine Oil 20W-50" 
                                   class="w-full bg-slate-800 border border-slate-700 rounded-xl p-3 text-white outline-none focus:ring-2 focus:ring-blue-500 transition placeholder-slate-600" required>
                        </div>

                        <!-- Category Selection -->
                        <div>
                            <label class="block mb-1.5 text-xs font-bold text-slate-400 uppercase tracking-wider">Category</label>
                            <select name="category" class="w-full bg-slate-800 border border-slate-700 rounded-xl p-3 text-white outline-none focus:ring-2 focus:ring-blue-500 transition cursor-pointer" required>
                                <option value="Lubricants / Oils">Lubricants / Oils</option>
                                <option value="Filters">Filters</option>
                                <option value="Brake System">Brake System</option>
                                <option value="Suspension">Suspension</option>
                                <option value="Electrical Parts">Electrical Parts</option>
                            </select>
                        </div>

                        <!-- SKU / Item Code (Optional) -->
                        <div>
                            <label class="block mb-1.5 text-xs font-bold text-slate-400 uppercase tracking-wider">SKU / Item Code</label>
                            <input type="text" name="sku" placeholder="e.g., LUB-20W50-01" 
                                   class="w-full bg-slate-800 border border-slate-700 rounded-xl p-3 text-white outline-none focus:ring-2 focus:ring-blue-500 transition placeholder-slate-600">
                        </div>

                        <!-- Unit Price -->
                        <div>
                            <label class="block mb-1.5 text-xs font-bold text-slate-400 uppercase tracking-wider">Unit Price (Rs.)</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-500 text-sm font-semibold">Rs.</span>
                                <input type="number" step="0.01" name="price" placeholder="3500.00" 
                                       class="w-full bg-slate-800 border border-slate-700 rounded-xl p-3 pl-10 text-white outline-none focus:ring-2 focus:ring-blue-500 transition placeholder-slate-600" required>
                            </div>
                        </div>

                        <!-- Stock Quantity -->
                        <div>
                            <label class="block mb-1.5 text-xs font-bold text-slate-400 uppercase tracking-wider">Initial Stock Quantity</label>
                            <input type="number" name="quantity" placeholder="10" 
                                   class="w-full bg-slate-800 border border-slate-700 rounded-xl p-3 text-white outline-none focus:ring-2 focus:ring-blue-500 transition placeholder-slate-600" required>
                        </div>

                    </div>

                    <!-- Action Buttons -->
                    <div class="flex justify-end gap-4 border-t border-slate-800 pt-6 mt-6">
                        <a href="{{ route('inventory.index') }}" class="px-5 py-3 rounded-xl text-sm font-semibold text-slate-400 hover:text-white bg-slate-800/50 hover:bg-slate-800 transition no-underline">
                            Cancel
                        </a>
                        <button type="submit" class="bg-emerald-600 hover:bg-emerald-500 text-white font-bold px-6 py-3 rounded-xl text-sm shadow-lg transition duration-200 cursor-pointer flex items-center gap-2">
                            <i class="fa-solid fa-circle-check"></i> Save Item
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</x-app-layout>