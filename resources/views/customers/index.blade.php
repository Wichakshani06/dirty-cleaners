<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Management - Dirty Cleaners Auto Care</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-900 text-slate-100 min-h-screen flex">

    <!-- 1. Sidebar එක ලෝඩ් කරන තැන (Error එක නිවැරදි කර ඇත) -->
    @include('layouts.sidebar')

    <!-- 2. Main Content Area -->
    <div class="flex-1 p-8">
        <div class="max-w-6xl mx-auto">
            
            <!-- Header Section -->
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-white tracking-wide">Customer Management</h1>
                    <p class="text-slate-400 text-sm mt-1">Manage your registered system customers here.</p>
                </div>
                <!-- Add Customer Button -->
                <a href="{{ route('customers.create') }}" class="bg-emerald-600 hover:bg-emerald-500 text-white px-5 py-2.5 rounded-lg font-medium shadow-lg transition-all flex items-center gap-2">
                    <span>+</span> Add Customer
                </a>
            </div>

            <!-- Success Message Pop-up (සමඟ Close 'X' බටන් එක) -->
            @if(session('success'))
                <div id="success-alert" class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 p-4 rounded-lg mb-6 text-sm flex justify-between items-center transition-all duration-300">
                    <div class="flex items-center gap-2">
                        <span>✅</span>
                        <span>{{ session('success') }}</span>
                    </div>
                    <!-- Close Button -->
                    <button onclick="document.getElementById('success-alert').remove()" class="text-emerald-400 hover:text-white font-bold px-2 cursor-pointer transition-colors text-base focus:outline-none">
                        ×
                    </button>
                </div>
            @endif

  <!-- Table Container -->
<div class="bg-slate-800 rounded-xl border border-slate-700 overflow-hidden shadow-xl">
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-slate-700/50 text-slate-300 uppercase text-xs font-semibold tracking-wider border-b border-slate-700">
                <th class="py-4 px-6">ID</th>
                <th class="py-4 px-6">Name</th>
                <th class="py-4 px-6">Email</th>
                <th class="py-4 px-6">Phone</th>
                <th class="py-4 px-6 text-center">Action</th> <!-- මෙතන තීරු 5යි -->
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-700/60">
            @forelse($customers as $customer)
                <tr class="border-b border-slate-800/40 text-slate-300 hover:bg-slate-700/20 transition-colors">
                    <td class="py-4 px-6 font-mono text-slate-400">{{ $customer->id }}</td>
                    <td class="py-4 px-6 font-bold text-slate-200">{{ $customer->name }}</td>
                    <td class="py-4 px-6 text-slate-400">{{ $customer->email }}</td>
                    <td class="py-4 px-6 text-slate-400">{{ $customer->phone }}</td>
                    <td class="py-4 px-6 text-center"> <!-- මෙතනත් හරියටම 5 වෙනි තීරුව -->
                        <div class="flex items-center justify-center gap-3">
                            
                            <!-- 1. Edit Button -->
                            <a href="{{ route('customers.edit', $customer->id) }}" class="bg-blue-600/20 text-blue-400 hover:bg-blue-600 hover:text-white px-3 py-1.5 rounded-md text-xs font-medium transition-all">
                                Edit
                            </a>

                            <!-- 2. Delete Button -->
                            <form action="{{ route('customers.destroy', $customer->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this customer?');" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-600/20 text-red-400 hover:bg-red-600 hover:text-white px-3 py-1.5 rounded-md text-xs font-medium transition-all cursor-pointer">
                                    Delete
                                </button>
                            </form>

                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="py-8 text-center text-slate-500">
                        No customers found. Register someone first!
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

        </div>
    </div>

</body>
</html>