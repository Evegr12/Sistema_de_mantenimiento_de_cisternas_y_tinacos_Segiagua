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

    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'show'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);

    Route::post('/logout', [LogoutController::class, 'logout'])->name('logout');
    // Ruta home (después de login, redirige según rol normalmente)
    Route::get('/home', [HomeController::class, 'index']);

// Rutas protegidas por autenticación


    Route::get('/administrador', [AdminController::class, 'index'])->name('admin.home');
    Route::get('/capturista', fn() => view('auth.home-capturista'))->name('capturista.home');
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




 