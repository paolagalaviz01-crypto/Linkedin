<?php

use App\Http\Controllers\AutentificacionControler;
use App\Http\Controllers\Api\AuntentificController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;

Route::get('/login', [AutentificacionControler::class, 'showLogin'])->name('login');
Route::post('/login', [AutentificacionControler::class, 'login'])->name('login.post');
Route::get('/logout', [AutentificacionControler::class, 'logout'])->name('logout');

use App\Http\Controllers\UsuarioController; // Asegúrate de crear este controlador
//admin tabla
Route::get('/', [UsuarioController::class, 'index']); 
Route::get('/usuarios/crear', [UsuarioController::class, 'create']); 
Route::get('/usuarios/editar/{id}', [UsuarioController::class, 'edit']); 
Route::post('/usuarios/eliminar/{id}', [UsuarioController::class, 'destroy']); 


// Vistas para redirigir según el tipo de usuario
Route::get('/admin', function () {
    return view('admin.dashboard');
})->middleware('auth.session')->name('admin.dashboard');

Route::post('/api/logout', [AuntentificController::class, 'logout'])
    ->middleware('auth.session'); // Protege que solo usuarios logueados puedan usarlo

Route::get('/home', function () {
    return view('home');
})->middleware('auth.session')->name('home');

Route::get('/index', function () {
    return view('pantallainicio');
});

Route::get('/', function () {
    return view('admin_usuarios'); 
});

Route::get('/register', [RegisterController::class, 'show']);
Route::post('/register', [RegisterController::class, 'register']);