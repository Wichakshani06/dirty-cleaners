<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Dirty Cleaners</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-[#0b1329] min-h-screen flex items-center justify-center p-4 antialiased selection:bg-blue-500 selection:text-white"
      style="background-image: radial-gradient(circle at 10% 20%, rgba(16, 24, 48, 0.95) 0%, rgba(11, 19, 41, 1) 90%);">

    <!-- 📦 ප්‍රධාන Card එක -->
    <div class="w-full max-w-md bg-white rounded-[2rem] shadow-2xl px-8 pb-8 pt-6 border border-gray-100">
        
        <!-- 🎯 Logo Area -->
        <div class="flex justify-center mb-4">
            <div class="w-32 h-32 bg-[#0b1329] rounded-full p-1 shadow-xl flex items-center justify-center border-4 border-slate-700 overflow-hidden">
                <img src="{{ asset('images/logo.png') }}" alt="Dirty Cleaners Logo" class="w-full h-full object-cover scale-110">
            </div>
        </div>

        <!-- Header Titles -->
        <div class="text-center mb-8">
            <h2 class="text-3xl font-black text-slate-800 tracking-tight">Welcome Back</h2>
            <p class="text-slate-400 text-xs font-semibold mt-1 tracking-wider uppercase">Management & Booking Portal</p>
        </div>

        <!-- 🟢 SINGLE LOGIN FORM (Dropdown හෝ Tabs කිසිවක් නැත) -->
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email Input -->
            <div class="mb-4">
                <label class="block text-slate-600 text-xs font-bold uppercase tracking-wider mb-2 ml-1">Email Address</label>
                <input type="email" name="email" placeholder="name@example.com" required
                    class="w-full border border-gray-200 px-4 py-3.5 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-sm font-medium placeholder-gray-400 shadow-sm bg-gray-50/50">
            </div>

            <!-- Password Input -->
            <div class="mb-6">
                <label class="block text-slate-600 text-xs font-bold uppercase tracking-wider mb-2 ml-1">Password</label>
                <input type="password" name="password" placeholder="••••••••" required
                    class="w-full border border-gray-200 px-4 py-3.5 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-sm font-medium placeholder-gray-400 shadow-sm bg-gray-50/50">
            </div>

            <!-- 🔘 එකම එක ප්‍රධාන Login Button එක (Inline Style සමඟ) -->
            <button type="submit" style="background-color: #2563eb; color: white;" class="w-full font-bold py-3.5 rounded-xl shadow-lg shadow-blue-600/20 hover:opacity-90 transition-all duration-300 text-sm tracking-wide cursor-pointer">
                Sign In
            </button>
        </form>

        <!-- Footer Links -->
        <div class="mt-8 text-center border-t border-gray-100 pt-5">
            <p class="text-sm text-slate-400 font-medium">
                Don't have an account?
                <a href="{{ route('register') }}" class="text-blue-600 font-bold hover:underline ml-1">Register Now</a>
            </p>
        </div>

    </div>

</body>
</html>