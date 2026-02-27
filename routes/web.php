<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;


Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [TaskController::class, 'dashboard'])
        ->name('dashboard');

    // Task 
    Route::resource('tasks', TaskController::class);

});

// Breeze auth routes
require __DIR__.'/auth.php';