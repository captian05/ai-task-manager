<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

Route::post('/login', function (Request $request) {

    $request->validate([
        'email' => 'required|email',
        'password' => 'required'
    ]);

    $user = User::where('email', $request->email)->first();

    if (! $user || ! Hash::check($request->password, $user->password)) {
        return response()->json([
            'message' => 'Invalid credentials'
        ], 401);
    }

    $token = $user->createToken('api-token')->plainTextToken;

    return response()->json([
        'token' => $token
    ]);
});

Route::middleware('auth:sanctum')->group(function () {

    // Get all tasks
    Route::get('/tasks', [TaskController::class, 'apiIndex']);

    // Create task
    Route::post('/tasks', [TaskController::class, 'apiStore']);

    // Update task status only
    Route::patch('/tasks/{task}/status', [TaskController::class, 'updateStatus']);

    // Get AI summary
    Route::get('/tasks/{task}/ai-summary', [TaskController::class, 'getAISummary']);
});