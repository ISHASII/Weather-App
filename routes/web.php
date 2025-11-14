<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WeatherController;

Route::get('/', [WeatherController::class, 'index'])->name('weather.index');
Route::get('/weather', [WeatherController::class, 'index'])->name('weather.search');
Route::get('/weather/api', [WeatherController::class, 'api'])->name('weather.api');