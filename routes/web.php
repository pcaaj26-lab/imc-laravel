<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ImcController;

Route::get('/', [ImcController::class, 'index']);
Route::post('/', [ImcController::class, 'store'])->name('imc.store'); 


Route::get('/', [ImcController::class, 'index']);

Route::get('/dash', function () {
    return view('imc.dashboard');
});

Route::get('/login', function () {
    return view('login.login');
});