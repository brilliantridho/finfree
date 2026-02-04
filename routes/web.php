<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SimulationController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/simulasi', [SimulationController::class, 'create'])->name('simulasi.create');
Route::post('/simulasi', [SimulationController::class, 'store'])->name('simulasi.store');