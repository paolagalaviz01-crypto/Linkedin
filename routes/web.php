<?php

use App\Http\Controllers\AutentificacionControler;
use App\Http\Controllers\Api\AuntentificController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\UsuarioController; 
use App\Http\Controllers\RegisterStepsController;
use App\Http\Controllers\NewsletterController;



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



use App\Http\Controllers\ProfileController;

// Ruta protegida por auth
Route::middleware('auth')->group(function () {
    Route::get('/perfil', [ProfileController::class, 'index'])->name('perfil');
});






// Registro por pasos
Route::get('/register', [RegisterStepsController::class, 'step1'])->name('register.step1');
Route::post('/register', [RegisterStepsController::class, 'postStep1']);

Route::get('/register/name', [RegisterStepsController::class, 'step2'])->name('register.step2');
Route::post('/register/name', [RegisterStepsController::class, 'postStep2']);

Route::get('/register/estudiante', [RegisterStepsController::class, 'step3'])->name('register.step3');
Route::post('/register/estudiante', [RegisterStepsController::class, 'postStep3']);

Route::get('/register/profesional', [RegisterStepsController::class, 'step4'])->name('register.step4');
Route::post('/register/profesional', [RegisterStepsController::class, 'postStep4']);

// Ruta para mostrar la confirmación por correo
Route::get('/register/confirmacion', [RegisterStepsController::class, 'confirmacion'])->name('register.confirmacion');

// Ruta para verificar el código enviado
Route::post('/register/verificar-codigo', [RegisterStepsController::class, 'verificarCodigo'])
    ->name('register.verificarCodigo');


Route::post('/register/resend-code', [RegisterStepsController::class, 'resendCode'])->name('register.resendCode');
Route::post('/register/skip-verification', [RegisterStepsController::class, 'skipVerification'])
    ->name('register.skipVerification');

// Mostrar formulario para ingresar número o verificar
Route::get('/register/verificar-telefono', [RegisterStepsController::class, 'showVerificarTelefono'])
    ->name('register.verificarTelefono');

// Enviar código al número ingresado
Route::post('/register/sendPhoneCode', [RegisterStepsController::class, 'sendPhoneCode'])
    ->name('register.sendPhoneCode');

// Verificar código ingresado
Route::post('/register/verificar-telefono', [RegisterStepsController::class, 'verifyPhoneCode'])
    ->name('register.verificarTelefono.post');

// Reenviar código
Route::post('/register/resendPhoneCode', [RegisterStepsController::class, 'resendPhoneCode'])
    ->name('register.resendPhoneCode');

// Resetear número (volver a ingresar número)
Route::post('/register/resetPhoneNumber', [RegisterStepsController::class, 'resetPhoneNumber'])
    ->name('register.phoneNumberReset');

// Verificar más tarde
Route::post('/register/verificar-telefono-luego', [RegisterStepsController::class, 'skipPhoneVerification'])
    ->name('register.verificarTelefono.luego');

 Route::post('/register/phone-number/reset', [RegisterStepsController::class, 'resetPhoneNumber'])
    ->name('register.phoneNumberReset.alt');

// Mostrar formulario para ingresar número de teléfono
Route::get('/register/phone-number', [RegisterStepsController::class, 'showPhoneNumberForm'])
    ->name('register.phoneNumberForm');


    Route::get('/mired', function () {
    return view('mi red'); // el archivo sería resources/views/mired.blade.php
})->name('mi red');


Route::get('/inbox', function () {
    return view('inbox'); 
})->name('inbox');

Route::get('/elementosguardados', function () {
    return view('elementosguardados'); 
})->name('elementosguardados');



// Rutas para Newsletters
Route::middleware(['auth'])->group(function () {
    Route::get('/newsletters', [NewsletterController::class, 'index'])->name('newsletters.index');
    Route::post('/newsletters', [NewsletterController::class, 'store'])->name('newsletters.store');
    Route::get('/newsletters/{newsletter}', [NewsletterController::class, 'show'])->name('newsletters.show');
    Route::put('/newsletters/{newsletter}', [NewsletterController::class, 'update'])->name('newsletters.update');
    Route::delete('/newsletters/{newsletter}', [NewsletterController::class, 'destroy'])->name('newsletters.destroy');
    Route::get('/newsletters/{newsletter}/more', [NewsletterController::class, 'more'])->name('newsletters.more');
});