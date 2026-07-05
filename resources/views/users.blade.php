<x-app-layout>
    <!-- FontAwesome Icons for Premium Look -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- 💡 Table එක ඇතුළේ තියෙන සියලුම අකුරු කළු/තද අළු පාට කරන්න මේ පොඩි Style එක උදව් වෙනවා මචං -->
    <style>
        .premium-staff-table, 
        .premium-staff-table th, 
        .premium-staff-table td, 
        .premium-staff-table span:not(.badge-text) {
            color: #0f172a !important; /* bg-slate-900 (කළු/තද අකුරු) */
        }
        .premium-staff-table th {
            color: #475569 !important; /* Headers වලට තද අළු පාට */
        }
        .premium-staff-table .text-muted-id {
            color: #94a3b8 !important; /* ID එකට ලා අළු පාට */
        }
    </style>

    <div class="p-6 max-w-7xl mx-auto space-y-6" x-data="{ openAddModal: false, openEditModal: null }">
        
        <!-- Header Section -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 border-b border-slate-800 pb-5">
            <div>
                <h2 class="text-3xl font-extrabold text-slate-100 tracking-tight flex items-center gap-3">
                    <span class="p-2.5 bg-blue-600 text-white rounded-xl shadow-sm">
                        <i class="fa-solid fa-users-gear"></i>
                    </span>
                    Staff Directory
                </h2>
                <p class="text-sm text-slate-400 mt-1 font-medium">Manage team roles, access profiles, and credentials securely.</p>
            </div>
            <div>
                <button @click="openAddModal = true" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-xl font-semibold shadow-md transition-all transform hover:-translate-y-0.5 cursor-pointer border-0">
                    <i class="fa-solid fa-plus"></i> Add New Member
                </button>
            </div>
        </div>

        <!-- Notification Alert -->
        @if(session('success'))
            <div x-data TYPE="{ showAlert: true }" x-show="showAlert" class="flex items-center justify-between bg-green-900/40 border-l-4 border-green-500 p-4 rounded-xl shadow-sm text-green-200 font-medium transition-all">
                <div class="flex items-center gap-3">
                    <i class="fa-solid fa-circle-check text-xl text-green-400"></i>
                    <span>{{ session('success') }}</span>
                </div>
                <button @click="showAlert = false" class="text-green-400 hover:text-green-200 font-bold px-2 py-1 cursor-pointer bg-transparent border-0" title="Close">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        @endif

        <!-- Premium Table Card (White Background) -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden premium-staff-table">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse bg-white">
                    <thead>
                        <tr class="bg-gray-100 border-b border-gray-200">
                            <th class="p-4 pl-6 text-xs font-bold uppercase tracking-wider w-20">#ID</th>
                            <th class="p-4 text-xs font-bold uppercase tracking-wider">Staff Member</th>
                            <th class="p-4 text-xs font-bold uppercase tracking-wider">Email Address</th>
                            <th class="p-4 text-xs font-bold uppercase tracking-wider">Positions</th>
                            <th class="p-4 text-xs font-bold uppercase tracking-wider">Date Joined</th>
                            <th class="p-4 pr-6 text-xs font-bold uppercase tracking-wider text-right w-36">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        @forelse($users as $user)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="p-4 pl-6 text-sm font-bold text-muted-id">#{{ $user->id }}</td>
                            <td class="p-4">
                                <div class="flex items-center gap-3">
                                    @if($user->profile_photo_path)
                                        <img src="{{ asset('storage/' . $user->profile_photo_path) }}" alt="{{ $user->name }}" class="w-11 h-11 rounded-full object-cover ring-2 ring-gray-200">
                                    @else
                                        <div class="w-11 h-11 rounded-full bg-blue-100 border border-blue-200 text-blue-700 flex items-center justify-content-center font-bold text-base shadow-sm" style="display: flex; align-items: center; justify-content: center;">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>
                                    @endif
                                    <span class="font-semibold text-[15px]">{{ $user->name }}</span>
                                </div>
                            </td>
                            <td class="p-4 text-sm font-medium">{{ $user->email }}</td>
                            <td class="p-4">
                                <!-- Role Badges වල අකුරු ලස්සනට පෙනෙන්න හදා ඇත -->
                                @if($user->role == 'Manager')
                                    <span class="badge-text inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold" style="background-color: #e0f2fe; color: #0369a1 !important;">
                                        <i class="fa-solid fa-circle text-[6px]"></i> Manager
                                    </span>
                                @elseif($user->role == 'Technician')
                                    <span class="badge-text inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold" style="background-color: #fef3c7; color: #b45309 !important;">
                                        <i class="fa-solid fa-circle text-[6px]"></i> Technician
                                    </span>
                                @else
                                    <span class="badge-text inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold" style="background-color: #dcfce7; color: #15803d !important;">
                                        <i class="fa-solid fa-circle text-[6px]"></i> Receptionist
                                    </span>
                                @endif
                            </td>
                            <td class="p-4 text-sm font-medium text-muted-id">{{ $user->created_at->format('M d, Y') }}</td>
                            <td class="p-4 pr-6 text-right">
                                <div class="inline-flex gap-2">
                                    <button @click="openEditModal = {{ $user->id }}" class="w-9 h-9 flex items-center justify-content-center text-blue-600 bg-gray-100 hover:bg-blue-200 rounded-xl transition-all shadow-sm cursor-pointer border-0" style="display: inline-flex; align-items: center; justify-content: center;" title="Edit Staff">
                                        <i class="fa-solid fa-pen-to-square text-sm"></i>
                                    </button>
                                    
                                    <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this staff member?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-9 h-9 flex items-center justify-content-center text-red-600 bg-red-100 hover:bg-red-200 rounded-xl transition-all shadow-sm cursor-pointer border-0" style="display: inline-flex; align-items: center; justify-content: center;" title="Delete Staff">
                                            <i class="fa-solid fa-trash-can text-sm"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                        <!-- ================= EDIT USER MODAL ================= -->
                        <div x-show="openEditModal === {{ $user->id }}" class="fixed inset-0 z-50 flex items-center justify-content-center p-4" x-cloak style="background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); display: none;">
                            <div class="bg-white rounded-2xl max-w-md w-full shadow-2xl border border-gray-200 overflow-hidden p-6" @click.outside="openEditModal = null">
                                <div class="flex justify-between items-center pb-4 border-b border-gray-200">
                                    <h3 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                                        <i class="fa-solid fa-user-pen text-blue-600"></i> Update Account
                                    </h3>
                                    <button type="button" @click="openEditModal = null" class="text-gray-400 hover:text-gray-600 text-lg bg-transparent border-0"><i class="fa-solid fa-xmark"></i></button>
                                </div>
                                <form action="{{ route('users.update', $user->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4 mt-4">
                                    @csrf
                                    @method('PUT')
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-1">Full Name</label>
                                        <input type="text" name="name" class="w-full px-4 py-2 border border-gray-300 rounded-xl text-sm focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all" value="{{ $user->name }}" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-1">Email Address</label>
                                        <input type="email" name="email" class="w-full px-4 py-2 border border-gray-300 rounded-xl text-sm focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all" value="{{ $user->email }}" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-1">Role</label>
                                        <select name="role" class="w-full px-4 py-2 border border-gray-300 rounded-xl text-sm focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all" required>
                                            <option value="Manager" {{ $user->role == 'Manager' ? 'selected' : '' }}>Manager</option>
                                            <option value="Technician" {{ $user->role == 'Technician' ? 'selected' : '' }}>Technician</option>
                                            <option value="Receptionist" {{ $user->role == 'Receptionist' ? 'selected' : '' }}>Receptionist</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-1">Profile Image (Optional)</label>
                                        <input type="file" name="profile_photo" class="w-full text-sm text-gray-500 border border-gray-300 rounded-xl p-1.5" accept="image/*">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-1">Password (Leave blank if unchanged)</label>
                                        <input type="password" name="password" class="w-full px-4 py-2 border border-gray-300 rounded-xl text-sm focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all" placeholder="••••••••">
                                    </div>
                                    <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">
                                        <button type="button" @click="openEditModal = null" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold rounded-xl transition-all border-0">Cancel</button>
                                        <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl shadow-md transition-all border-0">Save Changes</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-gray-400 font-medium bg-white">
                                <i class="fa-regular fa-folder-open text-4xl mb-3 block text-gray-300"></i>
                                No staff members found.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ================= ADD USER MODAL ================= -->
        <div x-show="openAddModal" class="fixed inset-0 z-50 flex items-center justify-content-center p-4" x-cloak style="background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); display: none;">
            <div class="bg-white rounded-2xl max-w-md w-full shadow-2xl border border-gray-200 overflow-hidden p-6" @click.outside="openAddModal = false">
                <div class="flex justify-between items-center pb-4 border-b border-gray-200">
                    <h3 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                        <i class="fa-solid fa-user-plus text-blue-600"></i> Register Staff Member
                    </h3>
                    <button type="button" @click="openAddModal = false" class="text-gray-400 hover:text-gray-600 text-lg bg-transparent border-0"><i class="fa-solid fa-xmark"></i></button>
                </div>
                <form action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 mt-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Full Name</label>
                        <input type="text" name="name" class="w-full px-4 py-2 border border-gray-300 rounded-xl text-sm focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all" placeholder="e.g., Wickramasinghe" required>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Email Address</label>
                        <input type="email" name="email" class="w-full px-4 py-2 border border-gray-300 rounded-xl text-sm focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all" placeholder="e.g., member@gmail.com" required>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Role</label>
                        <select name="role" class="w-full px-4 py-2 border border-gray-300 rounded-xl text-sm focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all" required>
                            <option value="" selected disabled>Choose a role...</option>
                            <option value="Manager">Manager</option>
                            <option value="Technician">Technician</option>
                            <option value="Cashier">Cashier</option>
                             <option value="Customer">Customer</option>
                            
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Profile Image</label>
                        <input type="file" name="profile_photo" class="w-full text-sm text-gray-500 border border-gray-300 rounded-xl p-1.5" accept="image/*">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Default Password</label>
                        <input type="password" name="password" class="w-full px-4 py-2 border border-gray-300 rounded-xl text-sm focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all" placeholder="Minimum 6 characters" required>
                    </div>
                    <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">
                        <button type="button" @click="openAddModal = false" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold rounded-xl transition-all border-0">Cancel</button>
                        <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl shadow-md transition-all border-0">Register Member</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-app-layout>