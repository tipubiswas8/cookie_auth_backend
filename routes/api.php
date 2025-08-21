<?php

use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::post('login', [AuthController::class, 'login']);

Route::middleware('cookie_then_auth')->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);
    Route::get('/user', function (Request $request) {
        //    return response()->json($request->user());
        return response()->json(Auth::user());
    });
    Route::get('/all-users', [AuthController::class, 'getUsers']);
});


Route::get('/passport-client', function () {
    // Run the artisan command
    Artisan::call('passport:client --personal');

    // Get the output if needed
    $output = Artisan::output();

    return response()->json([
        'message' => 'Personal access client created.',
        'output' => $output,
    ]);
});
