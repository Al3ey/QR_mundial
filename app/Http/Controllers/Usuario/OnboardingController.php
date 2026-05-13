<?php

namespace App\Http\Controllers\Usuario;

use App\Http\Controllers\Controller;
use App\Models\Equipo;
use App\Models\Liga;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OnboardingController extends Controller
{
    public function show(Request $request)
    {
        $usuario = $request->user();

        if ($usuario->rol === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($usuario->onboarding_completado) {
            return redirect()->route('dashboard');
        }

        $equipos = Equipo::where('estado', 'activo')
            ->orderBy('nombre')
            ->get();

        $ligas = Liga::where('estado', 'activa')
            ->orderBy('nombre')
            ->get();

        return view('usuario.onboarding', compact('usuario', 'equipos', 'ligas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_equipo_favorito' => [
                'nullable',
                Rule::exists('equipos', 'id_equipo')->where('estado', 'activo'),
            ],
            'equipos_seguidos' => ['nullable', 'array'],
            'equipos_seguidos.*' => [
                Rule::exists('equipos', 'id_equipo')->where('estado', 'activo'),
            ],
            'ligas_seguidas' => ['nullable', 'array'],
            'ligas_seguidas.*' => [
                Rule::exists('ligas', 'id_liga')->where('estado', 'activa'),
            ],
            'recordatorio_prediccion_minutos' => ['nullable', 'integer', Rule::in([30, 60, 180, 1440])],
            'notifica_partido_cercano' => ['nullable', 'boolean'],
            'notifica_partido_en_vivo' => ['nullable', 'boolean'],
            'notifica_prediccion_pendiente' => ['nullable', 'boolean'],
            'notifica_ranking' => ['nullable', 'boolean'],
        ]);

        $usuario = $request->user();

        if ($usuario->rol === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        $usuario->update([
            'id_equipo_favorito' => $validated['id_equipo_favorito'] ?? null,
            'recordatorio_prediccion_minutos' => $validated['recordatorio_prediccion_minutos'] ?? null,
            'notifica_partido_cercano' => $request->boolean('notifica_partido_cercano'),
            'notifica_partido_en_vivo' => $request->boolean('notifica_partido_en_vivo'),
            'notifica_prediccion_pendiente' => $request->boolean('notifica_prediccion_pendiente'),
            'notifica_ranking' => $request->boolean('notifica_ranking'),
            'onboarding_completado' => true,
            'fecha_onboarding' => now(),
        ]);

        $usuario->equiposSeguidos()->sync($validated['equipos_seguidos'] ?? []);
        $usuario->ligasSeguidas()->sync($validated['ligas_seguidas'] ?? []);

        return redirect()
            ->route('dashboard')
            ->with('success', 'Tus preferencias iniciales fueron guardadas.');
    }

    public function skip(Request $request)
    {
        if ($request->user()->rol === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        $request->user()->update([
            'onboarding_completado' => true,
            'fecha_onboarding' => now(),
        ]);

        return redirect()
            ->route('dashboard')
            ->with('warning', 'Puedes completar tus preferencias desde tu panel cuando quieras.');
    }
}
