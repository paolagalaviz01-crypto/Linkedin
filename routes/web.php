<?php

use App\Http\Controllers\AutentificacionControler;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;

Route::get('/login', [AutentificacionControler::class, 'showLogin'])->name('login');
Route::post('/login', [AutentificacionControler::class, 'login'])->name('login.post');
Route::get('/logout', [AutentificacionControler::class, 'logout'])->name('logout');


// Vistas para redirigir según el tipo de usuario
Route::get('/admin', function () {
    return view('admin.dashboard');
})->name('admin.dashboard');

Route::get('/home', function () {
    return view('home');
})->name('home');

Route::get('/', function () {
    return view('perfil');
});

Route::get('/register', [RegisterController::class, 'show']);
Route::post('/register', [RegisterController::class, 'register']);