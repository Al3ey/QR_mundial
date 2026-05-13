<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ranking;
use App\Services\AuditoriaService;

class RankingController extends Controller
{
    public function index()
    {
        $items = Ranking::with('usuario')
            ->orderByRaw('posicion_actual is null')
            ->orderBy('posicion_actual')
            ->orderByDesc('puntos_totales')
            ->paginate(25);

        return view('admin.ranking.index', [
            'title' => 'Ranking',
            'subtitle' => 'Posiciones actuales del torneo por puntos acumulados.',
            'module' => 'ranking',
            'route' => 'admin.ranking',
            'items' => $items,
            'columns' => [
                'usuario.email' => 'Usuario',
                'puntos_totales' => 'Puntos',
                'aciertos_exactos' => 'Exactos',
                'aciertos_resultado' => 'Resultados',
                'posicion_actual' => 'Posicion',
                'fecha_actualizacion' => 'Actualizado',
            ],
            'fields' => [],
        ]);
    }

    public function show(Ranking $ranking)
    {
        $ranking->load('usuario');

        return view('admin.ranking.show', [
            'title' => 'Detalle ranking',
            'subtitle' => 'Registro de posicion del participante.',
            'module' => 'ranking',
            'route' => 'admin.ranking',
            'item' => $ranking,
            'columns' => [
                'usuario.email' => 'Usuario',
                'puntos_totales' => 'Puntos',
                'aciertos_exactos' => 'Exactos',
                'aciertos_resultado' => 'Resultados',
                'posicion_actual' => 'Posicion',
                'fecha_actualizacion' => 'Actualizado',
            ],
        ]);
    }

    public function recalcular()
    {
        Ranking::orderByDesc('puntos_totales')
            ->orderByDesc('aciertos_exactos')
            ->orderByDesc('aciertos_resultado')
            ->get()
            ->values()
            ->each(fn (Ranking $ranking, int $index) => $ranking->update([
                'posicion_actual' => $index + 1,
                'fecha_actualizacion' => now(),
            ]));

        AuditoriaService::registrar('ranking', 'recalcular', 'Ranking recalculado por puntos acumulados.');

        return back()->with('success', 'Ranking recalculado correctamente.');
    }
}
