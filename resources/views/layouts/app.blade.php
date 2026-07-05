<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    
    <!-- FontAwesome Buttons/Icons සඳහා -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- 💡 Dashboard එක ඇතුළේ කොහේ හරි පරණ කළු පාට අකුරු (text-gray-900 වගේ) තිබුණොත්, 
         ඒවා ඔක්කොම බලෙන්ම ලස්සනට සුදු/Slate පාට කරන්න මේ පොඩි Style කෑල්ල උදව් වෙනවා -->
   <head>
    <!-- පරණ කෝඩ්... -->

    <!-- 💡 සිස්ටම් එකේ තියෙන සියලුම කළු අකුරු බලෙන්ම සුදු කරන්න මේ ස්ටයිල් එක පාවිච්චි කරන්න -->
    <style>
        /* 1. සයිඩ්බාර් එකේ ලින්ක්ස් සහ ලේබල්ස් සියල්ල සුදු කිරීම */
        aside, aside a, aside span, aside h1, aside button, aside i {
            color: #f1f5f9 !important;
        }
        
        /* 2. ඩෑෂ්බෝඩ් එකේ සහ ප්‍රධාන පිටුවේ ඇති සියලුම අකුරු සුදු කිරීම */
        .flex-1 h2, .flex-1 h3, .flex-1 h4, .flex-1 p, .flex-1 span, .flex-1 div {
            color: #f1f5f9 !important;
        }

        /* 3. Welcome බටන් එක ඇතුළේ තියෙන අකුරු පැහැදිලිව පෙනීමට */
        .bg-blue-600, .bg-blue-600 * {
            color: #ffffff !important;
        }
    </style>
</head>
</head>
<body class="font-sans antialiased bg-slate-950 text-slate-100 m-0 p-0">
    
    <!-- 💡 Flexbox Layout එකක් මඟින් සයිඩ්බාර් එකයි Content එකයි හරහට පෙළගස්වයි -->
    <div class="flex min-h-screen">
        
        <!-- 1. වම්පස Sidebar එක (layouts/sidebar.blade.php) -->
        @include('layouts.sidebar')

        <!-- 2. දකුණුපස ප්‍රධාන Content කොටස -->
        <div class="flex-1 flex flex-col min-w-0 bg-slate-950 text-slate-100">
            
            <!-- Page Header (තිබේ නම් පමණක් පෙන්වයි) -->
            @if (isset($header))
                <header class="bg-slate-900 border-b border-slate-800 shadow-sm">
                    <div class="max-w-7xl mx-auto py-4 px-6 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <!-- Dynamic content එක ලෝඩ් වන ප්‍රධාන කොටස (Main Body) -->
            <main class="flex-1 p-6 main-content-area">
                {{ $slot }}
            </main>
            
        </div>

    </div>

</body>
</html>