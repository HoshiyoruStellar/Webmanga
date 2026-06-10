<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - Versioned
|--------------------------------------------------------------------------
|
| ShokuX Restaurant API with versioning support
| Load versioned API routes below
|
*/

// User endpoint (deprecated - use v1/v2 instead)
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Load API Version Routes
require __DIR__.'/api_v1.php';
require __DIR__.'/api_v2.php';

// API Info
Route::get('/', function () {
    return response()->json([
        'message' => 'ShokuX Restaurant API',
        'current_version' => 'v2',
        'available_versions' => ['v1', 'v2'],
        'base_url' => '/api',
        'documentation' => '/docs',
    ]);
})->name('api.index');

