<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ReservationController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Maps the original parking_db PHP pages to Blade views.
|
| Original page      ->  Laravel route
| -----------------------  --------------------
| index.php          ->  GET /
| login.php          ->  GET/POST /login
| register.php       ->  GET/POST /register
| logout.php         ->  GET /logout
| lots.php           ->  GET /lots
| reserve.php        ->  GET /reserve
| confirm.php        ->  POST /confirm
| ticket.php         ->  GET /ticket
| payments.php       ->  GET /payments, POST /payments/upload
| history.php        ->  GET /history
| contme.html        ->  GET /contact
| admin/index.php    ->  GET /admin
| api/quote.php      ->  POST /api/quote        (routes/api.php)
| api/spots.php      ->  GET  /api/spots        (routes/api.php)
| api/cancel.php     ->  GET  /api/cancel       (routes/api.php)
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/lots', [ReservationController::class, 'lots'])->name('lots');
Route::get('/reserve', [ReservationController::class, 'reserve'])->name('reserve');
Route::post('/confirm', [ReservationController::class, 'confirm'])->name('confirm');
Route::get('/ticket', [ReservationController::class, 'ticket'])->name('ticket');
Route::get('/payments', [ReservationController::class, 'payments'])->name('payments');
Route::post('/payments/upload', [ReservationController::class, 'uploadPayment'])->name('payments.upload');
Route::get('/history', [ReservationController::class, 'history'])->name('history');

Route::view('/contact', 'contact')->name('contact');

Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');
