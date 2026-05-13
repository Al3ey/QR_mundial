<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Equipo;
use App\Models\Liga;
use App\Models\Partido;
use App\Services\AuditoriaService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PartidoController extends Controller
{
    public function index(Request $request)
    {
        $items = Partido::with(['liga', 'equipoLocal', 'equipoVisitante'])
            ->when($request->filled('estado'), fn ($q) => $q->where('estado', $request->estado))
            ->when($request->filled('id_liga'), fn ($q) => $q->where('id_liga', $request->id_liga))
            ->when($request->filled('fecha'), fn ($q) => $q->whereDate('fecha_partido', $request->fecha))
            ->orderByDesc('fecha_partido')
            ->paginate(25)
            ->withQueryString();

        return view('admin.partidos.index', $this->viewData('Partidos', 'Programa y controla partidos del torneo.', 'partidos', $items));
    }

    public function create() { return view('admin.partidos.create', $this->viewData('Crear partido', 'Agenda un nuevo partido.', 'partidos')); }
    public function show(Partido $partido) { $partido->load(['liga', 'equipoLocal', 'equipoVisitante']); return view('admin.partidos.show', $this->viewData('Detalle partido', 'Informacion del partido.', 'partidos', item: $partido)); }
    public function edit(Partido $partido) { return view('admin.partidos.edit', $this->viewData('Editar partido', 'Actualiza marcador, fecha o estado.', 'partidos', item: $partido)); }

    public function store(Request $request)
    {
        $partido = Partido::create($this->validated($request));
        AuditoriaService::registrar('partidos', 'crear', 'Partido creado.', Partido::class, (string) $partido->id_partido, null, $partido->toArray());
        return redirect()->route('admin.partidos.index')->with('success', 'Partido creado correctamente.');
    }

    public function update(Request $request, Partido $partido)
    {
        $anteriores = $partido->toArray();
        $partido->update($this->validated($request));
        AuditoriaService::registrar('partidos', 'actualizar', 'Partido actualizado.', Partido::class, (string) $partido->id_partido, $anteriores, $partido->fresh()->toArray());
        return redirect()->route('admin.partidos.index')->with('success', 'Partido actualizado correctamente.');
    }

    public function enVivo(Partido $partido) { $anteriores = $partido->toArray(); $partido->update(['estado' => 'en_vivo']); AuditoriaService::registrar('partidos', 'en_vivo', 'Partido marcado en vivo.', Partido::class, (string) $partido->id_partido, $anteriores, $partido->fresh()->toArray()); return back()->with('success', 'Partido marcado en vivo correctamente.'); }
    public function cancelar(Partido $partido) { $anteriores = $partido->toArray(); $partido->update(['estado' => 'cancelado']); AuditoriaService::registrar('partidos', 'cancelar', 'Partido cancelado.', Partido::class, (string) $partido->id_partido, $anteriores, $partido->fresh()->toArray()); return back()->with('success', 'Partido cancelado correctamente.'); }
    public function suspender(Partido $partido) { $anteriores = $partido->toArray(); $partido->update(['estado' => 'suspendido']); AuditoriaService::registrar('partidos', 'suspender', 'Partido suspendido.', Partido::class, (string) $partido->id_partido, $anteriores, $partido->fresh()->toArray()); return back()->with('success', 'Partido suspendido correctamente.'); }
    public function finalizar(Partido $partido) { $anteriores = $partido->toArray(); $partido->update(['estado' => 'finalizado']); AuditoriaService::registrar('partidos', 'finalizar', 'Partido finalizado; listo para calculo de predicciones.', Partido::class, (string) $partido->id_partido, $anteriores, $partido->fresh()->toArray()); return back()->with('success', 'Partido finalizado correctamente.'); }

    private function validated(Request $request): array
    {
        return $request->validate([
            'id_liga' => ['required', 'exists:ligas,id_liga'],
            'id_equipo_local' => ['required', 'exists:equipos,id_equipo', 'different:id_equipo_visitante'],
            'id_equipo_visitante' => ['required', 'exists:equipos,id_equipo'],
            'fecha_partido' => ['required', 'date'],
            'estado' => ['required', Rule::in(['programado', 'en_vivo', 'finalizado', 'suspendido', 'cancelado'])],
            'goles_local' => ['nullable', 'integer', 'min:0'],
            'goles_visitante' => ['nullable', 'integer', 'min:0'],
            'fase' => ['nullable', 'string', 'max:100'],
            'estadio' => ['nullable', 'string', 'max:150'],
        ]);
    }

    private function viewData(string $title, string $subtitle, string $module, $items = null, $item = null): array
    {
        $equipos = Equipo::orderBy('nombre')->pluck('nombre', 'id_equipo')->toArray();
        $ligas = Liga::orderBy('nombre')->pluck('nombre', 'id_liga')->toArray();

        return [
            'title' => $title, 'subtitle' => $subtitle, 'module' => $module, 'route' => 'admin.partidos', 'items' => $items, 'item' => $item,
            'filters' => [
                ['name' => 'id_liga', 'label' => 'Liga', 'options' => $ligas],
                ['name' => 'estado', 'label' => 'Estado', 'options' => ['programado' => 'programado', 'en_vivo' => 'en vivo', 'finalizado' => 'finalizado', 'suspendido' => 'suspendido', 'cancelado' => 'cancelado']],
                ['name' => 'fecha', 'label' => 'Fecha', 'type' => 'date'],
            ],
            'fields' => [
                ['name' => 'id_liga', 'label' => 'Liga', 'type' => 'select', 'options' => $ligas],
                ['name' => 'id_equipo_local', 'label' => 'Equipo local', 'type' => 'select', 'options' => $equipos],
                ['name' => 'id_equipo_visitante', 'label' => 'Equipo visitante', 'type' => 'select', 'options' => $equipos],
                ['name' => 'fecha_partido', 'label' => 'Fecha partido', 'type' => 'datetime-local'],
                ['name' => 'estado', 'label' => 'Estado', 'type' => 'select', 'options' => ['programado' => 'programado', 'en_vivo' => 'en vivo', 'finalizado' => 'finalizado', 'suspendido' => 'suspendido', 'cancelado' => 'cancelado']],
                ['name' => 'goles_local', 'label' => 'Goles local', 'type' => 'number'],
                ['name' => 'goles_visitante', 'label' => 'Goles visitante', 'type' => 'number'],
                ['name' => 'fase', 'label' => 'Fase', 'type' => 'text'],
                ['name' => 'estadio', 'label' => 'Estadio', 'type' => 'text'],
            ],
            'columns' => ['liga.nombre' => 'Liga', 'equipoLocal.nombre' => 'Local', 'equipoVisitante.nombre' => 'Visitante', 'fecha_partido' => 'Fecha', 'estado' => 'Estado'],
        ];
    }
}
