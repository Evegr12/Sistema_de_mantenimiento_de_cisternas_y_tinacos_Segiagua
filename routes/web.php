<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LogoutController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\AdminController;
use Illuminate\Http\Request;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\PermisoController;

    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'show'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);

    Route::post('/logout', [LogoutController::class, 'logout'])->name('logout');
    // Ruta home (después de login, redirige según rol)
    Route::get('/home', [HomeController::class, 'index'])->middleware('auth')->name('home');


    // Rutas por roles
    Route::get('/administrador', [AdminController::class, 'index'])->name('admin.home');
    Route::get('/capturista', [HomeController::class, 'index'])->name('capturista.home');
    Route::get('/extractor', fn() => view('auth.home-extractor'))->name('extractor.home');
    Route::get('/limpiador', fn() => view('auth.home-limpiador'))->name('limpiador.home');
    Route::get('/llenador', fn() => view('auth.home-llenador'))->name('llenador.home');

    Route::middleware(['auth'])->group(function () {
        Route::resource('reportes', ReporteController::class);
    });

    Route::get('/reportes/create', [ReporteController::class, 'create'])->name('reportes.create');
    Route::post('/reportes', [ReporteController::class, 'store'])->name('reportes.store');
    Route::post('/reportes/{id}', [ReporteController::class, 'show'])->name('reportes.show');
    Route::get('/reportes', [ReporteController::class, 'index'])->name('reportes.index');
    Route::get('/reportes/{id}/edit', [ReporteController::class, 'edit'])->name('reportes.edit');
    Route::put('/reportes/{id}', [ReporteController::class, 'update'])->name('reportes.update');
    Route::put('/reportes/{id}', [ReporteController::class, 'destroy'])->name('reportes.delete');
    //Route::get('/test', fn() => view('auth.test'))->name('test');
    Route::get('/colonias/{alcaldia}', [ReporteController::class, 'colonias']);
    Route::get('/reportes/alcaldia/{id}', [ReporteController::class, 'porAlcaldia'])->name('reportes.porAlcaldia');


    Route::prefix('admin')->middleware('auth')->group(function () {
        Route::get('/usuarios', [UsuarioController::class, 'index'])->name('admin.usuarios');
        Route::get('/permisos', [PermisoController::class, 'index'])->name('admin.permisos');
        Route::get('/permisos/{user}/edit', [PermisoController::class, 'edit'])->name('admin.permisos.edit');
    Route::put('/permisos/{user}', [PermisoController::class, 'update'])->name('admin.permisos.update');

    });

    Route::middleware(['auth'])->group(function () {
    Route::get('/usuarios', [UsuarioController::class, 'index'])->name('usuarios.index');
    Route::get('/usuarios/create', [UsuarioController::class, 'create'])->name('usuarios.create');
    Route::post('/usuarios', [UsuarioController::class, 'store'])->name('usuarios.store');
    Route::get('/usuarios/{user}/edit', [UsuarioController::class, 'edit'])->name('usuarios.edit');
    Route::put('/usuarios/{user}', [UsuarioController::class, 'update'])->name('usuarios.update');
    Route::delete('/usuarios/{user}', [UsuarioController::class, 'destroy'])->name('usuarios.destroy');
    });



 