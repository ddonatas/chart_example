<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChartController;


Route::get('/', [ChartController::class, 'index'])->name('charts.index');
Route::get('/charts', [ChartController::class, 'index'])->name('charts.index');
Route::get('/charts/{type}', [ChartController::class, 'show'])->name('charts.type');
