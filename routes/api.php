<?php

use App\Http\Controllers\ApiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Original api/*.php endpoints, exposed under the /api prefix.
|   api/quote.php   ->  POST /api/quote
|   api/spots.php   ->  GET  /api/spots
|   api/cancel.php  ->  GET  /api/cancel
*/

Route::post('/quote', [ApiController::class, 'quote']);
Route::get('/spots', [ApiController::class, 'spots']);
Route::get('/cancel', [ApiController::class, 'cancel']);
