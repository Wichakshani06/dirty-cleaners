<x-app-layout>
    <!-- Icon වලට විතරක් FontAwesome (Sidebar එකට බලපෑමක් නැත) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <div class="min-h-screen py-12 bg-slate-950 text-slate-100">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- 1. Top Header Component -->
            <div class="flex justify-between items-center bg-slate-900 border border-slate-800 p-6 rounded-2xl shadow-lg">
                <div>
                    <h2 class="text-xl font-bold text-white flex items-center gap-2">
                        <i class="fa-solid fa-user-plus text-blue-500"></i> Register New Expert
                    </h2>
                    <p class="text-xs text-slate-400 mt-1">Add a new technician to your workshop roster.</p>
                </div>
                <a href="{{ route('technicians.index') }}" class="text-xs bg-slate-800 hover:bg-slate-700 text-slate-300 px-3 py-2 rounded-xl border border-slate-700 transition no-underline flex items-center gap-1.5">
                    <i class="fa-solid fa-arrow-left"></i> Back to Roster
                </a>
            </div>

            <!-- 2. Colorful Modern Form Layout -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-8 shadow-2xl">
                <form action="{{ route('technicians.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <!-- Grid එකක් දාලා Inputs ටික ලස්සනට පෙළගැස්වීම -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        
                        <!-- Full Name -->
                        <div class="md:col-span-2">
                            <label class="block mb-1.5 text-xs font-bold text-slate-400 uppercase tracking-wider">Full Name</label>
                            <input type="text" name="name" placeholder="e.g., Sunil Perera" 
                                   class="w-full bg-slate-800 border border-slate-700 rounded-xl p-3 text-white outline-none focus:ring-2 focus:ring-blue-500 transition placeholder-slate-600" required>
                        </div>

                        <!-- Contact Number -->
                        <div>
                            <label class="block mb-1.5 text-xs font-bold text-slate-400 uppercase tracking-wider">Contact Number</label>
                            <input type="text" name="contact" placeholder="e.g., 0771234567" 
                                   class="w-full bg-slate-800 border border-slate-700 rounded-xl p-3 text-white outline-none focus:ring-2 focus:ring-blue-500 transition placeholder-slate-600" required>
                        </div>

                        <!-- Email Address -->
                        <div>
                            <label class="block mb-1.5 text-xs font-bold text-slate-400 uppercase tracking-wider">Email Address</label>
                            <input type="email" name="email" placeholder="e.g., sunil@dirtycleaners.com" 
                                   class="w-full bg-slate-800 border border-slate-700 rounded-xl p-3 text-white outline-none focus:ring-2 focus:ring-blue-500 transition placeholder-slate-600" required>
                        </div>

                        <!-- Expertise / Specialization -->
                        <div>
                            <label class="block mb-1.5 text-xs font-bold text-slate-400 uppercase tracking-wider">Expertise / Specialization</label>
                            <select name="specialization" class="w-full bg-slate-800 border border-slate-700 rounded-xl p-3 text-white outline-none focus:ring-2 focus:ring-blue-500 transition cursor-pointer" required>
                                <option value="">-- Select Skill --</option>
                                <option value="Auto Electrician">Auto Electrician</option>
                                <option value="Hybrid Expert">Hybrid Expert</option>
                                <option value="Mechanical Engineer">Mechanical Engineer</option>
                                <option value="Detailing Specialist">Detailing Specialist</option>
                                <option value="Tire & Alignment Tech">Tire & Alignment Tech</option>
                            </select>
                        </div>

                        <!-- Profile Picture Attachment -->
                        <div>
                            <label class="block mb-1.5 text-xs font-bold text-slate-400 uppercase tracking-wider">Profile Picture (Photo Attachment)</label>
                            <div class="flex items-center justify-center w-full">
                                <label class="flex flex-col items-center justify-center w-full h-12 bg-slate-800 border border-slate-700 hover:bg-slate-750 rounded-xl cursor-pointer transition px-4">
                                    <div class="flex items-center space-x-2 text-slate-400">
                                        <i class="fa-solid fa-cloud-arrow-up text-sm"></i>
                                        <span class="text-xs font-semibold">Choose image file...</span>
                                    </div>
                                    <input type="file" name="profile_photo" class="hidden" accept="image/*" />
                                </label>
                            </div>
                            <span class="text-[10px] text-slate-500 mt-1 block">Supports JPG, PNG formats up to 5MB.</span>
                        </div>

                    </div>

                    <!-- Action Buttons -->
                    <div class="flex justify-end gap-4 border-t border-slate-800 pt-6 mt-6">
                        <a href="{{ route('technicians.index') }}" class="px-5 py-3 rounded-xl text-sm font-semibold text-slate-400 hover:text-white bg-slate-800/50 hover:bg-slate-800 transition no-underline">
                            Cancel
                        </a>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white font-bold px-6 py-3 rounded-xl text-sm shadow-lg transition duration-200 cursor-pointer flex items-center gap-2">
                            <i class="fa-solid fa-circle-check"></i> Register Crew
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</x-app-layout>