<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChartController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/charts', [ChartController::class, 'dashboard'])->name('charts.dashboard');
Route::get('/charts/{type}', [ChartController::class, 'show'])->name('charts.type');
