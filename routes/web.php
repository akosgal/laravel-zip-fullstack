<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CityController;
use App\Http\Controllers\Admin\CountyController as AdminCountyController;
use App\Http\Controllers\Admin\CityController as AdminCityController;

Route::redirect('/', '/cities');

Route::get('/cities', [CityController::class, 'index'])->name('cities.index');
Route::get('/cities/export', [CityController::class, 'export'])->name('cities.export');
Route::post('/cities/email', [CityController::class, 'email'])->name('cities.email');

Route::view('/dashboard', 'dashboard')->middleware(['auth'])->name('dashboard');

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('counties', AdminCountyController::class)->only(['index','create','store','destroy']);
    Route::resource('cities',   AdminCityController::class)->only(['index','create','store','destroy']);
});

require __DIR__.'/auth.php';