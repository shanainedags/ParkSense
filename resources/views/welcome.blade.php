<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Parking Lot Sensor Space Detector</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-gray-100">

    <nav class="bg-white shadow px-8 py-4 flex justify-between items-center">
        <div class="flex items-center gap-3">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-10">
            <span class="font-semibold text-gray-800 text-lg">ParkSense</span>
        </div>
        <div class="flex gap-4">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="text-gray-600 hover:text-blue-600">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="text-gray-600 hover:text-blue-600">Log in</a>
                    <a href="{{ route('register') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Register</a>
                @endauth
            @endif
        </div>
    </nav>

    <section class="flex flex-col items-center justify-center py-20 text-center px-4">
        <img src="{{ asset('images/hero.png') }}" alt="Parking System" class="w-72 mb-8 rounded-xl shadow">
        <h1 class="text-4xl font-bold text-gray-800 mb-4">Parking Lot Sensor Space Detector</h1>
        <p class="text-gray-500 max-w-xl mb-8">A smart parking management system that detects available slots in real-time using sensors, helping drivers find parking faster and easier.</p>
        <a href="{{ route('register') }}" class="bg-blue-600 text-white px-6 py-3 rounded-lg text-lg hover:bg-blue-700">Get Started</a>
    </section>

</body>
</html>