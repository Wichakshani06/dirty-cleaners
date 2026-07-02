<x-app-layout>
    <div class="py-12 bg-gray-900 min-h-screen text-white">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-800 p-8 rounded-xl shadow-lg border border-gray-700">
                
                <div class="flex justify-between items-center mb-6 border-b border-gray-700 pb-4">
                    <h2 class="text-2xl font-bold">Customer Details</h2>
                    <a href="{{ route('customers.index') }}" 
                       class="bg-gray-600 px-4 py-2 rounded-lg hover:bg-gray-500 transition">Back to List</a>
                </div>

                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="text-gray-400">Customer ID:</div>
                        <div class="font-semibold text-lg">{{ $customer->id }}</div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="text-gray-400">Full Name:</div>
                        <div class="font-semibold text-lg">{{ $customer->name }}</div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="text-gray-400">Email Address:</div>
                        <div class="font-semibold text-lg">{{ $customer->email }}</div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="text-gray-400">Phone Number:</div>
                        <div class="font-semibold text-lg">{{ $customer->phone }}</div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="text-gray-400">Registered Date:</div>
                        <div class="font-semibold text-lg">{{ $customer->created_at->format('Y-m-d') }}</div>
                    </div>
                </div>

                <div class="mt-8 flex gap-4">
                    <a href="{{ route('customers.edit', $customer->id) }}" 
                       class="bg-blue-600 px-6 py-2 rounded-lg hover:bg-blue-700 transition">Edit Details</a>
                    
                    <form action="{{ route('customers.destroy', $customer->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="bg-red-600 px-6 py-2 rounded-lg hover:bg-red-700 transition">Delete Customer</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>