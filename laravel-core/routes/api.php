<?php

use App\Http\Controllers\DataController;
use Illuminate\Support\Facades\Route;
// use Illuminate\Support\Facades\Artisan;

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

// Accessible at: POST http://127.0.0.1/api/update
Route::post('update', [DataController::class, 'update']);

// // Accessible at: GET http://127.0.0.1/api
// Route::get('', [DataController::class, 'index']);

// Accessible at: POST http://127.0.0.1/api/create
Route::post('create', [DataController::class, 'store']);

// Accessible at: GET http://127.0.0.1/api/uuid/{uuid}
// Route::get('find?uuid={uuid}', [DataController::class, 'show']);

// Accessible at: DELETE http://127.0.0.1/api/{uuid}
// Route::delete('delete?uuid={uuid}', [DataController::class, 'destroy']);

// This for migrate to live DB
// Route::get('/run-migration', function () {
//     Artisan::call('migrate --force');
//     return "Database migration completed successfully!";
// });

// This for clear cache in live cPanel
// Route::get('/clear-cache', function() {
//     Artisan::call('config:clear');
//     Artisan::call('config:cache');
//     return "Cache cleared successfully!";
// });