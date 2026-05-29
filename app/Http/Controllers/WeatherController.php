<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class WeatherController extends Controller
{
    /**
     * Display the weather for a given city.
     */
    public function index(Request $request)
    {
        $city = $request->input('city', 'New York');
        $apiKey = config('services.weatherapi.key'); // Use the new WeatherAPI key
        
        $weather = null;
        $error = null;

        if ($city && $apiKey) { // Ensure API key is present
            $response = Http::get("http://api.weatherapi.com/v1/current.json", [
                'key' => $apiKey, // WeatherAPI uses 'key'
                'q' => $city,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                // Adapt the response structure to match what your view expects
                // This is a simplified example; you might need to adjust based on your 'weather.blade.php'
                $weather = [
                    'name' => $data['location']['name'],
                    'sys' => ['country' => $data['location']['country']],
                    'weather' => [
                        [
                            'description' => $data['current']['condition']['text'],
                            'icon' => str_replace('//cdn.weatherapi.com/', '', $data['current']['condition']['icon']), // Remove base URL, just get icon path
                        ]
                    ],
                    'main' => [
                        'temp' => $data['current']['temp_c'], // Temperature in Celsius
                        'humidity' => $data['current']['humidity'],
                    ],
                    'wind' => [
                        'speed' => $data['current']['wind_kph'] / 3.6, // Convert kph to m/s for consistency with OpenWeatherMap's 'metric'
                    ]
                ];
            } else {
                $error = "Could not find weather for '{$city}'. Please check your API key or city name. API Error: " . $response->status();
            }
        } elseif (!$apiKey) {
            $error = "WeatherAPI key is missing. Please add it to your .env file.";
        }


        return view('weather', compact('weather', 'city', 'error'));
    }
}