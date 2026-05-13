<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CodigoQr;
use App\Models\Equipo;
use App\Models\Liga;
use App\Models\Notificacion;
use App\Models\Partido;
use App\Models\Prediccion;
use App\Models\Ranking;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_usuarios' => User::count(),
            'usuarios_activos' => User::where('estado', 'activo')->count(),
            'usuarios_bloqueados' => User::where('estado', 'bloqueado')->count(),
            'admins_activos' => User::where('rol', 'admin')->where('estado', 'activo')->count(),
            'total_qrs' => CodigoQr::count(),
            'qrs_disponibles' => CodigoQr::where('estado', 'disponible')->count(),
            'qrs_usados' => CodigoQr::where('estado', 'usado')->count(),
            'qrs_bloqueados' => CodigoQr::where('estado', 'bloqueado')->count(),
            'qrs_deshabilitados' => CodigoQr::where('estado', 'deshabilitado')->count(),
            'equipos_activos' => Equipo::where('estado', 'activo')->count(),
            'ligas_activas' => Liga::where('estado', 'activa')->count(),
            'partidos_programados' => Partido::where('estado', 'programado')->count(),
            'predicciones_registradas' => Prediccion::where('estado', 'registrada')->count(),
            'notificaciones_pendientes' => Notificacion::where('estado', 'pendiente')->count(),
        ];

        $ranking = Ranking::with('usuario')
            ->orderByRaw('posicion_actual is null')
            ->orderBy('posicion_actual')
            ->orderByDesc('puntos_totales')
            ->limit(5)
            ->get();

        $ultimosUsuarios = User::orderByDesc('fecha_registro')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        $ultimosQrs = CodigoQr::with('generadoPor')
            ->orderByDesc('fecha_generacion')
            ->orderByDesc('id_qr')
            ->limit(5)
            ->get();

        $proximosPartidos = Partido::with(['liga', 'equipoLocal', 'equipoVisitante'])
            ->where('estado', 'programado')
            ->orderBy('fecha_partido')
            ->limit(5)
            ->get();

        $ultimasPredicciones = Prediccion::with('usuario')
            ->orderByDesc('id_prediccion')
            ->limit(5)
            ->get();

        $ultimasNotificaciones = Notificacion::with('usuario')
            ->orderByDesc('id_notificacion')
            ->limit(5)
            ->get();

        $chartData = [
            'Estados QR' => [
                'disponible' => $stats['qrs_disponibles'],
                'usado' => $stats['qrs_usados'],
                'bloqueado' => $stats['qrs_bloqueados'],
                'deshabilitado' => $stats['qrs_deshabilitados'],
            ],
            'Usuarios por estado' => [
                'activo' => User::where('estado', 'activo')->count(),
                'inactivo' => User::where('estado', 'inactivo')->count(),
                'bloqueado' => User::where('estado', 'bloqueado')->count(),
            ],
            'Usuarios por rol' => [
                'admin' => User::where('rol', 'admin')->count(),
                'usuario' => User::where('rol', 'usuario')->count(),
            ],
            'Partidos por estado' => [
                'programado' => Partido::where('estado', 'programado')->count(),
                'en_vivo' => Partido::where('estado', 'en_vivo')->count(),
                'finalizado' => Partido::where('estado', 'finalizado')->count(),
                'suspendido' => Partido::where('estado', 'suspendido')->count(),
                'cancelado' => Partido::where('estado', 'cancelado')->count(),
            ],
            'Predicciones por estado' => [
                'registrada' => Prediccion::where('estado', 'registrada')->count(),
                'bloqueada' => Prediccion::where('estado', 'bloqueada')->count(),
                'calculada' => Prediccion::where('estado', 'calculada')->count(),
                'anulada' => Prediccion::where('estado', 'anulada')->count(),
            ],
        ];

        return view('admin.dashboard', compact('stats', 'ranking', 'ultimosUsuarios', 'ultimosQrs', 'proximosPartidos', 'ultimasPredicciones', 'ultimasNotificaciones', 'chartData'));
    }
}
