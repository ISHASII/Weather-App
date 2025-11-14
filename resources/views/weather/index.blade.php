<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weather Dashboard - Modern UI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .gradient-bg {
            background: linear-gradient(-45deg, #667eea, #5400a7, #64006f, #002b50);
            background-size: 400% 400%;
        }

        .dark .gradient-bg {
            background: linear-gradient(-45deg, #1a1a2e, #16213e, #0f3460, #1a1a2e);
            background-size: 400% 400%;
        }

        .glass {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .dark .glass {
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
    </style>
</head>
<body class="gradient-bg animate-gradient min-h-screen transition-colors duration-500">
    <div class="fixed top-6 right-6 z-50">
        <button onclick="toggleDarkMode()" class="glass p-3 rounded-full hover:scale-110 transition-transform duration-300 shadow-lg">
            <svg id="sun-icon" class="w-6 h-6 text-white hidden" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" clip-rule="evenodd"></path>
            </svg>
            <svg id="moon-icon" class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path>
            </svg>
        </button>
    </div>

    <div class="container mx-auto px-4 py-12 min-h-screen flex items-center justify-center">
        <div class="w-full max-w-5xl">
            <div class="text-center mb-12 animate-float">
                <h1 class="text-5xl md:text-6xl font-bold text-white mb-4 drop-shadow-2xl">
                    ☀️ Weather Dashboard
                </h1>
            </div>

            <!-- Search Bar -->
            <div class="glass rounded-3xl p-8 mb-5 shadow-2xl">
                <form action="/weather" method="GET" class="relative">
                    <div class="flex gap-4">
                        <div class="flex-1 relative">
                            <input
                                type="text"
                                name="city"
                                placeholder="Masukkan nama kota (contoh: Jakarta, Bandung, Surabaya...)"
                                required
                                class="w-full px-6 py-4 bg-white/20 dark:bg-black/20 border-2 border-white/30 dark:border-white/10 rounded-2xl text-white placeholder-white/60 focus:outline-none focus:border-white/60 dark:focus:border-white/30 transition-all duration-300 text-lg"
                            >
                            <div class="absolute right-4 top-1/2 -translate-y-1/2 text-white/40">
                                🔍
                            </div>
                        </div>
                        <button
                            type="submit"
                            class="px-8 py-4 bg-white/30 dark:bg-white/10 hover:bg-white/40 dark:hover:bg-white/20 text-white font-semibold rounded-2xl transition-all duration-300 hover:scale-105 shadow-lg"
                        >
                            Cari
                        </button>
                    </div>
                </form>
            </div>

            <!-- Weather Data Section -->
            @if($weatherData ?? false)
            <div class="space-y-6">

                <!-- Main Weather Card -->
                <div class="glass rounded-3xl p-10 shadow-2xl hover:shadow-3xl transition-all duration-500">
                    <div class="grid md:grid-cols-2 gap-8 items-center">
                        <div class="text-center md:text-left">
                            <div class="flex items-center justify-center md:justify-start gap-4 mb-4">
                                @if(isset($weatherData['weather'][0]['icon']))
                                <img
                                    src="https://openweathermap.org/img/wn/{{ $weatherData['weather'][0]['icon'] }}@4x.png"
                                    alt="Weather Icon"
                                    class="w-32 h-32 drop-shadow-2xl animate-pulse-slow"
                                >
                                @else
                                <div class="text-8xl animate-pulse-slow">🌤️</div>
                                @endif
                                <div>
                                    <h2 class="text-5xl font-bold text-white">
                                        {{ $weatherData['main']['temp'] ?? 'N/A' }}°C
                                    </h2>
                                    <p class="text-white/80 text-lg capitalize mt-2">
                                        {{ $weatherData['weather'][0]['description'] ?? 'N/A' }}
                                    </p>
                                </div>
                            </div>

                            <!-- Nama Kota & Jam Lokal -->
                            <h3 class="text-3xl font-bold text-white mb-2">
                                📍 {{ $weatherData['name'] ?? 'Unknown City' }}
                            </h3>

                            @if(isset($localTimeFormatted))
                            <p class="text-white/70 text-lg">
                                Waktu lokal: {{ $localTimeFormatted }}
                            </p>
                            @endif

                            <p class="text-white/70 text-lg mt-1">
                                Suhu: {{ $weatherData['main']['feels_like'] ?? 'N/A' }}°C
                            </p>
                        </div>

                        <!-- Weather Stats Grid -->
                        <div class="grid grid-cols-2 gap-4">
                            <div class="glass rounded-2xl p-6 hover:scale-105 transition-transform duration-300">
                                <div class="text-4xl mb-2">💧</div>
                                <div class="text-white/70 text-sm mb-1">Kelembaban</div>
                                <div class="text-2xl font-bold text-white">{{ $weatherData['main']['humidity'] ?? 'N/A' }}%</div>
                            </div>

                            <div class="glass rounded-2xl p-6 hover:scale-105 transition-transform duration-300">
                                <div class="text-4xl mb-2">💨</div>
                                <div class="text-white/70 text-sm mb-1">Kec. Angin</div>
                                <div class="text-2xl font-bold text-white">{{ $weatherData['wind']['speed'] ?? 'N/A' }} m/s</div>
                            </div>

                            <div class="glass rounded-2xl p-6 hover:scale-105 transition-transform duration-300">
                                <div class="text-4xl mb-2">📊</div>
                                <div class="text-white/70 text-sm mb-1">Tekanan</div>
                                <div class="text-2xl font-bold text-white">{{ $weatherData['main']['pressure'] ?? 'N/A' }} hPa</div>
                            </div>

                            <div class="glass rounded-2xl p-6 hover:scale-105 transition-transform duration-300">
                                <div class="text-4xl mb-2">👁️</div>
                                <div class="text-white/70 text-sm mb-1">Jarak Pandang</div>
                                <div class="text-2xl font-bold text-white">{{ isset($weatherData['visibility']) ? ($weatherData['visibility']/1000) : 'N/A' }} km</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @else
            <!-- Error State -->
            <div class="glass rounded-3xl p-12 shadow-2xl text-center">
                <div class="text-8xl mb-6 animate-bounce">🌤️</div>
                <h3 class="text-3xl font-bold text-white mb-4">Oops!</h3>
                <p class="text-xl text-white/80 mb-6">
                    Kota "{{ $city ?? '' }}" tidak ditemukan.<br>
                    Coba kota lain seperti "Jakarta" atau "Bandung"!
                </p>
                @if(isset($error))
                <div class="glass rounded-xl p-4 text-white/70 max-w-md mx-auto">
                    <p class="text-sm">{{ $error }}</p>
                </div>
                @endif
            </div>
            @endif
        </div>
    </div>

    <script>
        // Dark Mode Toggle
        function toggleDarkMode() {
            document.documentElement.classList.toggle('dark');
            const isDark = document.documentElement.classList.contains('dark');
            localStorage.setItem('darkMode', isDark);

            document.getElementById('sun-icon').classList.toggle('hidden', !isDark);
            document.getElementById('moon-icon').classList.toggle('hidden', isDark);
        }

        // Load dark mode preference
        if (localStorage.getItem('darkMode') === 'true') {
            document.documentElement.classList.add('dark');
            document.getElementById('sun-icon').classList.remove('hidden');
            document.getElementById('moon-icon').classList.add('hidden');
        }
    </script>
</body>
</html>
