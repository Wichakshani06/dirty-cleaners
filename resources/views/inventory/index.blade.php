<x-app-layout>
    <!-- Icon වලට විතරක් FontAwesome (Sidebar එක කැඩෙන්නේ නැත) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <div class="min-h-screen py-12 bg-slate-950 text-slate-100">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <!-- 1. Top Header Panel -->
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center bg-slate-900 border border-slate-800 p-6 rounded-2xl shadow-lg gap-4">
                <div>
                    <h2 class="text-2xl font-extrabold text-white flex items-center gap-2">
                        <i class="fa-solid fa-boxes-stacked text-blue-500"></i> Inventory Management
                    </h2>
                    <p class="text-sm text-slate-400 mt-1">Monitor stock levels, manage warehouse products, and track supplies.</p>
                </div>
                <!-- Add Product Link -->
                <a href="{{ route('inventory.create') }}" class="bg-blue-600 hover:bg-blue-500 text-white px-5 py-3 rounded-xl text-sm font-bold transition shadow-lg no-underline flex items-center gap-2">
                    <i class="fa-solid fa-plus"></i> Add New Product
                </a>
            </div>

            <!-- 2. Main Content Card Section -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-8 shadow-2xl">
                
                @if(isset($products) && $products->count() > 0)
                    <!-- 💡 ප්‍රොඩක්ට්ස් තිබේ නම් පෙන්වන වගුව (Table) මෙතනට වැටේ -->
                    <div class="overflow-x-auto rounded-xl border border-slate-800">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-800/50 text-slate-400 uppercase text-xs font-semibold tracking-wider border-b border-slate-800">
                                    <th class="p-4">Item Name</th>
                                    <th class="p-4">SKU / Code</th>
                                    <th class="p-4">Stock Qty</th>
                                    <th class="p-4">Price</th>
                                    <th class="p-4 text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-800 text-sm text-slate-300">
                                @foreach($products as $product)
                                    <tr class="hover:bg-slate-800/30 transition-colors">
                                        <td class="p-4 font-bold text-white">{{ $product->name }}</td>
                                        <td class="p-4 font-mono text-slate-400">{{ $product->sku }}</td>
                                        <td class="p-4">
                                            <span class="px-2.5 py-1 rounded-lg text-xs font-bold {{ $product->quantity > 5 ? 'bg-emerald-500/10 text-emerald-400' : 'bg-red-500/10 text-red-400' }}">
                                                {{ $product->quantity }} pcs
                                            </span>
                                        </td>
                                        <td class="p-4 font-semibold">Rs. {{ number_format($product->price, 2) }}</td>
                                        <td class="p-4 text-center">
                                            <div class="flex items-center justify-center gap-3">
                                                <a href="{{ route('inventory.edit', $product->id) }}" class="text-slate-400 hover:text-amber-400 text-base"><i class="fa-solid fa-pen"></i></a>
                                                <form action="{{ route('inventory.destroy', $product->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure?');">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="text-slate-400 hover:text-red-400 cursor-pointer text-base"><i class="fa-solid fa-trash-can"></i></button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <!-- 📦 තාම බඩු නැතිනම් පෙනෙන පිරිසිදු Empty Layout එක -->
                    <div class="flex flex-col items-center justify-center py-16 text-center space-y-4">
                        <div class="p-5 bg-slate-800/50 text-slate-500 rounded-full border border-slate-800">
                            <i class="fa-solid fa-box-open text-4xl"></i>
                        </div>
                        <div>
                            <h4 class="text-lg font-bold text-white">No Products In Inventory</h4>
                            <p class="text-sm text-slate-500 max-w-sm mt-1">Click "Add New Product" to stock up your warehouse database.</p>
                        </div>
                    </div>
                @endif

            </div>

        </div>
    </div>
</x-app-layout>