<!DOCTYPE html>
<html lang="si">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Customer - Dirty Cleaners</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-900 min-h-screen flex items-center justify-center p-4">

    <div class="bg-white p-8 rounded-2xl shadow-2xl w-full max-w-md">
        
        <!-- Header -->
        <div class="text-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Add New Customer</h2>
            <p class="text-gray-500 text-sm">DIRTY CLEANERS AUTO CARE</p>
        </div>

        <!-- Add Customer Form -->
        <form method="POST" action="{{ route('customers.store') }}">
            @csrf

            <!-- Customer Name -->
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-semibold mb-2">Full Name</label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Enter Customer Name" 
                    class="w-full border @error('name') border-rose-500 ring-1 ring-rose-500 @else border-gray-300 @enderror p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                @error('name')
                    <span class="text-rose-600 text-xs mt-1 block font-medium">{{ $message }}</span>
                @enderror
            </div>

            <!-- Customer Phone Number (මේක දැන් අනිවාර්යයි) -->
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-semibold mb-2">Phone Number</label>
                <input type="text" name="phone" value="{{ old('phone') }}" placeholder="Enter Phone Number" 
                    class="w-full border @error('phone') border-rose-500 ring-1 ring-rose-500 @else border-gray-300 @enderror p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                @error('phone')
                    <span class="text-rose-600 text-xs mt-1 block font-medium">{{ $message }}</span>
                @enderror
            </div>

            <!-- Customer Email -->
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-semibold mb-2">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="Enter Email Address" 
                    class="w-full border @error('email') border-rose-500 ring-1 ring-rose-500 @else border-gray-300 @enderror p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                @error('email')
                    <span class="text-rose-600 text-xs mt-1 block font-medium">{{ $message }}</span>
                @enderror
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center justify-between gap-4">
                <!-- Back to List Button -->
                <a href="{{ route('customers.index') }}" 
                    class="w-1/2 text-center bg-gray-200 text-gray-700 font-bold py-3 rounded-lg hover:bg-gray-300 transition duration-300">
                    Cancel
                </a>
                
                <!-- Submit Button -->
                <button type="submit" 
                    class="w-1/2 bg-blue-600 text-white font-bold py-3 rounded-lg hover:bg-blue-700 transition duration-300 cursor-pointer">
                    Save Customer
                </button>
            </div>
        </form>

    </div>

</body>
</html>