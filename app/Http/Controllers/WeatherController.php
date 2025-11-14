<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WeatherController extends Controller
{
    public function index(Request $request)
    {
        $city = $request->get('city', 'Jakarta');
        $weatherData = null;
        $localTimeFormatted = null; // 🕒 Variabel tambahan

        $apiKey = env('OPENWEATHER_API_KEY');

        if (!$apiKey) {
            Log::error('OpenWeather API Key is missing or empty');
            return view('weather.index', compact('weatherData', 'city'))
                ->with('error', 'API Key tidak ditemukan. Cek .env file dan jalankan php artisan config:clear.');
        }

        $url = "https://api.openweathermap.org/data/2.5/weather?q=" . urlencode($city) . "&appid={$apiKey}&units=metric&lang=id";

        try {
            $response = Http::get($url);
            Log::info('Weather API Response Status: ' . $response->status() . ' for city: ' . $city);
            Log::info('Full Response Body: ' . $response->body());

            if ($response->successful()) {
                $weatherData = $response->json();
                Log::info('Weather data fetched successfully for ' . $city);

                // 🕒 Hitung jam lokal kota berdasarkan timezone (detik)
                if (isset($weatherData['timezone'])) {
                    $timezoneOffset = $weatherData['timezone'];
                    $utcTime = now('UTC');
                    $localTime = $utcTime->addSeconds($timezoneOffset);
                    $localTimeFormatted = $localTime->format('H:i'); // Format 24 jam
                }
            } else {
                $weatherData = null;
                Log::error('Weather API Error for ' . $city . ': Status ' . $response->status() . ' - ' . $response->body());
            }
        } catch (\Exception $e) {
            $weatherData = null;
            Log::error('Exception in Weather API for ' . $city . ': ' . $e->getMessage());
        }

        // 🧩 Kirim waktu lokal ke view
        return view('weather.index', compact('weatherData', 'city', 'localTimeFormatted'));
    }
}
