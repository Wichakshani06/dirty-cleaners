<x-app-layout>
    <!-- Icon වලට විතරක් FontAwesome ලින්ක් එක (මේකෙන් Sidebar එක කැඩෙන්නේ නැහැ) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <div class="min-h-screen py-12 bg-slate-950 text-slate-100">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <!-- 1. Top Header Panel (ප්‍රධාන මාතෘකාව) -->
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center bg-slate-900 border border-slate-800 p-6 rounded-2xl shadow-lg gap-4">
                <div>
                    <h2 class="text-2xl font-extrabold text-white flex items-center gap-2">
                        <i class="fa-solid fa-user-gear text-blue-500"></i> Technicians Management
                    </h2>
                    <p class="text-sm text-slate-400 mt-1">Manage all workshop technicians and monitor workforce performance.</p>
                </div>
                <a href="{{ route('technicians.create') }}" class="bg-blue-600 hover:bg-blue-500 text-white px-5 py-3 rounded-xl text-sm font-bold transition-all duration-200 shadow-lg no-underline flex items-center gap-2">
                    <i class="fa-solid fa-plus"></i> Add Technician
                </a>
            </div>

            <!-- 2. Live Data Analytics Mini Widgets (කුඩා කාඩ් පුවරු 3) -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- කාඩ් 1 -->
                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-xl flex items-center">
                    <div class="p-3.5 bg-blue-500/10 text-blue-400 rounded-xl mr-4">
                        <i class="fa-solid fa-users text-xl"></i>
                    </div>
                    <div>
                        <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Technicians</span>
                        <h3 class="text-2xl font-black text-white mt-1">{{ isset($technicians) ? $technicians->count() : 0 }}</h3>
                    </div>
                </div>
                <!-- කාඩ් 2 -->
                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-xl flex items-center">
                    <div class="p-3.5 bg-amber-500/10 text-amber-400 rounded-xl mr-4">
                        <i class="fa-solid fa-wrench text-xl"></i>
                    </div>
                    <div>
                        <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Specializations</span>
                        <h3 class="text-2xl font-black text-amber-400 mt-1">Active Staff</h3>
                    </div>
                </div>
                <!-- කාඩ් 3 -->
                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-xl flex items-center">
                    <div class="p-3.5 bg-emerald-500/10 text-emerald-400 rounded-xl mr-4">
                        <i class="fa-solid fa-circle-check text-xl"></i>
                    </div>
                    <div>
                        <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Availability Status</span>
                        <h3 class="text-2xl font-black text-emerald-400 mt-1">Ready</h3>
                    </div>
                </div>
            </div>

            <!-- 3. Main Table Card Section (ප්‍රධාන දත්ත වගුව) -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-2xl space-y-6">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <h3 class="text-lg font-bold text-white tracking-wide">Technician Directory</h3>
                    <input type="text" class="bg-slate-800 border border-slate-700 text-white rounded-xl px-4 py-2.5 text-sm w-full sm:w-72 outline-none focus:ring-2 focus:ring-blue-500 placeholder-slate-500 transition" placeholder="Search Technician...">
                </div>

                <div class="overflow-x-auto rounded-xl border border-slate-800">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-800/50 text-slate-400 uppercase text-xs font-semibold tracking-wider border-b border-slate-800">
                                <th class="p-4">Profile</th>
                                <th class="p-4">Name & ID</th>
                                <th class="p-4">Email Address</th>
                                <th class="p-4">Contact No</th>
                                <th class="p-4">Specialization</th>
                                <th class="p-4">Status</th>
                                <th class="p-4 text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800 text-sm">
                            @if(isset($technicians) && $technicians->count() > 0)
                                @foreach($technicians as $tech)
                                    <tr class="text-slate-300 hover:bg-slate-800/30 transition-colors">
                                        
                                        <!-- Profile Photo (පින්තූරය පෙනෙන කොටස) -->
                                        <td class="p-4">
                                            @if($tech->profile_photo)
                                                <img src="{{ asset('storage/' . $tech->profile_photo) }}" alt="Avatar" class="rounded-full border-2 border-slate-700 w-11 h-11 object-cover shadow">
                                            @else
                                                <img src="https://ui-avatars.com/api/?name={{ urlencode($tech->name) }}&background=1e3a8a&color=fff&size=45" alt="Avatar" class="rounded-full w-11 h-11 shadow">
                                            @endif
                                        </td>
                                        
                                        <!-- Name & ID -->
                                        <td class="p-4">
                                            <div class="font-bold text-white text-base">{{ $tech->name }}</div>
                                            <span class="text-blue-400 font-mono text-xs">TECH-00{{ $tech->technician_id }}</span>
                                        </td>
                                        
                                        <!-- Email -->
                                        <td class="p-4 text-slate-400 font-medium">{{ $tech->email }}</td>
                                        
                                        <!-- Contact -->
                                        <td class="p-4 text-slate-300 font-semibold">{{ $tech->contact }}</td>
                                        
                                        <!-- Specialization Badge (ලස්සන පාට නිල් බැජ් එකක්) -->
                                        <td class="p-4">
                                            <span class="bg-blue-500/10 text-blue-400 border border-blue-500/20 px-3 py-1 rounded-lg text-xs font-bold tracking-wide">
                                                {{ $tech->specialization }}
                                            </span>
                                        </td>

                                        <!-- Status Badge (ලස්සන පාට කොළ බැජ් එකක්) -->
                                        <td class="p-4">
                                            <span class="bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 px-3 py-1 rounded-lg text-xs font-bold tracking-wide inline-flex items-center gap-1.5">
                                                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span> Available
                                            </span>
                                        </td>
                                        
                                        <!-- Action Buttons (Modern Icons) -->
                                        <td class="p-4 text-center">
                                            <div class="flex items-center justify-center gap-3">
                                                <a href="{{ route('technicians.show', $tech->technician_id) }}" class="text-slate-400 hover:text-blue-400 transition text-lg" title="View Profile">
                                                    <i class="fa-solid fa-eye"></i>
                                                </a>

                                                <a href="{{ route('technicians.edit', $tech->technician_id) }}" class="text-slate-400 hover:text-amber-400 transition text-lg" title="Edit Details">
                                                    <i class="fa-solid fa-pen"></i>
                                                </a>

                                                <form action="{{ route('technicians.destroy', $tech->technician_id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this technician?');" class="inline">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="text-slate-400 hover:text-red-400 transition text-lg cursor-pointer" title="Delete">
                                                        <i class="fa-solid fa-trash-can"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <!-- ඩේටා නැතිවිට පෙන්වන පිරිසිදු කොටස -->
                                <tr>
                                    <td colspan="7" class="text-center py-12 text-slate-500 font-medium">
                                        <div class="flex flex-col items-center justify-center space-y-2">
                                            <i class="fa-solidxl fa-users-slash text-slate-700 text-3xl"></i>
                                            <span>No Technicians Registered Yet.</span>
                                        </div>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>