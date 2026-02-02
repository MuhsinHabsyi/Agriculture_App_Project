<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FieldController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\OperationalCostController;
use App\Http\Controllers\RiceInventoryController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Group Middleware Auth (Hanya yang sudah login)
Route::middleware(['auth', 'verified'])->group(function () {

    // Route Aplikasi
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('fields', FieldController::class);
    Route::resource('activities', ActivityController::class);
    Route::resource('materials', MaterialController::class);
    Route::resource('costs', OperationalCostController::class);
    Route::resource('rice', RiceInventoryController::class);
    Route::post('rice/harvest', [RiceInventoryController::class, 'addHarvest'])->name('rice.harvest');

    // Route profile bawaan Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
