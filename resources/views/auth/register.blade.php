<!DOCTYPE html>
<html lang="si">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-900 min-h-screen flex items-center justify-center p-4">

    <div class="bg-white p-8 rounded-2xl shadow-2xl w-full max-w-md">
        
        <!-- Header -->
        <div class="text-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Create an Account</h2>
            <p class="text-gray-500 text-sm">DIRTY CLEANERS AUTO CARE</p>
        </div>

        <!-- Registration Form -->
        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- Name -->
            <div class="mb-4">
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Full Name" 
                    class="w-full border border-gray-300 p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            </div>

            <!-- Phone -->
            <div class="mb-4">
                <input type="text" name="phone" value="{{ old('phone') }}" placeholder="Phone Number" 
                    class="w-full border border-gray-300 p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            </div>

            <!-- Email (Email එකට යටින් Error Message එක වැටෙන පරිදි සකසා ඇත) -->
            <div class="mb-4">
                <input type="email" name="email" value="{{ old('email') }}" placeholder="Email Address" 
                    class="w-full border @error('email') border-rose-500 ring-1 ring-rose-500 @else border-gray-300 @enderror p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                
                <!-- 💥 Email එක දැනටමත් තිබුණොත් රතු පාටින් මැසේජ් එක පෙන්වන කොටස -->
                @error('email')
                    <span class="text-rose-600 text-xs mt-1 block font-semibold">
                        {{ $message }}
                    </span>
                @enderror
            </div>

            <!-- Secret Key -->
            <div class="mb-4">
                <x-input-label for="secret_key" :value="__('Secret Key (For Staff Only)')" />
                <x-text-input id="secret_key" class="block mt-1 w-full" type="password" name="secret_key" />
            </div>

            <!-- Role Selection -->
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-1">Register as:</label>
                <select name="role" id="user_type" class="w-full border border-gray-300 p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="customer" {{ old('role') == 'customer' ? 'selected' : '' }}>Customer</option>
                    <option value="staff" {{ old('role') == 'staff' ? 'selected' : '' }}>Staff</option>
                </select>
            </div>

            <!-- Staff Roles -->
            <div class="mt-4 mb-4" id="staff-roles" style="display: {{ old('role') == 'staff' ? 'block' : 'none' }};">
                <x-input-label for="role_type" :value="__('Select Staff Position')" />
                <select name="role_type" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm p-2.5">
                    <option value="manager" {{ old('role_type') == 'manager' ? 'selected' : '' }}>Manager</option>
                    <option value="assistant" {{ old('role_type') == 'assistant' ? 'selected' : '' }}>Assistant</option>
                    <option value="technician" {{ old('role_type') == 'technician' ? 'selected' : '' }}>Technician</option>
                    <option value="cashier" {{ old('role_type') == 'cashier' ? 'selected' : '' }}>Cashier</option>
                </select>
            </div>

            <!-- Password -->
            <div class="mb-4">
                <input type="password" name="password" placeholder="Password" 
                    class="w-full border border-gray-300 p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            </div>

            <!-- Confirm Password -->
            <div class="mb-6">
                <input type="password" name="password_confirmation" placeholder="Confirm Password" 
                    class="w-full border border-gray-300 p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            </div>

            <!-- Submit Button -->
            <button type="submit" 
                class="w-full bg-blue-600 text-white font-bold py-3 rounded-lg hover:bg-blue-700 transition duration-300 cursor-pointer">
                Register Now
            </button>
        </form>

        <!-- Login Link -->
        <div class="mt-6 text-center text-sm text-gray-600">
            Already have an account? <a href="{{ route('login') }}" class="text-blue-600 font-bold hover:underline">Login here</a>
        </div>

    </div>

    <!-- JavaScript to toggle staff roles -->
    <script>
        document.getElementById('user_type').addEventListener('change', function() {
            if(this.value === 'staff') {
                document.getElementById('staff-roles').style.display = 'block';
            } else {
                document.getElementById('staff-roles').style.display = 'none';
            }
        });
    </script>

</body>
</html>