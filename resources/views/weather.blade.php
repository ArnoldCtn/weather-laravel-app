<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weather App</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-blue-50 min-h-screen flex items-center justify-center p-4">

    <div class="max-w-md w-full bg-white rounded-3xl shadow-2xl overflow-hidden border border-blue-100">
        <!-- Header -->
        <div class="bg-blue-600 p-8 text-white text-center relative">
            <h1 class="text-3xl font-bold mb-2">Weather App</h1>
            <p class="text-blue-100">Stay updated with real-time weather</p>
            <div class="absolute -bottom-6 left-1/2 -translate-x-1/2 w-12 h-12 bg-white rounded-full flex items-center justify-center text-blue-600 shadow-lg">
                <i class="fas fa-cloud-sun text-xl"></i>
            </div>
        </div>

        <!-- Search Section -->
        <div class="p-8 pt-12">
            <form action="{{ route('weather.index') }}" method="GET" class="flex gap-2 mb-8">
                <input type="text" name="city" value="{{ $city }}" placeholder="Enter city name..." 
                    class="flex-1 px-4 py-3 rounded-xl border border-blue-200 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded-xl hover:bg-blue-700 transition font-semibold">
                    Search
                </button>
            </form>

            @if($error)
                <div class="bg-red-50 text-red-600 p-4 rounded-xl border border-red-100 text-center mb-6">
                    {{ $error }}
                </div>
            @endif

            @if($weather)
                <!-- Weather Info -->
                <div class="text-center">
                    <h2 class="text-4xl font-bold text-blue-900 mb-2">{{ $weather['name'] }}, {{ $weather['sys']['country'] }}</h2>
                    <p class="text-blue-500 font-medium uppercase tracking-widest text-sm mb-6">{{ $weather['weather'][0]['description'] }}</p>
                    
                    <div class="flex items-center justify-center mb-8">
                        <img src="{{ asset('weatherapp.png') }}" alt="icon" class="w-32 h-32">
                        <span class="text-7xl font-light text-blue-600">{{ round($weather['main']['temp']) }}°</span>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-blue-50 p-4 rounded-2xl flex flex-col items-center">
                            <span class="text-blue-400 text-xs font-bold uppercase mb-1">Humidity</span>
                            <span class="text-blue-900 font-bold text-xl">{{ $weather['main']['humidity'] }}%</span>
                        </div>
                        <div class="bg-blue-50 p-4 rounded-2xl flex flex-col items-center">
                            <span class="text-blue-400 text-xs font-bold uppercase mb-1">Wind Speed</span>
                            <span class="text-blue-900 font-bold text-xl">{{ $weather['wind']['speed'] }} m/s</span>
                        </div>
                    </div>
                </div>
            @else
                <div class="text-center py-12">
<svg 
  xmlns="http://www.w3.org/2000/svg" 
  viewBox="0 0 512 512" 
  class="text-blue-200"
  style="width: 3.75rem; height: 3.75rem; margin-bottom: 1rem; fill: currentColor;"
>
  <path d="M416 208c0 45.9-14.9 88.3-40 122.7L502.6 457.4c12.5 12.5 12.5 32.8 0 45.3s-32.8 12.5-45.3 0L330.7 376c-34.4 25.2-76.8 40-122.7 40C93.1 416 0 322.9 0 208S93.1 0 208 0S416 93.1 416 208zM208 352a144 144 0 1 0 0-288 144 144 0 1 0 0 288z"/>
</svg>
                    
                    <p class="text-blue-400">Search for a city to see weather data</p>
                </div>
            @endif
        </div>

        <div class="bg-blue-50 p-4 text-center text-blue-400 text-xs">
            Powered by OpenWeatherMap API
        </div>
    </div>

</body>
</html>
