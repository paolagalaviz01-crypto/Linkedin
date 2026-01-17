<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AutentificacionControler;
use App\Http\Controllers\RegisterStepsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MiRedController;
use App\Http\Controllers\InvitationController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ExperienceController;
use App\Http\Controllers\ProfileAvatarController;
use App\Http\Controllers\SkillController;


/*
|--------------------------------------------------------------------------
| Rutas públicas
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('home')
        : view('pantallainicio');
});

Route::get('/index', fn () => view('pantallainicio'));

/*
|--------------------------------------------------------------------------
| Autenticación
|--------------------------------------------------------------------------
*/

Route::get('/login', [AutentificacionControler::class, 'showLogin'])->name('login');
Route::post('/login', [AutentificacionControler::class, 'login'])->name('login.post');
Route::get('/logout', [AutentificacionControler::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Registro por pasos
|--------------------------------------------------------------------------
*/

Route::get('/register', [RegisterStepsController::class, 'step1'])->name('register.step1');
Route::post('/register', [RegisterStepsController::class, 'postStep1']);

Route::get('/register/name', [RegisterStepsController::class, 'step2'])->name('register.step2');
Route::post('/register/name', [RegisterStepsController::class, 'postStep2']);

Route::get('/register/estudiante', [RegisterStepsController::class, 'step3'])->name('register.step3');
Route::post('/register/estudiante', [RegisterStepsController::class, 'postStep3']);

Route::get('/register/profesional', [RegisterStepsController::class, 'step4'])->name('register.step4');
Route::post('/register/profesional', [RegisterStepsController::class, 'postStep4']);

Route::get('/register/confirmacion', [RegisterStepsController::class, 'confirmacion'])->name('register.confirmacion');
Route::post('/register/verificar-codigo', [RegisterStepsController::class, 'verificarCodigo'])->name('register.verificarCodigo');
Route::post('/register/resend-code', [RegisterStepsController::class, 'resendCode'])->name('register.resendCode');
Route::post('/register/skip-verification', [RegisterStepsController::class, 'skipVerification'])->name('register.skipVerification');

/*
|--------------------------------------------------------------------------
| Verificación teléfono
|--------------------------------------------------------------------------
*/

Route::get('/register/verificar-telefono', [RegisterStepsController::class, 'showVerificarTelefono'])->name('register.verificarTelefono');
Route::post('/register/verificar-telefono', [RegisterStepsController::class, 'verifyPhoneCode'])->name('register.verificarTelefono.post');
Route::post('/register/sendPhoneCode', [RegisterStepsController::class, 'sendPhoneCode'])->name('register.sendPhoneCode');
Route::post('/register/resendPhoneCode', [RegisterStepsController::class, 'resendPhoneCode'])->name('register.resendPhoneCode');
Route::post('/register/resetPhoneNumber', [RegisterStepsController::class, 'resetPhoneNumber'])->name('register.phoneNumberReset');
Route::post('/register/verificar-telefono-luego', [RegisterStepsController::class, 'skipPhoneVerification'])->name('register.verificarTelefono.luego');
Route::get('/register/phone-number', [RegisterStepsController::class, 'showPhoneNumberForm'])->name('register.phoneNumberForm');

/*
|--------------------------------------------------------------------------
| Vistas simples
|--------------------------------------------------------------------------
*/

Route::get('/inbox', fn () => view('inbox'))->name('inbox');
Route::get('/elementosguardados', fn () => view('elementosguardados'))->name('elementosguardados');
Route::get('/configuracion', function () {
    return view('configuracion');
})->name('configuracion');

Route::get('/notificaciones', function () {
    return view('notificaciones');
})->name('notificaciones');


Route::middleware('auth')->group(function () {
    Route::get('/grupos', function () {
        return view('grupos');
    })->name('grupos');
});

/*
|--------------------------------------------------------------------------
| Rutas protegidas (auth)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // Home
    Route::get('/home', fn () => view('home'))->name('home');

    // Perfil
    Route::get('/perfil', [ProfileController::class, 'index'])->name('perfil');

    Route::post('/profile/cover', [ProfileController::class, 'updateCover']);

    Route::put('/profile/about', [ProfileController::class, 'updateAbout'])
        ->name('profile.about.update');

    Route::post('/profile/avatar', [ProfileAvatarController::class, 'store']);

    Route::post('/profile/contact', [ProfileController::class, 'updateContact']);

    Route::post('/profile/language', [ProfileController::class, 'updateLanguage']);

    Route::post('/profile/about', [ProfileController::class, 'updateAbout']);

    Route::post('/profile/education', [ProfileController::class, 'updateEducation']);

    Route::post('/profile/experience', [ExperienceController::class, 'store']);
    Route::delete('/profile/experience/{id}', [ExperienceController::class, 'destroy']);

    Route::post('/profile/skills', [SkillController::class, 'store']);
    Route::delete('/profile/skills/{id}', [SkillController::class, 'destroy']);


    // Administración de usuarios
    Route::get('/usuarios/editar/{id}', [UsuarioController::class, 'edit'])->name('usuarios.edit');
    Route::post('/usuarios/actualizar-status/{id}', [UsuarioController::class, 'updateStatus'])->name('usuarios.updateStatus');
    Route::post('/usuarios/eliminar/{id}', [UsuarioController::class, 'destroy'])->name('usuarios.destroy');

    // Admin
    Route::get('/admin', [AdminUserController::class, 'index'])->name('admin.inicioadmin');

    /*
    |--------------------------------------------------------------------------
    | Mi Red
    |--------------------------------------------------------------------------
    */

    Route::get('/mired', [MiRedController::class, 'index'])->name('mired');
    Route::get('/buscar-usuarios', [MiRedController::class, 'buscar'])->name('buscar.usuarios');
    Route::get('/connections', [MiRedController::class, 'connections'])->name('connections');

    Route::post('/invitar/{id}', [InvitationController::class, 'enviar'])->name('invitar.usuario');
    Route::post('/aceptar/{id}', [InvitationController::class, 'aceptar'])->name('invitar.aceptar');
    Route::post('/ignorar/{id}', [InvitationController::class, 'ignorar'])->name('invitar.ignorar');
    Route::post('/retirar/{id}', [InvitationController::class, 'retirar'])->name('invitar.retirar');
    


    Route::get('/gestionar-invitaciones', [MiRedController::class, 'gestionarInvitaciones'])->name('gestionarInvitaciones');
    Route::get('/invitaciones/recibidas', [MiRedController::class, 'recibidas'])->name('invitaciones.recibidas');
    Route::get('/invitaciones/enviadas', [MiRedController::class, 'enviadas'])->name('invitaciones.enviadas');
    Route::delete('/invitaciones/{id}/retirar', [MiRedController::class, 'retirar'])->name('invitaciones.retirar');
    

    /*
    |--------------------------------------------------------------------------
    | Newsletters
    |--------------------------------------------------------------------------
    */

    Route::get('/newsletters', [NewsletterController::class, 'index'])->name('newsletters.index');
    Route::post('/newsletters', [NewsletterController::class, 'store'])->name('newsletters.store');
    Route::get('/newsletters/{newsletter}', [NewsletterController::class, 'show'])->name('newsletters.show');
    Route::put('/newsletters/{newsletter}', [NewsletterController::class, 'update'])->name('newsletters.update');
    Route::delete('/newsletters/{newsletter}', [NewsletterController::class, 'destroy'])->name('newsletters.destroy');
    Route::get('/newsletters/{newsletter}/more', [NewsletterController::class, 'more'])->name('newsletters.more');

    /*
    |--------------------------------------------------------------------------
    | Posts
    |--------------------------------------------------------------------------
    */

    Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
    Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
    Route::put('/posts/{id}', [PostController::class, 'update'])->name('posts.update');
    Route::delete('/posts/{id}', [PostController::class, 'destroy'])->name('posts.destroy');

    Route::post('/posts/{id}/comments', [PostController::class, 'storeComment']);
    Route::get('/posts/{id}/comments', [PostController::class, 'comments']);
    Route::delete('/comments/{id}', [PostController::class, 'destroyComment']);

    Route::post('/posts/{id}/react', [PostController::class, 'react']);
    Route::get('/posts/{id}/reactions', [PostController::class, 'reactions']);
});
