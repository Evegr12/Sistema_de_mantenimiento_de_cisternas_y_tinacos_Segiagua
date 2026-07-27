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
use App\Http\Controllers\LimpiadorController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\ConfiguracionController;

    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    
    Route::get('/register', [RegisterController::class, 'show'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);

    Route::post('/logout', [LogoutController::class, 'logout'])->name('logout');
    // Ruta home (después de login, redirige según rol)
    Route::get('/home', [HomeController::class, 'index'])->middleware('auth')->name('home');
    
    Route::get('/perfil', [PerfilController::class, 'index'])->name('perfil');
    Route::post('/perfil/actualizar', [PerfilController::class, 'update'])->name('perfil.update')->middleware('auth');

    Route::get('/configuracion', [ConfiguracionController::class, 'index'])->name('configuracion');
    Route::post('/configuracion/actualizar', [ConfiguracionController::class, 'update'])->name('configuracion.update')->middleware('auth');

    // Rutas por roles
    //administrador
    Route::get('/administrador', [AdminController::class, 'index'])->name('admin.home');
    //eliminar reporte de la vista
    Route::delete('/reportes/{id}', [ReporteController::class, 'eliminar'])->name('reportes.delete');
    // Reactivar un reporte eliminado
    Route::put('/reportes/{id}/reactivar', [ReporteController::class, 'reactivar'])->name('reportes.reactivar');

    
    Route::prefix('administrador')->middleware('auth')->group(function () {
        Route::get('/usuarios', [UsuarioController::class, 'index'])->name('admin.usuarios');
        Route::get('/permisos', [PermisoController::class, 'index'])->name('admin.permisos');
        //Route::get('/permisos/{user}/edit', [PermisoController::class, 'edit'])->name('admin.permisos.edit');
        Route::put('/permisos/{user}', [PermisoController::class, 'update'])->name('admin.permisos.update');
    });

    Route::middleware(['auth'])->group(function () {
        Route::get('/usuarios', [UsuarioController::class, 'index'])->name('usuarios.index');
        Route::get('/usuarios/create', [UsuarioController::class, 'create'])->name('usuarios.create');
        Route::post('/usuarios', [UsuarioController::class, 'store'])->name('usuarios.store');
        Route::get('/usuarios/{user}/edit', [UsuarioController::class, 'edit'])->name('usuarios.edit');
        Route::put('/usuarios/{user}', [UsuarioController::class, 'update'])->name('usuarios.update');
        //Desactivar usuario
        Route::put('/usuarios/{user}', [UsuarioController::class, 'destroy'])->name('usuarios.destroy');
        // Ruta para activar usuario
        Route::patch('/usuarios/{user}/activar', [UsuarioController::class, 'activate'])->name('usuarios.activate');
    });
    // Mostrar formulario de asignar procesos
    Route::get('/procesos/asignar/{reporte}', [ProcesoController::class, 'formularioAsignar'])->name('asignar.extraccion');
    // Asignar proceso
    Route::post('/procesos/asignar', [ProcesoController::class, 'asignar'])->name('procesos.asignarProceso');
    // Cancelar proceso
    Route::put('/procesos/cancelar/{id}', [ProcesoController::class, 'cancelar'])->name('procesos.cancelar');
    // Reactivar proceso
    Route::put('/procesos/{id}/reactivar', [ProcesoController::class, 'reactivar'])->name('procesos.reactivar');


    //capturista
    Route::get('/capturista', [HomeController::class, 'index'])->name('capturista.home');
    Route::get('/reportes/create', [ReporteController::class, 'create'])->name('reportes.create');
    Route::post('/reportes', [ReporteController::class, 'store'])->name('reportes.store');
    Route::get('/reportes/{id}', [ReporteController::class, 'show'])->name('reportes.show');
    Route::get('/reportes', [ReporteController::class, 'index'])->name('reportes.index');
    Route::get('/reportes/{id}/edit', [ReporteController::class, 'edit'])->name('reportes.edit');
    Route::put('/reportes/{id}', [ReporteController::class, 'update'])->name('reportes.update');

    // Extractor
    Route::get('/extractor', [HomeController::class, 'homeExtractor'])->name('extractor.home');
    Route::post('/extractor/extraccion/{id}/completar', [ExtractorController::class, 'marcarExtraccion'])->name('extractor.marcarExtraccion');
    Route::get('/procesos/{id}', [ProcesoController::class, 'show'])->name('procesos.show');

    // Limpiador
    Route::get('/limpiador', [HomeController::class, 'homeLimpiador'])->name('limpiador.home');
    Route::post('/limpiador/lavado/{id}', [LimpiadorController::class, 'marcarLimpieza'])->name('limpiador.marcarLavado');

    // Llenador
    Route::get('/llenador', [HomeController::class, 'homeLlenador'])->name('llenador.home');
    Route::post('/llenador/llenado/{id}', [LlenadorController::class, 'marcarLlenado'])->name('llenador.marcarLlenado');


    //Route::get('/test', fn() => view('auth.test'))->name('test');
    Route::get('/colonias/{alcaldia}', [ReporteController::class, 'colonias']);
    Route::get('/reportes/alcaldia/{id}', [ReporteController::class, 'porAlcaldia'])->name('reportes.porAlcaldia');



 