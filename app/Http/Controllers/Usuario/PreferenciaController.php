<?php

namespace App\Http\Controllers\Usuario;

use App\Http\Controllers\Controller;
use App\Models\Equipo;
use App\Models\Liga;
use App\Models\SeguimientoEquipo;
use App\Models\SeguimientoLiga;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PreferenciaController extends Controller
{
    public function actualizarEquipoFavorito(Request $request)
    {
        $validated = $request->validate([
            'id_equipo_favorito' => [
                'nullable',
                Rule::exists('equipos', 'id_equipo')->where('estado', 'activo'),
            ],
        ]);

        $request->user()->update([
            'id_equipo_favorito' => $validated['id_equipo_favorito'] ?? null,
        ]);

        return redirect()
            ->route('dashboard')
            ->with('success', 'Tu selección favorita fue actualizada.');
    }

    public function seguirEquipo(Request $request)
    {
        $validated = $request->validate([
            'id_equipo' => [
                'required',
                Rule::exists('equipos', 'id_equipo')->where('estado', 'activo'),
            ],
        ]);

        SeguimientoEquipo::firstOrCreate(
            [
                'id_usuario' => $request->user()->id,
                'id_equipo' => $validated['id_equipo'],
            ],
            [
                'fecha_seguimiento' => now(),
            ]
        );

        return redirect()
            ->route('dashboard')
            ->with('success', 'Equipo agregado a tus seguimientos.');
    }

    public function dejarEquipo(Equipo $equipo)
    {
        SeguimientoEquipo::where('id_usuario', auth()->id())
            ->where('id_equipo', $equipo->id_equipo)
            ->delete();

        return redirect()
            ->route('dashboard')
            ->with('success', 'Equipo eliminado de tus seguimientos.');
    }

    public function seguirLiga(Request $request)
    {
        $validated = $request->validate([
            'id_liga' => [
                'required',
                Rule::exists('ligas', 'id_liga')->where('estado', 'activa'),
            ],
        ]);

        SeguimientoLiga::firstOrCreate(
            [
                'id_usuario' => $request->user()->id,
                'id_liga' => $validated['id_liga'],
            ],
            [
                'fecha_seguimiento' => now(),
            ]
        );

        return redirect()
            ->route('dashboard')
            ->with('success', 'Torneo agregado a tus seguimientos.');
    }

    public function dejarLiga(Liga $liga)
    {
        SeguimientoLiga::where('id_usuario', auth()->id())
            ->where('id_liga', $liga->id_liga)
            ->delete();

        return redirect()
            ->route('dashboard')
            ->with('success', 'Torneo eliminado de tus seguimientos.');
    }
}
