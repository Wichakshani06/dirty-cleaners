<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen text-white">
    
    <!-- Sidebar එක සඳහා -->
    <div class="w-64 flex-shrink-0">
        @include('layouts.sidebar')
    </div>

    <!-- ප්‍රධාන අන්තර්ගතය ($slot) සඳහා -->
    <main class="flex-1 p-8">
        {{ $slot }}
    </main>

</body>
</html>