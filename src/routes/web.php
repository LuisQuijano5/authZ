<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('login'); 
});

Route::get('/auth/{provider}/redirect', [AuthController::class, 'redirect']);
Route::get('/auth/{provider}/callback', [AuthController::class, 'callback']);

Route::get('/dashboard', function () {
    return "<h1>Bienvenido, " . auth()->user()->name . "</h1><a href='/logout'>Salir</a>";
})->middleware('auth');