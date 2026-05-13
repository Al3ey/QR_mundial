<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\Liga;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $usuario = Auth::user()->load([
            'equipoFavorito',
            'equiposSeguidos',
            'ligasSeguidas',
            'ranking',
        ]);

        $equipos = Equipo::where('estado', 'activo')
            ->orderBy('nombre')
            ->get();

        $ligas = Liga::where('estado', 'activa')
            ->orderBy('nombre')
            ->get();

        $ranking = $usuario->ranking;
        $cantidadPredicciones = $usuario->predicciones()->count();
        $cantidadNotificacionesPendientes = $usuario->notificaciones()
            ->where('estado', 'pendiente')
            ->count();
        $equipoFavorito = $usuario->equipoFavorito;
        $equiposSeguidos = $usuario->equiposSeguidos()
            ->orderBy('nombre')
            ->get();
        $ligasSeguidas = $usuario->ligasSeguidas()
            ->orderBy('nombre')
            ->get();
        $ultimasNotificaciones = $usuario->notificaciones()
            ->latest('created_at')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'usuario',
            'ranking',
            'cantidadPredicciones',
            'cantidadNotificacionesPendientes',
            'equipos',
            'ligas',
            'equipoFavorito',
            'equiposSeguidos',
            'ligasSeguidas',
            'ultimasNotificaciones'
        ));
    }
}
