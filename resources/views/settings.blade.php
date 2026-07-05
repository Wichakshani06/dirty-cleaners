<x-app-layout>
    <!-- FontAwesome & Fonts -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;900&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Inter', sans-serif; }
        [x-cloak] { display: none !important; }
        
        /* Pure Dark Mode Styles */
        .force-dark-mode { background-color: #0f172a !important; color: #ffffff !important; }
        .force-dark-mode .card-box { background-color: #1e293b !important; border-color: #334155 !important; }
        .force-dark-mode .pref-row { background-color: #0f172a !important; border-color: #334155 !important; }
        .force-dark-mode input, .force-dark-mode select { background-color: #0f172a !important; border-color: #334155 !important; color: #ffffff !important; }
        .force-dark-mode h2, .force-dark-mode h3, .force-dark-mode h4, .force-dark-mode p, .force-dark-mode span, .force-dark-mode label, .force-dark-mode button, .force-dark-mode select, .force-dark-mode div:not(.active-bg) {
            color: #ffffff !important;
        }
        .force-dark-mode .contact-item { border-color: #334155 !important; background-color: #0f172a !important; }

        /* Pure Light Mode Styles */
        .force-light-mode { background-color: #ffffff !important; color: #000000 !important; }
        .force-light-mode .card-box { background-color: #ffffff !important; border-color: #cbd5e1 !important; box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.05); }
        .force-light-mode .pref-row { background-color: #f8fafc !important; border-color: #cbd5e1 !important; }
        .force-light-mode input, .force-light-mode select { background-color: #ffffff !important; border-color: #94a3b8 !important; color: #000000 !important; }
        .force-light-mode h2, .force-light-mode h3, .force-light-mode h4, .force-light-mode p, .force-light-mode span, .force-light-mode label, .force-light-mode button:not(.active-btn), .force-light-mode select, .force-light-mode div:not(.active-bg) {
            color: #000000 !important;
        }
        .force-light-mode .contact-item { border-color: #cbd5e1 !important; background-color: #f8fafc !important; }

        /* Common layout rules */
        .pref-row { display: flex; align-items: center; justify-content: space-between; padding: 1rem; border-radius: 1rem; border-width: 1px; transition: all 0.2s; }
        
        /* Sidebar Active Button style */
        .active-btn { background-color: #2563eb !important; color: #ffffff !important; }
        .active-btn div, .active-btn i, .active-btn span { color: #ffffff !important; }
    </style>

    @php
        $user = auth()->user();
    @endphp

    <!-- Main Container -->
    <div class="p-6 min-h-screen mx-auto space-y-6 transition-colors duration-300" 
         :class="darkMode ? 'force-dark-mode' : 'force-light-mode'" 
         x-data="settingsForm()">
        
        <!-- HEADER -->
        <div class="flex justify-between items-center border-b border-slate-300 pb-4">
            <div>
                <h2 class="text-2xl font-black tracking-tight flex items-center gap-2">
                    <i class="fa-solid fa-sliders text-blue-600"></i>
                    <span x-text="translations[currentLang].title">Workspace Settings</span>
                </h2>
                <p class="text-xs mt-0.5 font-bold" x-text="translations[currentLang].subtitle">Configure preferences, profile, language and app support solutions.</p>
            </div>
            <span class="text-xs font-bold bg-blue-600 px-3 py-1 rounded-full text-white">v1.0.6</span>
        </div>

        <!-- LAYOUT GRID -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 items-start">
            
            <!-- LEFT NAVIGATION BAR -->
            <div class="rounded-3xl p-3 space-y-1 border card-box">
                <p class="text-[10px] font-black uppercase tracking-widest px-3 pt-2 pb-1" x-text="translations[currentLang].generalPref">General Preferences</p>
                
                <button @click="activeTab = 'notification'" :class="activeTab === 'notification' ? 'active-btn' : ''" class="w-full flex items-center justify-between px-4 py-3 rounded-2xl text-xs font-bold transition-all cursor-pointer border-0 bg-transparent text-left">
                    <div class="flex items-center gap-3"><i class="fa-regular fa-bell text-sm w-4 text-center text-blue-600"></i> <span x-text="translations[currentLang].tabNotify">Notification & Theme</span></div>
                    <i class="fa-solid fa-chevron-right text-[10px]"></i>
                </button>

                <button @click="activeTab = 'profile'" :class="activeTab === 'profile' ? 'active-btn' : ''" class="w-full flex items-center justify-between px-4 py-3 rounded-2xl text-xs font-bold transition-all cursor-pointer border-0 bg-transparent text-left">
                    <div class="flex items-center gap-3"><i class="fa-regular fa-user text-sm w-4 text-center text-purple-600"></i> <span x-text="translations[currentLang].tabProfile">My Profile</span></div>
                    <i class="fa-solid fa-chevron-right text-[10px]"></i>
                </button>

                <div class="h-px my-2 mx-2 bg-slate-300"></div>
                <p class="text-[10px] font-black uppercase tracking-widest px-3 pb-1" x-text="translations[currentLang].interactionApp">Interactions & App</p>

                <button @click="showRateModal = true" class="w-full flex items-center justify-between px-4 py-3 rounded-2xl text-xs font-bold cursor-pointer transition-all border-0 bg-transparent text-left hover:bg-slate-100">
                    <div class="flex items-center gap-3"><i class="fa-regular fa-star text-sm w-4 text-center text-amber-500"></i> <span x-text="translations[currentLang].btnRate">Rate App</span></div>
                    <i class="fa-solid fa-arrow-up-right-from-square text-[9px]"></i>
                </button>

                <button @click="shareApp()" class="w-full flex items-center justify-between px-4 py-3 rounded-2xl text-xs font-bold cursor-pointer transition-all border-0 bg-transparent text-left hover:bg-slate-100">
                    <div class="flex items-center gap-3"><i class="fa-solid fa-share-nodes text-sm w-4 text-center text-teal-600"></i> <span x-text="translations[currentLang].btnShare">Share App</span></div>
                    <i class="fa-solid fa-arrow-up-right-from-square text-[9px]"></i>
                </button>

                <div class="h-px my-2 mx-2 bg-slate-300"></div>
                <p class="text-[10px] font-black uppercase tracking-widest px-3 pb-1" x-text="translations[currentLang].supportInfo">Support & Info</p>

                <button @click="activeTab = 'about'" :class="activeTab === 'about' ? 'active-btn' : ''" class="w-full flex items-center justify-between px-4 py-3 rounded-2xl text-xs font-bold transition-all cursor-pointer border-0 bg-transparent text-left">
                    <div class="flex items-center gap-3"><i class="fa-solid fa-circle-info text-sm w-4 text-center text-emerald-600"></i> <span x-text="translations[currentLang].tabAbout">About & Contact</span></div>
                    <i class="fa-solid fa-chevron-right text-[10px]"></i>
                </button>
            </div>

            <!-- RIGHT CONTENT VIEW PANEL -->
            <div class="md:col-span-3 rounded-3xl p-6 min-h-[420px] border card-box">
                
                <!-- TAB 1: NOTIFICATION & THEME -->
                <div x-show="activeTab === 'notification'" class="space-y-6 w-full" x-transition>
                    <h3 class="text-base font-black border-b border-slate-300 pb-2 mb-2" x-text="translations[currentLang].tabNotify">Notification & Theme</h3>
                    
                    <div class="space-y-3">
                        <!-- Dark Mode Toggle -->
                        <div class="pref-row">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 bg-purple-500/10 rounded-xl flex items-center justify-center active-bg"><i class="fa-regular fa-moon text-sm text-purple-600"></i></div>
                                <div>
                                    <span class="text-xs font-black block" x-text="translations[currentLang].darkTitle">Dark Interface Mode</span>
                                    <span class="text-[10px] block mt-0.5 font-bold opacity-70" x-text="translations[currentLang].darkDesc">Switch between Dark View and Light View</span>
                                </div>
                            </div>
                            <button type="button" @click="darkMode = !darkMode" :class="darkMode ? 'bg-purple-600' : 'bg-slate-300'" class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 focus:outline-none">
                                <span :class="darkMode ? 'translate-x-5' : 'translate-x-0'" class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow transition duration-200"></span>
                            </button>
                        </div>

                        <!-- Language Selector -->
                        <div class="pref-row">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 bg-teal-500/10 rounded-xl flex items-center justify-center active-bg"><i class="fa-solid fa-language text-sm text-teal-600"></i></div>
                                <div>
                                    <span class="text-xs font-black block" x-text="translations[currentLang].langTitle">System Language</span>
                                    <span class="text-[10px] block mt-0.5 font-bold opacity-70" x-text="translations[currentLang].langDesc">Select your preferred language</span>
                                </div>
                            </div>
                            <select x-model="currentLang" class="text-xs font-bold rounded-xl p-2 outline-none border focus:border-blue-500 transition-all cursor-pointer">
                                <option value="en">English (US)</option>
                                <option value="si">සිංහල (Sinhala)</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- TAB 2: MY PROFILE -->
                <div x-show="activeTab === 'profile'" class="space-y-6 w-full" x-cloak x-transition>
                    <h3 class="text-base font-black border-b border-slate-300 pb-2 mb-2" x-text="translations[currentLang].profileTitle">My Profile Settings</h3>
                    
                    <form class="space-y-4">
                        <div class="space-y-1">
                            <label class="block text-[11px] font-black" x-text="translations[currentLang].lblProfileName">Full Name</label>
                            <input type="text" value="{{ $user->name ?? '' }}" class="w-full px-3.5 py-2 rounded-xl text-xs font-bold border outline-none shadow-sm">
                        </div>

                        <div class="space-y-1">
                            <label class="block text-[11px] font-black" x-text="translations[currentLang].lblProfileEmail">Email Address</label>
                            <input type="email" value="{{ $user->email ?? '' }}" class="w-full px-3.5 py-2 rounded-xl text-xs font-bold border outline-none shadow-sm">
                        </div>

                        <button type="button" class="bg-blue-600 text-white px-5 py-2 rounded-xl text-xs font-bold transition-all border-0 shadow cursor-pointer">
                            Save Changes
                        </button>
                    </form>
                </div>

                <!-- TAB 3: ABOUT & CONTACT -->
                <div x-show="activeTab === 'about'" class="space-y-6 w-full" x-cloak x-transition>
                    <h3 class="text-base font-black border-b border-slate-300 pb-2 mb-2" x-text="translations[currentLang].tabAbout">About & Contact</h3>
                    
                    <div class="border border-slate-300 rounded-2xl p-4 flex items-center gap-4 bg-slate-50">
                        <div class="w-12 h-12 bg-blue-600 text-white rounded-full flex items-center justify-center font-bold text-lg shadow active-bg">
                            A
                        </div>
                        <div>
                            <h4 class="font-black text-sm">Dirty Cleaners Auto Care</h4>
                            <p class="text-[11px] font-bold opacity-70" x-text="translations[currentLang].framework">Automated Management Framework</p>
                        </div>
                    </div>

                    <!-- Contact Details Section -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                        <!-- Phone Card -->
                        <div class="border rounded-2xl p-4 flex items-center gap-3 contact-item">
                            <div class="w-10 h-10 bg-blue-500/10 rounded-xl flex items-center justify-center active-bg">
                                <i class="fa-solid fa-phone text-blue-600"></i>
                            </div>
                            <div>
                                <span class="text-[10px] block font-bold opacity-60" x-text="translations[currentLang].lblPhone">Phone Number</span>
                                <span class="text-xs font-black block">0112111111</span>
                            </div>
                        </div>

                        <!-- Email Card -->
                        <div class="border rounded-2xl p-4 flex items-center gap-3 contact-item">
                            <div class="w-10 h-10 bg-emerald-500/10 rounded-xl flex items-center justify-center active-bg">
                                <i class="fa-solid fa-envelope text-emerald-600"></i>
                            </div>
                            <div>
                                <span class="text-[10px] block font-bold opacity-60" x-text="translations[currentLang].lblEmail">Email Address</span>
                                <span class="text-xs font-black block">dirtycleaner@gmail.com</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- RATE APP MODAL -->
        <div x-show="showRateModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm" x-cloak x-transition>
            <div @click.away="showRateModal = false" class="w-full max-w-sm rounded-3xl p-6 border card-box">
                <h3 class="text-sm font-black mb-2">Rate Our App</h3>
                <p class="text-[11px] mb-4 font-bold opacity-70">How would you rate your experience?</p>
                
                <div class="flex justify-center gap-2 mb-6">
                    <template x-for="i in 5">
                        <button type="button" @click="rating = i" class="text-2xl cursor-pointer bg-transparent border-0 outline-none">
                            <i :class="rating >= i ? 'fa-solid fa-star text-amber-500' : 'fa-regular fa-star'"></i>
                        </button>
                    </template>
                </div>

                <div class="flex justify-end gap-2 text-xs">
                    <button @click="showRateModal = false" class="px-3 py-2 rounded-xl border border-slate-400 bg-transparent cursor-pointer font-bold">Cancel</button>
                    <button @click="showRateModal = false; alert('Thank you!')" class="px-4 py-2 bg-blue-600 text-white rounded-xl font-bold border-0 cursor-pointer">Submit</button>
                </div>
            </div>
        </div>

    </div>

    <!-- ALPINE.JS LOGIC WITH TRANSLATIONS -->
    <script>
        function settingsForm() {
            return {
                activeTab: 'about', // Keep active on About tab to view changes instantly
                showRateModal: false,
                rating: 0,
                darkMode: false,
                currentLang: 'en',

                translations: {
                    en: {
                        title: 'Workspace Settings',
                        subtitle: 'Configure preferences, profile, language and app support solutions.',
                        generalPref: 'General Preferences',
                        interactionApp: 'Interactions & App',
                        supportInfo: 'Support & Info',
                        tabNotify: 'Notification & Theme',
                        tabProfile: 'My Profile',
                        tabAbout: 'About & Contact',
                        btnRate: 'Rate App',
                        btnShare: 'Share App',
                        darkTitle: 'Dark Interface Mode',
                        darkDesc: 'Switch between Dark View and Light View',
                        langTitle: 'System Language',
                        langDesc: 'Select your preferred language',
                        profileTitle: 'My Profile Settings',
                        lblProfileName: 'Full Name',
                        lblProfileEmail: 'Email Address',
                        framework: 'Automated Management Framework',
                        lblPhone: 'Phone Number',
                        lblEmail: 'Email Address'
                    },
                    si: {
                        title: 'වැඩතල සැකසුම් (Settings)',
                        subtitle: 'මනාපයන්, පැතිකඩ, භාෂාව සහ යෙදුම් සහාය විසඳුම් වින්‍යාස කරන්න.',
                        generalPref: 'ප්‍රධාන මනාපයන්',
                        interactionApp: 'යෙදුම් අන්තර්ක්‍රියා',
                        supportInfo: 'සහාය සහ තොරතුරු',
                        tabNotify: 'දැනුම්දීම් සහ තේමාවන්',
                        tabProfile: 'මගේ පැතිකඩ',
                        tabAbout: 'අපි ගැන සහ සම්බන්ධතා',
                        btnRate: 'යෙදුම අගයන්න (Rate)',
                        btnShare: 'යෙදුම බෙදාගන්න (Share)',
                        darkTitle: 'අඳුරු මාදිලිය (Dark Mode)',
                        darkDesc: 'අඳුරු සහ ලා පැහැති දසුන් අතර මාරු වන්න',
                        langTitle: 'පද්ධති භාෂාව',
                        langDesc: 'ඔබ කැමති භාෂාව තෝරන්න',
                        profileTitle: 'මගේ පැතිකඩ සැකසුම්',
                        lblProfileName: 'සම්පූර්ණ නම',
                        lblProfileEmail: 'ඊමේල් ලිපිනය',
                        framework: 'ස්වයංක්‍රීය කළමනාකරණ රාමුව',
                        lblPhone: 'දුරකථන අංකය',
                        lblEmail: 'ඊමේල් ලිපිනය'
                    }
                },

                shareApp() {
                    if (navigator.share) {
                        navigator.share({ title: 'Dirty Cleaners Auto Care', url: window.location.origin });
                    } else {
                        navigator.clipboard.writeText(window.location.origin);
                        alert('Link copied to clipboard!');
                    }
                }
            }
        }
    </script>
</x-app-layout>