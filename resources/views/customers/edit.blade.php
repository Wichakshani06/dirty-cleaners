<x-app-layout>
    <div class="py-12 bg-gray-900 min-h-screen text-white">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-800 p-8 rounded-xl shadow-lg border border-gray-700">
                
                <div class="flex justify-between items-center mb-6 border-b border-gray-700 pb-4">
                    <h2 class="text-2xl font-bold">Edit Customer</h2>
                    <a href="{{ route('customers.index') }}" 
                       class="text-gray-400 hover:text-white transition">Cancel</a>
                </div>

                <form action="{{ route('customers.update', $customer->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-5">
                        <label class="block text-gray-400 mb-2">Full Name</label>
                        <input type="text" name="name" value="{{ old('name', $customer->name) }}" 
                               class="w-full bg-gray-700 border border-gray-600 rounded-lg p-3 text-white focus:ring-2 focus:ring-blue-500 outline-none" 
                               required>
                        @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-5">
                        <label class="block text-gray-400 mb-2">Email Address</label>
                        <input type="email" name="email" value="{{ old('email', $customer->email) }}" 
                               class="w-full bg-gray-700 border border-gray-600 rounded-lg p-3 text-white focus:ring-2 focus:ring-blue-500 outline-none" 
                               required>
                        @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-5">
                        <label class="block text-gray-400 mb-2">Phone Number</label>
                            <input type="text" name="phone" value="{{ $customer->phone ?? $customer->customer_phone }}" class="w-full bg-slate-800 border border-slate-700 p-2 rounded">
                        @error('phone') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div class="mt-8">
                        <button type="submit" 
                                class="w-full bg-blue-600 px-6 py-3 rounded-lg font-bold hover:bg-blue-700 transition shadow-lg">
                            Update Customer Information
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>