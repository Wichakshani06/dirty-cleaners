<x-app-layout>
    <!-- Font Awesome සහ Inter Font සම්බන්ධ කිරීම -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <div class="p-6 min-h-screen bg-slate-900 text-white font-['Inter']">

        <!-- TOP HEADER SECTION -->
        <div class="flex justify-between items-center border-b border-slate-800 pb-4 mb-6">
            <div>
                <h2 class="text-2xl font-bold flex items-center gap-2 text-white">
                    <i class="fa-solid fa-car text-emerald-500"></i> Vehicle Management
                </h2>
                <p class="text-xs text-slate-400 mt-0.5">Manage registered customer vehicles, models, and ownership details.</p>
            </div>
            
            <!-- Add Vehicle Button -->
            <a href="/vehicles/create" class="bg-amber-500 hover:bg-amber-600 text-slate-950 px-4 py-2 rounded-xl text-xs font-bold transition-all shadow-lg shadow-amber-500/10 flex items-center gap-1.5">
                <i class="fa-solid fa-plus"></i> Add Vehicle
            </a>
        </div>

        <!-- VEHICLES TABLE CARD -->
        <div class="bg-slate-950/40 border border-slate-800 rounded-3xl p-5">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="border-b border-slate-800 text-slate-400">
                            <th class="pb-3 px-4 font-semibold w-12">#</th>
                            <th class="pb-3 px-4 font-semibold">Vehicle Number</th>
                            <th class="pb-3 px-4 font-semibold">Make</th>
                            <th class="pb-3 px-4 font-semibold">Model</th>
                            <th class="pb-3 px-4 font-semibold">Year</th>
                            <th class="pb-3 px-4 font-semibold">Color</th>
                            <th class="pb-3 px-4 font-semibold">Owner</th>
                            <th class="pb-3 px-4 font-semibold text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/40">
                        <!-- 🔄 Database එකෙන් එන වාහන ලැයිස්තුව ලූප් එකක් මඟින් පෙන්වීම -->
                        @forelse($vehicles as $key => $vehicle)
                            <tr class="text-slate-300 hover:bg-slate-800/30 transition-all">
                                <!-- අනුකූල අංකය -->
                                <td class="py-3.5 px-4 text-slate-500 font-mono">{{ $key + 1 }}</td>
                                
                                <!-- වාහන අංකය -->
                                <td class="py-3.5 px-4 font-mono font-bold text-emerald-400 tracking-wide">
                                    {{ $vehicle->vehicle_number }}
                                </td>
                                
                                <!-- නිෂ්පාදකයා (Make) -->
                                <td class="py-3.5 px-4 font-medium">{{ $vehicle->make }}</td>
                                
                                <!-- මොඩලය (Model) -->
                                <td class="py-3.5 px-4 text-slate-400">{{ $vehicle->model }}</td>
                                
                                <!-- වර්ෂය (Year) -->
                                <td class="py-3.5 px-4 font-mono text-slate-400">{{ $vehicle->year }}</td>
                                
                                <!-- වර්ණය (Color) - කිසිදු Syntax Error එකක් නොඑන පිරිසිදු Tailwind ක්‍රමය -->
                                <td class="py-3.5 px-4">
                                    <span class="px-2.5 py-1 text-[10px] font-bold rounded-md bg-slate-800 border border-slate-700/60 text-slate-300 capitalize">
                                        {{ $vehicle->color }}
                                    </span>
                                </td>
                                
                                <!-- අයිතිකරු (Owner) -->
                                <td class="py-3.5 px-4 text-slate-200">
                                    {{ $vehicle->user->name ?? $vehicle->customer_name ?? 'Walk-in Customer' }}
                                </td>
                                
                                <!-- ක්‍රියාකාරකම් (Actions) -->
                                <td class="py-3.5 px-4 text-right space-x-2">
                                    <a href="/vehicles/{{ $vehicle->id }}/edit" class="text-blue-500 hover:text-blue-400 transition-all text-sm mr-2" title="Edit">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    
                                    <form action="/vehicles/{{ $vehicle->id }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this vehicle?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-rose-500 hover:text-rose-400 transition-all text-sm" title="Delete">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <!-- සිස්ටම් එකේ දැනට වාහන එකක්වත් නැත්නම් පෙන්වන ලස්සන මැසේජ් එක -->
                            <tr>
                                <td colspan="8" class="text-center text-xs text-slate-500 py-12">
                                    <div class="w-12 h-12 bg-slate-800 text-slate-600 rounded-full flex items-center justify-center text-xl mx-auto mb-3">
                                        <i class="fa-solid fa-car-rear"></i>
                                    </div>
                                    <p class="font-semibold text-slate-400">No vehicles registered yet.</p>
                                    <p class="text-[11px] text-slate-600 mt-0.5">Click the '+ Add Vehicle' button above to start registering vehicles.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-app-layout>