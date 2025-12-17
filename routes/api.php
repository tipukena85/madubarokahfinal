<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// ============================================================================
// TRIPAY API ROUTES
// ============================================================================
Route::prefix('tripay')->group(function () {
    // Callback dari Tripay server (POST, no auth, no CSRF)
    Route::post('/callback', [\App\Http\Controllers\Api\TripayCallbackController::class, 'callback']);
    
    // Return redirect (GET, untuk user yang kembali dari halaman payment)
    Route::get('/return', [\App\Http\Controllers\Api\TripayCallbackController::class, 'return']);
});