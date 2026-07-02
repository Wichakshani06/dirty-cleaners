<x-app-layout>
    <!-- FontAwesome & Inter Font Link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Inter', sans-serif; transition: background-color 0.3s, color 0.3s; }
        [x-cloak] { display: none !important; }
        
        /* Dynamic Theme Control Classes */
        .theme-dark { background-color: #020617 !important; color: #f1f5f9 !important; }
        .theme-light { background-color: #f8fafc !important; color: #0f172a !important; }
        
        .card-dark { background-color: #0f172a !important; border-color: #1e293b !important; }
        .card-light { background-color: #ffffff !important; border-color: #e2e8f0 !important; box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.05); }
        
        .input-dark { background-color: #020617 !important; border-color: #1e293b !important; color: #ffffff !important; }
        .input-dark option { background-color: #0f172a !important; color: #ffffff !important; }
        
        .input-light { background-color: #ffffff !important; border-color: #cbd5e1 !important; color: #0f172a !important; }
        .input-light option { background-color: #ffffff !important; color: #0f172a !important; }
    </style>

    <!-- Main Container with Alpine.js -->
    <div class="p-6 min-h-screen transition-all duration-300 mx-auto space-y-6" 
         :class="darkMode ? 'theme-dark' : 'theme-light'"
         x-data="{ 
            activeTab: 'notification', 
            showRateModal: false, 
            copied: false,
            shareUrl: window.location.origin,
            
            // 💡 Rating වලට අදාළ States
            rating: 0,
            hoverRating: 0,
            isSubmittingRating: false,
            
            notifications: {{ $user->notifications ?? 1 ? 'true' : 'false' }},
            darkMode: {{ ($user->theme ?? 'dark') === 'dark' ? 'true' : 'false' }},
            currentLang: 'en',
            photoDeleted: false,

            async updatePreference(type, value) {
                try {
                    let response = await fetch('{{ route('settings.preferences.update') }}', {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ [type]: value })
                    });
                    if (!response.ok) alert('Failed to save preference.');
                } catch (error) {
                    console.error('Error:', error);
                }
            },

            // 💡 Rating එක Backend එකට Submit කරන Function එක
            async submitRating() {
                if (this.rating === 0) {
                    alert('Please select at least 1 star.');
                    return;
                }
                this.isSubmittingRating = true;
                try {
                    // සටහන: ඔබේ backend route එක මෙතැනට දාන්න (උදා: settings.rate)
                    let response = await fetch('/settings/rate', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ rating: this.rating })
                    });
                    
                    if (response.ok) {
                        alert('Thank you for your rating!');
                        this.showRateModal = false;
                    } else {
                        alert('Failed to submit rating.');
                    }
                } catch (error) {
                    console.error('Error:', error);
                } finally {
                    this.isSubmittingRating = false;
                }
            },

            shareApp() {
                if (navigator.share) {
                    navigator.share({
                        title: 'Dirty Cleaners Auto Care',
                        text: 'Check out our Workspace App!',
                        url: this.shareUrl
                    }).catch((error) => console.log('Error sharing', error));
                } else {
                    navigator.clipboard.writeText(this.shareUrl);
                    alert('Share link copied to clipboard!');
                }
            }
         }">
        
        <!-- TOP HEADER PANEL -->
        <div class="flex justify-between items-center border-b pb-4" :class="darkMode ? 'border-slate-800' : 'border-slate-200'">
            <div>
                <h2 class="text-2xl font-bold tracking-tight flex items-center gap-2" :class="darkMode ? 'text-white' : 'text-slate-900'">
                    <i class="fa-solid fa-sliders text-blue-500"></i> Workspace Settings
                </h2>
                <p class="text-xs mt-0.5" :class="darkMode ? 'text-slate-400' : 'text-slate-500'">Configure preferences, profile, language and app support solutions.</p>
            </div>
            <span class="text-xs font-semibold bg-blue-500/10 text-blue-500 border border-blue-500/20 px-3 py-1 rounded-full">v1.0.6</span>
        </div>

        <!-- LAYOUT GRID -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 items-start">
            
            <!-- LEFT NAVIGATION BAR -->
            <div class="rounded-3xl p-3 space-y-1" :class="darkMode ? 'card-dark border' : 'card-light border'">
                <p class="text-[10px] font-bold uppercase tracking-widest px-3 pt-2 pb-1" :class="darkMode ? 'text-slate-500' : 'text-slate-400'">General Preferences</p>
                
                <button @click="activeTab = 'notification'" 
                    :class="activeTab === 'notification' ? (darkMode ? 'bg-slate-800 text-white font-semibold' : 'bg-slate-100 text-slate-900 font-semibold') : (darkMode ? 'text-slate-400 hover:bg-slate-800/40' : 'text-slate-600 hover:bg-slate-50')" 
                    class="w-full flex items-center justify-between px-4 py-3 rounded-2xl text-xs transition-all cursor-pointer">
                    <div class="flex items-center gap-3">
                        <i class="fa-regular fa-bell text-sm w-4 text-center text-blue-500"></i> Notification & Theme
                    </div>
                    <i class="fa-solid fa-chevron-right text-[10px] opacity-40"></i>
                </button>

                <button @click="activeTab = 'profile'" 
                    :class="activeTab === 'profile' ? (darkMode ? 'bg-slate-800 text-white font-semibold' : 'bg-slate-100 text-slate-900 font-semibold') : (darkMode ? 'text-slate-400 hover:bg-slate-800/40' : 'text-slate-600 hover:bg-slate-50')" 
                    class="w-full flex items-center justify-between px-4 py-3 rounded-2xl text-xs transition-all cursor-pointer">
                    <div class="flex items-center gap-3">
                        <i class="fa-regular fa-user text-sm w-4 text-center text-purple-500"></i> My Profile
                    </div>
                    <i class="fa-solid fa-chevron-right text-[10px] opacity-40"></i>
                </button>

                <div class="h-px my-2 mx-2" :class="darkMode ? 'bg-slate-800' : 'bg-slate-200'"></div>
                <p class="text-[10px] font-bold uppercase tracking-widest px-3 pb-1" :class="darkMode ? 'text-slate-500' : 'text-slate-400'">Interactions & App</p>

                <!-- 💡 Rate App එක ක්ලික් කළ විට Modal එක Open වන ලෙස සකසා ඇත -->
                <button @click="showRateModal = true" class="w-full flex items-center justify-between px-4 py-3 rounded-2xl text-xs cursor-pointer transition-all" :class="darkMode ? 'text-slate-400 hover:bg-slate-800/40' : 'text-slate-600 hover:bg-slate-50'">
                    <div class="flex items-center gap-3"><i class="fa-regular fa-star text-sm w-4 text-center text-amber-500"></i> Rate App</div>
                    <i class="fa-solid fa-arrow-up-right-from-square text-[9px] opacity-40"></i>
                </button>

                <button @click="shareApp()" class="w-full flex items-center justify-between px-4 py-3 rounded-2xl text-xs cursor-pointer transition-all" :class="darkMode ? 'text-slate-400 hover:bg-slate-800/40' : 'text-slate-600 hover:bg-slate-50'">
                    <div class="flex items-center gap-3"><i class="fa-solid fa-share-nodes text-sm w-4 text-center text-teal-500"></i> Share App</div>
                    <i class="fa-solid fa-arrow-up-right-from-square text-[9px] opacity-40"></i>
                </button>

                <div class="h-px my-2 mx-2" :class="darkMode ? 'bg-slate-800' : 'bg-slate-200'"></div>
                <p class="text-[10px] font-bold uppercase tracking-widest px-3 pb-1" :class="darkMode ? 'text-slate-500' : 'text-slate-400'">Support & Info</p>

                <button @click="activeTab = 'about'" 
                    :class="activeTab === 'about' ? (darkMode ? 'bg-slate-800 text-white font-semibold' : 'bg-slate-100 text-slate-900 font-semibold') : (darkMode ? 'text-slate-400 hover:bg-slate-800/40' : 'text-slate-600 hover:bg-slate-50')" 
                    class="w-full flex items-center justify-between px-4 py-3 rounded-2xl text-xs transition-all cursor-pointer">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-circle-info text-sm w-4 text-center text-emerald-500"></i> About & Contact
                    </div>
                    <i class="fa-solid fa-chevron-right text-[10px] opacity-40"></i>
                </button>
            </div>

            <!-- RIGHT CONTENT VIEW PANEL -->
            <div class="md:col-span-3 rounded-3xl p-6 min-h-[420px]" :class="darkMode ? 'card-dark border' : 'card-light border'">
                
                <!-- TAB 1: NOTIFICATION, THEME & LANGUAGE -->
                <div x-show="activeTab === 'notification'" class="space-y-5 w-full" x-transition>
                    <h3 class="text-base font-bold border-b pb-2 mb-2" :class="darkMode ? 'text-white border-slate-800' : 'text-slate-900 border-slate-200'">App Preferences</h3>
                    
                    <div class="space-y-3">
                        <div class="border rounded-2xl p-4 flex items-center justify-between transition-all" :class="darkMode ? 'bg-slate-950/40 border-slate-800/60' : 'bg-slate-50 border-slate-200'">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 bg-blue-500/10 text-blue-500 rounded-xl flex items-center justify-center"><i class="fa-regular fa-bell text-sm"></i></div>
                                <div>
                                    <span class="text-xs font-semibold block" :class="darkMode ? 'text-white' : 'text-slate-900'">Automated Mail Alerts</span>
                                    <span class="text-[10px] block mt-0.5" :class="darkMode ? 'text-slate-400' : 'text-slate-500'">Send immediate booking receipts & bills to customers via Email</span>
                                </div>
                            </div>
                            <button type="button" @click="notifications = !notifications; updatePreference('notifications', notifications)" :class="notifications ? 'bg-blue-600' : 'bg-slate-400'" class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 focus:outline-none">
                                <span :class="notifications ? 'translate-x-5' : 'translate-x-0'" class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow transition duration-200"></span>
                            </button>
                        </div>

                        <div class="border rounded-2xl p-4 flex items-center justify-between transition-all" :class="darkMode ? 'bg-slate-950/40 border-slate-800/60' : 'bg-slate-50 border-slate-200'">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 bg-purple-500/10 text-purple-500 rounded-xl flex items-center justify-center"><i class="fa-regular fa-moon text-sm"></i></div>
                                <div>
                                    <span class="text-xs font-semibold block" :class="darkMode ? 'text-white' : 'text-slate-900'">Dark Interface Mode</span>
                                    <span class="text-[10px] block mt-0.5" :class="darkMode ? 'text-slate-400' : 'text-slate-500'">Switch between Dark High-Performance View and Light View</span>
                                </div>
                            </div>
                            <button type="button" @click="darkMode = !darkMode; updatePreference('theme', darkMode ? 'dark' : 'light')" :class="darkMode ? 'bg-purple-600' : 'bg-slate-400'" class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 focus:outline-none">
                                <span :class="darkMode ? 'translate-x-5' : 'translate-x-0'" class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow transition duration-200"></span>
                            </button>
                        </div>

                        <div class="border rounded-2xl p-4 flex items-center justify-between transition-all" :class="darkMode ? 'bg-slate-950/40 border-slate-800/60' : 'bg-slate-50 border-slate-200'">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 bg-teal-500/10 text-teal-500 rounded-xl flex items-center justify-center"><i class="fa-solid fa-language text-sm"></i></div>
                                <div>
                                    <span class="text-xs font-semibold block" :class="darkMode ? 'text-white' : 'text-slate-900'">System Language</span>
                                    <span class="text-[10px] block mt-0.5" :class="darkMode ? 'text-slate-400' : 'text-slate-500'">Select your preferred language for the system interface</span>
                                </div>
                            </div>
                            <select x-model="currentLang" @change="updatePreference('language', currentLang)" class="text-xs rounded-xl p-2 outline-none border focus:border-blue-500 transition-all cursor-pointer" :class="darkMode ? 'input-dark' : 'input-light'">
                                <option value="en">English (US)</option>
                                <option value="si">සිංහල (Sinhala)</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- TAB 2: MY PROFILE SETTINGS -->
                <div x-show="activeTab === 'profile'" class="space-y-6 w-full" x-cloak x-transition>
                    <div class="border-b pb-3" :class="darkMode ? 'border-slate-800' : 'border-slate-200'">
                        <h3 class="text-sm font-bold tracking-wide" :class="darkMode ? 'text-white' : 'text-slate-900'">My Profile Settings</h3>
                        <p class="text-[11px] mt-0.5" :class="darkMode ? 'text-slate-400' : 'text-slate-500'">Manage your public profile, avatar identity, and registered workspace credentials.</p>
                    </div>
                    
                    <form action="{{ route('settings.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                        @csrf
                        @method('PUT')

                        <input type="hidden" name="delete_photo" :value="photoDeleted ? '1' : '0'">

                        <div class="p-4 rounded-2xl border flex flex-col sm:flex-row items-center gap-4 transition-all duration-300" 
                             :class="darkMode ? 'bg-slate-950/40 border-slate-800/80' : 'bg-slate-50 border-slate-200/80'">
                            
                            <!-- Avatar Frame -->
                            <div class="relative group w-16 h-16 rounded-xl overflow-hidden ring-4 ring-blue-500/10 border flex-shrink-0"
                                 :class="darkMode ? 'border-slate-800 bg-slate-900' : 'border-white bg-slate-200'">
                                
                                <template x-if="!photoDeleted && '{{ isset($user->profile_photo_path) }}'">
                                    <img src="{{ asset('storage/' . $user->profile_photo_path) }}" class="w-full h-full object-cover">
                                </template>
                                <template x-if="photoDeleted || !'{{ isset($user->profile_photo_path) }}'">
                                    <div class="w-full h-full bg-gradient-to-tr from-blue-600 to-indigo-600 text-white flex items-center justify-center font-bold text-xl shadow-inner">
                                        {{ strtoupper(substr($user->name ?? 'W', 0, 1)) }}
                                    </div>
                                </template>

                                <!-- Modern Hover Blur Overlay Buttons -->
                                <label class="absolute inset-0 bg-black/50 text-white flex flex-col items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-200 cursor-pointer backdrop-blur-[2px]">
                                    <i class="fa-solid fa-camera text-xs"></i>
                                    <span class="text-[8px] font-bold mt-0.5 uppercase tracking-wider">Change</span>
                                    <input type="file" name="profile_photo" class="hidden" accept="image/*" @change="photoDeleted = false; this.form.submit()">
                                </label>
                            </div>

                            <!-- Avatar Text Content & Delete Button -->
                            <div class="text-center sm:text-left space-y-1 flex-1">
                                <div class="flex flex-col sm:flex-row sm:items-center gap-2">
                                    <span class="text-xs font-bold" :class="darkMode ? 'text-slate-200' : 'text-slate-800'">Profile Avatar</span>
                                    
                                    @if(isset($user->profile_photo_path))
                                    <button type="button" x-show="!photoDeleted" @click="photoDeleted = true" class="text-[10px] text-red-500 hover:text-red-600 font-semibold flex items-center gap-1 justify-center sm:justify-start transition-all cursor-pointer">
                                        <i class="fa-regular fa-trash-can"></i> Delete Photo
                                    </button>
                                    @endif
                                </div>
                                <p class="text-[10px] leading-normal" :class="darkMode ? 'text-slate-400' : 'text-slate-500'">
                                    Upload a high-resolution square image (JPG, PNG). This image represents your identity across workshop tasks.
                                </p>
                            </div>
                        </div>

                        <!-- Input Fields with Grid & Dynamic Colors -->
                        <div class="space-y-4">
                            <div class="space-y-1">
                                <label class="block text-[11px] font-semibold flex items-center gap-1.5" :class="darkMode ? 'text-slate-300' : 'text-slate-600'">
                                    <i class="fa-regular fa-id-card text-blue-500 text-xs"></i> Full Name
                                </label>
                                <input type="text" name="name" value="{{ $user->name ?? '' }}" 
                                       class="w-full px-3.5 py-2 rounded-xl text-xs font-medium outline-none transition-all focus:border-blue-500 focus:ring-2 focus:ring-blue-500/10 border" 
                                       :class="darkMode ? 'input-dark' : 'input-light'" required>
                            </div>

                            <div class="space-y-1">
                                <label class="block text-[11px] font-semibold flex items-center gap-1.5" :class="darkMode ? 'text-slate-300' : 'text-slate-600'">
                                    <i class="fa-regular fa-envelope text-purple-500 text-xs"></i> Email Address
                                </label>
                                <input type="email" name="email" value="{{ $user->email ?? '' }}" 
                                       class="w-full px-3.5 py-2 rounded-xl text-xs font-medium outline-none transition-all focus:border-blue-500 focus:ring-2 focus:ring-blue-500/10 border" 
                                       :class="darkMode ? 'input-dark' : 'input-light'" required>
                            </div>
                        </div>

                        <!-- Professional Action Footer -->
                        <div class="flex justify-end pt-3 border-t" :class="darkMode ? 'border-slate-800/60' : 'border-slate-200/60'">
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 active:scale-[0.98] text-white px-4 py-2 rounded-xl text-xs font-semibold shadow-md shadow-blue-500/10 transition-all cursor-pointer flex items-center gap-1.5">
                                <i class="fa-regular fa-circle-check text-sm"></i> Save Account Changes
                            </button>
                        </div>
                    </form>
                </div>

                <!-- TAB 3: ABOUT & CONTACT -->
                <div x-show="activeTab === 'about'" class="space-y-4 w-full" x-cloak x-transition>
                    <h3 class="text-base font-bold border-b pb-2 mb-2" :class="darkMode ? 'text-white border-slate-800' : 'text-slate-900 border-slate-200'">About System & Contact</h3>
                    
                    <div class="space-y-3">
                        <div class="border rounded-2xl p-4 flex items-center gap-4" :class="darkMode ? 'bg-slate-950/40 border-slate-800/60' : 'bg-slate-50 border-slate-200'">
                            <div class="w-16 h-16 bg-slate-950 border border-slate-800 rounded-full flex items-center justify-center p-1 shadow-inner flex-shrink-0 overflow-hidden ring-2 ring-blue-500/20">
                                <img src="/images/logo.png" alt="Dirty Cleaners Logo" class="w-full h-full object-cover">
                            </div>
                            <div>
                                <h4 class="font-bold text-sm tracking-wide" :class="darkMode ? 'text-white' : 'text-slate-900'">Dirty Cleaners Auto Care</h4>
                                <p class="text-[10px] font-medium" :class="darkMode ? 'text-slate-400' : 'text-slate-500'">Automated Workshop Management Framework</p>
                                <p class="text-[9px] text-slate-500 mt-0.5">© 2026 All Rights Reserved.</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <a href="tel:0711111111" class="border rounded-2xl p-3.5 flex items-center justify-between transition-all group" :class="darkMode ? 'bg-slate-950/40 border-slate-800/60 hover:bg-slate-950/80' : 'bg-slate-50 border-slate-200 hover:bg-slate-100'">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 bg-emerald-500/10 text-emerald-500 rounded-lg flex items-center justify-center"><i class="fa-solid fa-phone text-xs"></i></div>
                                    <div>
                                        <span class="text-xs font-semibold block" :class="darkMode ? 'text-white' : 'text-slate-900'">Hotline Support</span>
                                        <span class="text-[10px]" :class="darkMode ? 'text-slate-400' : 'text-slate-500'">071 111 1111</span>
                                    </div>
                                </div>
                                <i class="fa-solid fa-chevron-right text-slate-400 group-hover:translate-x-1 transition-transform text-[10px]"></i>
                            </a>

                            <a href="mailto:support@dirtycleaners.com" class="border rounded-2xl p-3.5 flex items-center justify-between transition-all group" :class="darkMode ? 'bg-slate-950/40 border-slate-800/60 hover:bg-slate-950/80' : 'bg-slate-50 border-slate-200 hover:bg-slate-100'">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 bg-amber-500/10 text-amber-500 rounded-lg flex items-center justify-center"><i class="fa-solid fa-envelope text-xs"></i></div>
                                    <div>
                                        <span class="text-xs font-semibold block" :class="darkMode ? 'text-white' : 'text-slate-900'">Email Helpdesk</span>
                                        <span class="text-[10px]" :class="darkMode ? 'text-slate-400' : 'text-slate-500'">support@dirtycleaners.com</span>
                                    </div>
                                </div>
                                <i class="fa-solid fa-chevron-right text-slate-400 group-hover:translate-x-1 transition-transform text-[10px]"></i>
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- 💡 RATE APP MODAL POPUP AREA -->
        <div x-show="showRateModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm" x-cloak x-transition>
            <div @click.away="showRateModal = false" class="w-full max-w-sm rounded-3xl p-6 border transition-all" :class="darkMode ? 'card-dark text-white' : 'card-light text-slate-900'">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-sm font-bold flex items-center gap-2"><i class="fa-regular fa-star text-amber-500"></i> Rate Our System</h3>
                    <button @click="showRateModal = false" class="text-slate-400 hover:text-slate-500 text-xs cursor-pointer"><i class="fa-solid fa-xmark text-sm"></i></button>
                </div>
                <p class="text-[11px] mb-4 opacity-80">How would you rate your experience with Dirty Cleaners Auto Care Workspace?</p>
                
                <!-- Star Rating Selector -->
                <div class="flex justify-center gap-2 mb-6">
                    <template x-for="i in 5">
                        <button type="button" 
                                @click="rating = i" 
                                @mouseover="hoverRating = i" 
                                @mouseleave="hoverRating = 0" 
                                class="text-2xl transition-all duration-150 cursor-pointer focus:outline-none transform hover:scale-110">
                            <i :class="(hoverRating >= i || (!hoverRating && rating >= i)) ? 'fa-solid fa-star text-amber-500' : 'fa-regular fa-star text-slate-400'"></i>
                        </button>
                    </template>
                </div>

                <div class="flex justify-end gap-2 text-xs">
                    <button @click="showRateModal = false" class="px-3 py-2 rounded-xl font-medium border border-slate-300 hover:bg-slate-100 dark:border-slate-700 dark:hover:bg-slate-800 cursor-pointer">Cancel</button>
                    <button @click="submitRating()" :disabled="isSubmittingRating" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl transition-all cursor-pointer flex items-center gap-1.5 shadow-md shadow-blue-500/10">
                        <span x-show="!isSubmittingRating">Submit</span>
                        <span x-show="isSubmittingRating">Submitting...</span>
                    </button>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>