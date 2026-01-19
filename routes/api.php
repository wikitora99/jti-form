<?php

use App\Http\Controllers\DocumentRequestController;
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

Route::middleware(['api.key', 'throttle:10,1'])->get('/document-requests', [DocumentRequestController::class, 'index']);
Route::middleware('throttle:5,1')->post('/document-requests', [DocumentRequestController::class, 'store']);
