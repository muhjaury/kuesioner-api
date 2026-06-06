<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return response()->json([
        'app_name'   => config('app.name'),
        'api_version' => '1.0.0',
        'status'     => 'Healthy',
        'message'    => 'Welcome to the Kuesioner API',
        // 'docs_url'   => url('/api/documentation') // Optional, if you have docs
    ], 200);
});

// This for clear cache in live cPanel
Route::get('/clear-cache', function () {
    Artisan::call('config:clear');
    Artisan::call('config:cache');
    return "Cache cleared successfully!";
});
