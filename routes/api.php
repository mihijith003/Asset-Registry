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

// Inbound integration API (another system pushes assets in). Auth: Bearer ASSET_API_KEY.
Route::prefix('v1')->middleware(['api.key', 'throttle:120,1'])->group(function () {
    Route::get('/assets/schema', [\App\Http\Controllers\Api\AssetApiController::class, 'schema']);
    Route::post('/assets', [\App\Http\Controllers\Api\AssetApiController::class, 'store']);
});
