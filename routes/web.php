<?php

use App\Http\Controllers\Auth\RegisterUserController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AdminPanelController;
use App\Http\Controllers\Auth\SessionController;

use Illuminate\Support\Facades\Route;

Route::get('/', function () {  return view('index'); })->name('home');
Route::get('/sign-up', [RegisterUserController::class, 'create'])->name('register');
Route::post('/sign-up', [RegisterUserController::class, 'store'])->name('register.store');

Route::get('/login', [SessionController::class, 'create'])->name('login');
Route::post('/login', [SessionController::class, 'store'])->name('login.store');
Route::delete('logout', [SessionController::class, 'destroy'])->name('logout');


Route::middleware(['admin'])->prefix('admin-panel')->group(function () {
    Route::get('/', [AdminPanelController::class, 'index']);

    // Day Routes
});