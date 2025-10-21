<?php

use App\Http\Controllers\AutentificacionControler;
use App\Http\Controllers\Api\AuntentificController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\UsuarioController; 


Route::get('/login', [AutentificacionControler::class, 'showLogin'])->name('login');
Route::post('/login', [AutentificacionControler::class, 'login'])->name('login.post');
Route::get('/logout', [AutentificacionControler::class, 'logout'])->name('logout');


//admin tabla
Route::get('/', [UsuarioController::class, 'index']); 
Route::get('/usuarios/crear', [UsuarioController::class, 'create']); 
Route::get('/usuarios/editar/{id}', [UsuarioController::class, 'edit']); 
Route::post('/usuarios/eliminar/{id}', [UsuarioController::class, 'destroy']); 



Route::get('/admin', [AdminUserController::class, 'index'])->name('admin.inicioadmin');





Route::post('/api/logout', [AuntentificController::class, 'logout'])
    ->middleware('auth.session'); // Protege que solo usuarios logueados puedan usarlo

Route::get('/home', function () {
    return view('home');
})->middleware('auth.session')->name('home');

Route::get('/index', function () {
    return view('pantallainicio');
});

Route::get('/', function () {
    return view('pantallainicio'); 
});

Route::get('/register', [RegisterController::class, 'show']);
Route::post('/register', [RegisterController::class, 'register']);


Route::get('/usuarios/editar/{id}', [UsuarioController::class, 'edit'])->name('usuarios.edit');
Route::post('/usuarios/actualizar-status/{id}', [UsuarioController::class, 'updateStatus'])->name('usuarios.updateStatus');
Route::post('/usuarios/eliminar/{id}', [UsuarioController::class, 'destroy'])->name('usuarios.destroy');
