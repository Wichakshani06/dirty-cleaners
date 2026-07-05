<x-app-layout>
    <!-- Icon වලට විතරක් FontAwesome ලින්ක් එක -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <div class="min-h-screen py-12 bg-slate-950 text-slate-100">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- 1. Top Header Component -->
            <div class="flex justify-between items-center bg-slate-900 border border-slate-800 p-6 rounded-2xl shadow-lg">
                <div>
                    <h2 class="text-xl font-bold text-white flex items-center gap-2">
                        <i class="fa-solid fa-id-card text-blue-500"></i> Technician Profile
                    </h2>
                    <p class="text-xs text-slate-400 mt-1">Detailed breakdown of the expert's workshop profile.</p>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('technicians.index') }}" class="text-xs bg-slate-800 hover:bg-slate-700 text-slate-300 px-4 py-2.5 rounded-xl border border-slate-700 transition no-underline flex items-center gap-1.5">
                        <i class="fa-solid fa-arrow-left"></i> Roster
                    </a>
                    <a href="{{ route('technicians.edit', $technician->technician_id) }}" class="text-xs bg-blue-600 hover:bg-blue-500 text-white px-4 py-2.5 rounded-xl font-semibold transition no-underline flex items-center gap-1.5">
                        <i class="fa-solid fa-pen"></i> Edit Details
                    </a>
                </div>
            </div>

            <!-- 2. Premium Profile Card Layout -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl shadow-2xl p-8">
                <div class="flex flex-col md:flex-row gap-8 items-center md:items-start">
                    
                    <!-- වම් පැත්ත: Profile Photo Column -->
                    <div class="flex flex-col items-center space-y-3">
                        <div class="relative">
                            @if($technician->profile_photo)
                                <img src="{{ asset('storage/' . $technician->profile_photo) }}" alt="Avatar" class="w-48 h-48 rounded-2xl object-cover border-4 border-slate-800 shadow-xl">
                            @else
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($technician->name) }}&background=1e3a8a&color=fff&size=200" alt="Avatar" class="w-48 h-48 rounded-2xl object-cover border-4 border-slate-800 shadow-xl">
                            @endif
                            <span class="absolute bottom-3 right-3 flex h-4 w-4">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-4 w-4 bg-emerald-500 border-2 border-slate-900"></span>
                            </span>
                        </div>
                        <span class="bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 px-3 py-1 rounded-full text-xs font-bold tracking-wide">
                            Active Status
                        </span>
                    </div>

                    <!-- දකුණු පැත්ත: Detailed Information Sheet -->
                    <div class="flex-1 w-full space-y-6">
                        <div>
                            <h1 class="text-3xl font-extrabold text-white tracking-tight">{{ $technician->name }}</h1>
                            <p class="text-sm font-mono text-blue-400 mt-1">System Reference ID: TECH-00{{ $technician->technician_id }}</p>
                        </div>

                        <hr class="border-slate-800">

                        <!-- Information Grid -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            
                            <!-- Email -->
                            <div class="bg-slate-800/40 border border-slate-800 p-4 rounded-xl flex items-center space-x-4">
                                <div class="p-3 bg-blue-500/10 text-blue-400 rounded-xl">
                                    <i class="fa-solid fa-envelope text-lg"></i>
                                </div>
                                <div>
                                    <span class="block text-[10px] uppercase font-bold tracking-wider text-slate-500">Email Address</span>
                                    <span class="text-sm text-slate-200 font-medium break-all">{{ $technician->email }}</span>
                                </div>
                            </div>

                            <!-- Contact -->
                            <div class="bg-slate-800/40 border border-slate-800 p-4 rounded-xl flex items-center space-x-4">
                                <div class="p-3 bg-emerald-500/10 text-emerald-400 rounded-xl">
                                    <i class="fa-solid fa-phone text-lg"></i>
                                </div>
                                <div>
                                    <span class="block text-[10px] uppercase font-bold tracking-wider text-slate-500">Mobile Contact</span>
                                    <span class="text-sm text-slate-200 font-semibold">{{ $technician->contact }}</span>
                                </div>
                            </div>

                            <!-- Specialization -->
                            <div class="bg-slate-800/40 border border-slate-800 p-4 rounded-xl flex items-center space-x-4 sm:col-span-2">
                                <div class="p-3 bg-amber-500/10 text-amber-400 rounded-xl">
                                    <i class="fa-solid fa-briefcase text-lg"></i>
                                </div>
                                <div>
                                    <span class="block text-[10px] uppercase font-bold tracking-wider text-slate-500">Expertise / Core Specialization</span>
                                    <span class="text-base text-amber-400 font-bold tracking-wide">{{ $technician->specialization }}</span>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>