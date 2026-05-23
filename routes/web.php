<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AuditoriaLogController;
use App\Http\Controllers\Admin\CodigoQrController;
use App\Http\Controllers\Admin\EquipoController;
use App\Http\Controllers\Admin\LigaController;
use App\Http\Controllers\Admin\NotificacionController;
use App\Http\Controllers\Admin\PartidoController;
use App\Http\Controllers\Admin\PrediccionController;
use App\Http\Controllers\Admin\PremioController;
use App\Http\Controllers\Admin\RankingController;
use App\Http\Controllers\Admin\UsuarioController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegistroQrController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Usuario\OnboardingController;
use App\Http\Controllers\Usuario\PreferenciaController;
use App\Http\Controllers\WorldCupController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/login', [LoginController::class, 'showLoginForm'])
    ->name('login');

Route::post('/login', [LoginController::class, 'login'])
    ->name('login.store');

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::get('/registro-qr/{token}', [RegistroQrController::class, 'mostrarFormulario'])
    ->name('registro.qr');

Route::post('/registro-qr/{token}', [RegistroQrController::class, 'registrar'])
    ->name('registro.qr.store');

Route::middleware('auth')->group(function () {
    Route::get('/onboarding', [OnboardingController::class, 'show'])
        ->name('onboarding.show');

    Route::post('/onboarding', [OnboardingController::class, 'store'])
        ->name('onboarding.store');

    Route::post('/onboarding/omitir', [OnboardingController::class, 'skip'])
        ->name('onboarding.skip');

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::patch('/usuario/equipo-favorito', [PreferenciaController::class, 'actualizarEquipoFavorito'])
        ->name('usuario.equipo_favorito');

    Route::post('/usuario/seguir-equipo', [PreferenciaController::class, 'seguirEquipo'])
        ->name('usuario.seguir_equipo');

    Route::delete('/usuario/seguir-equipo/{equipo}', [PreferenciaController::class, 'dejarEquipo'])
        ->name('usuario.dejar_equipo');

    Route::post('/usuario/seguir-liga', [PreferenciaController::class, 'seguirLiga'])
        ->name('usuario.seguir_liga');

    Route::delete('/usuario/seguir-liga/{liga}', [PreferenciaController::class, 'dejarLiga'])
        ->name('usuario.dejar_liga');

    Route::prefix('mundial')->name('worldcup.')->group(function () {
        Route::get('/',           [WorldCupController::class, 'index'])          ->name('index');
        Route::get('/partidos',   [WorldCupController::class, 'fixtures'])       ->name('fixtures');
        Route::get('/fecha',      [WorldCupController::class, 'fixturesByDate']) ->name('fixtures.date');
        Route::get('/ayer',       [WorldCupController::class, 'yesterday'])      ->name('yesterday');
        Route::get('/equipos',    [WorldCupController::class, 'teams'])          ->name('teams');

        Route::post('/prediccion', [WorldCupController::class, 'storePrediction'])
            ->name('prediction.store');
    });
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/codigos-qr', [CodigoQrController::class, 'index'])
        ->name('codigos_qr.index');

    Route::post('/codigos-qr/generar', [CodigoQrController::class, 'generar'])
        ->name('codigos_qr.generar');

    Route::get('/codigos-qr/{codigoQr}', [CodigoQrController::class, 'show'])
        ->name('codigos_qr.show');

    Route::get('/codigos-qr/{codigoQr}/descargar', [CodigoQrController::class, 'descargar'])
        ->name('codigos_qr.descargar');

    Route::patch('/codigos-qr/{codigoQr}/bloquear', [CodigoQrController::class, 'bloquear'])
        ->name('codigos_qr.bloquear');

    Route::patch('/codigos-qr/{codigoQr}/reactivar', [CodigoQrController::class, 'reactivar'])
        ->name('codigos_qr.reactivar');

    Route::patch('/codigos-qr/{codigoQr}/deshabilitar', [CodigoQrController::class, 'deshabilitar'])
        ->name('codigos_qr.deshabilitar');

    Route::patch('/codigos-qr/{codigoQr}/restaurar', [CodigoQrController::class, 'restaurar'])
        ->name('codigos_qr.restaurar');

    Route::get('/usuarios', [UsuarioController::class, 'index'])
        ->name('usuarios.index');

    Route::get('/usuarios/{user}', [UsuarioController::class, 'show'])
        ->name('usuarios.show');

    Route::patch('/usuarios/{user}/activar', [UsuarioController::class, 'activar'])
        ->name('usuarios.activar');

    Route::patch('/usuarios/{user}/desactivar', [UsuarioController::class, 'desactivar'])
        ->name('usuarios.desactivar');

    Route::patch('/usuarios/{user}/bloquear', [UsuarioController::class, 'bloquear'])
        ->name('usuarios.bloquear');

    Route::patch('/usuarios/{user}/rol', [UsuarioController::class, 'cambiarRol'])
        ->name('usuarios.rol');

    Route::get('/logs', [AuditoriaLogController::class, 'index'])->name('logs.index');
    Route::get('/logs/{log}', [AuditoriaLogController::class, 'show'])->name('logs.show');

    Route::get('/equipos', [EquipoController::class, 'index'])->name('equipos.index');
    Route::get('/equipos/crear', [EquipoController::class, 'create'])->name('equipos.create');
    Route::post('/equipos', [EquipoController::class, 'store'])->name('equipos.store');
    Route::get('/equipos/{equipo}', [EquipoController::class, 'show'])->name('equipos.show');
    Route::get('/equipos/{equipo}/editar', [EquipoController::class, 'edit'])->name('equipos.edit');
    Route::put('/equipos/{equipo}', [EquipoController::class, 'update'])->name('equipos.update');
    Route::patch('/equipos/{equipo}/activar', [EquipoController::class, 'activar'])->name('equipos.activar');
    Route::patch('/equipos/{equipo}/desactivar', [EquipoController::class, 'desactivar'])->name('equipos.desactivar');

    Route::get('/ligas', [LigaController::class, 'index'])->name('ligas.index');
    Route::get('/ligas/crear', [LigaController::class, 'create'])->name('ligas.create');
    Route::post('/ligas', [LigaController::class, 'store'])->name('ligas.store');
    Route::get('/ligas/{liga}', [LigaController::class, 'show'])->name('ligas.show');
    Route::get('/ligas/{liga}/editar', [LigaController::class, 'edit'])->name('ligas.edit');
    Route::put('/ligas/{liga}', [LigaController::class, 'update'])->name('ligas.update');
    Route::patch('/ligas/{liga}/activar', [LigaController::class, 'activar'])->name('ligas.activar');
    Route::patch('/ligas/{liga}/desactivar', [LigaController::class, 'desactivar'])->name('ligas.desactivar');

    Route::get('/partidos', [PartidoController::class, 'index'])->name('partidos.index');
    Route::get('/partidos/crear', [PartidoController::class, 'create'])->name('partidos.create');
    Route::post('/partidos', [PartidoController::class, 'store'])->name('partidos.store');
    Route::get('/partidos/{partido}', [PartidoController::class, 'show'])->name('partidos.show');
    Route::get('/partidos/{partido}/editar', [PartidoController::class, 'edit'])->name('partidos.edit');
    Route::put('/partidos/{partido}', [PartidoController::class, 'update'])->name('partidos.update');
    Route::patch('/partidos/{partido}/cancelar', [PartidoController::class, 'cancelar'])->name('partidos.cancelar');
    Route::patch('/partidos/{partido}/en-vivo', [PartidoController::class, 'enVivo'])->name('partidos.en_vivo');
    Route::patch('/partidos/{partido}/suspender', [PartidoController::class, 'suspender'])->name('partidos.suspender');
    Route::patch('/partidos/{partido}/finalizar', [PartidoController::class, 'finalizar'])->name('partidos.finalizar');

    Route::get('/predicciones', [PrediccionController::class, 'index'])->name('predicciones.index');
    Route::get('/predicciones/{prediccion}', [PrediccionController::class, 'show'])->name('predicciones.show');
    Route::get('/predicciones/{prediccion}/editar', [PrediccionController::class, 'edit'])->name('predicciones.edit');
    Route::put('/predicciones/{prediccion}', [PrediccionController::class, 'update'])->name('predicciones.update');
    Route::patch('/predicciones/{prediccion}/anular', [PrediccionController::class, 'anular'])->name('predicciones.anular');
    Route::patch('/predicciones/{prediccion}/restaurar', [PrediccionController::class, 'restaurar'])->name('predicciones.restaurar');

    Route::get('/ranking', [RankingController::class, 'index'])->name('ranking.index');
    Route::get('/ranking/{ranking}', [RankingController::class, 'show'])->name('ranking.show');
    Route::patch('/ranking/recalcular', [RankingController::class, 'recalcular'])->name('ranking.recalcular');

    Route::get('/premios', [PremioController::class, 'index'])->name('premios.index');
    Route::get('/premios/crear', [PremioController::class, 'create'])->name('premios.create');
    Route::post('/premios', [PremioController::class, 'store'])->name('premios.store');
    Route::get('/premios/{premio}', [PremioController::class, 'show'])->name('premios.show');
    Route::get('/premios/{premio}/editar', [PremioController::class, 'edit'])->name('premios.edit');
    Route::put('/premios/{premio}', [PremioController::class, 'update'])->name('premios.update');
    Route::patch('/premios/{premio}/activar', [PremioController::class, 'activar'])->name('premios.activar');
    Route::patch('/premios/{premio}/desactivar', [PremioController::class, 'desactivar'])->name('premios.desactivar');
    Route::patch('/premios/{premio}/marcar-entregado', [PremioController::class, 'marcarEntregado'])->name('premios.marcar_entregado');

    Route::get('/notificaciones', [NotificacionController::class, 'index'])->name('notificaciones.index');
    Route::get('/notificaciones/crear', [NotificacionController::class, 'create'])->name('notificaciones.create');
    Route::post('/notificaciones', [NotificacionController::class, 'store'])->name('notificaciones.store');
    Route::get('/notificaciones/{notificacion}', [NotificacionController::class, 'show'])->name('notificaciones.show');
    Route::get('/notificaciones/{notificacion}/editar', [NotificacionController::class, 'edit'])->name('notificaciones.edit');
    Route::put('/notificaciones/{notificacion}', [NotificacionController::class, 'update'])->name('notificaciones.update');
    Route::patch('/notificaciones/{notificacion}/cancelar', [NotificacionController::class, 'cancelar'])->name('notificaciones.cancelar');
    Route::patch('/notificaciones/{notificacion}/marcar-enviada', [NotificacionController::class, 'marcarEnviada'])->name('notificaciones.marcar_enviada');
});
