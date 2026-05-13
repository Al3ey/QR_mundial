<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Partido;
use App\Models\Prediccion;
use App\Services\AuditoriaService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PrediccionController extends Controller
{
    public function index(Request $request)
    {
        $items = Prediccion::with(['usuario', 'partido.equipoLocal', 'partido.equipoVisitante'])
            ->when($request->filled('estado'), fn ($q) => $q->where('estado', $request->estado))
            ->when($request->filled('id_partido'), fn ($q) => $q->where('id_partido', $request->id_partido))
            ->when($request->filled('buscar'), fn ($q) => $q->whereHas('usuario', fn ($u) => $u->where('nombre', 'like', '%'.$request->buscar.'%')->orWhere('email', 'like', '%'.$request->buscar.'%')))
            ->orderByDesc('id_prediccion')
            ->paginate(25)
            ->withQueryString();

        return view('admin.predicciones.index', $this->viewData('Predicciones', 'Audita, calcula o anula predicciones sin borrarlas.', 'predicciones', $items));
    }

    public function show(Prediccion $prediccion) { $prediccion->load(['usuario', 'partido']); return view('admin.predicciones.show', $this->viewData('Detalle prediccion', 'Informacion de la prediccion.', 'predicciones', item: $prediccion)); }
    public function edit(Prediccion $prediccion) { return view('admin.predicciones.edit', $this->viewData('Editar prediccion', 'Ajusta puntos o estado administrativo.', 'predicciones', item: $prediccion)); }

    public function update(Request $request, Prediccion $prediccion)
    {
        $anteriores = $prediccion->toArray();
        $prediccion->update($request->validate([
            'goles_local_predicho' => ['required', 'integer', 'min:0'],
            'goles_visitante_predicho' => ['required', 'integer', 'min:0'],
            'resultado_predicho' => ['required', 'string', 'max:30'],
            'puntos_obtenidos' => ['required', 'integer', 'min:0'],
            'estado' => ['required', Rule::in(['registrada', 'bloqueada', 'calculada', 'anulada'])],
        ]));

        AuditoriaService::registrar('predicciones', 'actualizar', 'Prediccion actualizada.', Prediccion::class, (string) $prediccion->id_prediccion, $anteriores, $prediccion->fresh()->toArray());

        return redirect()->route('admin.predicciones.index')->with('success', 'Prediccion actualizada correctamente.');
    }

    public function anular(Prediccion $prediccion) { $anteriores = $prediccion->toArray(); $prediccion->update(['estado' => 'anulada']); AuditoriaService::registrar('predicciones', 'anular', 'Prediccion anulada.', Prediccion::class, (string) $prediccion->id_prediccion, $anteriores, $prediccion->fresh()->toArray()); return back()->with('success', 'Prediccion anulada correctamente.'); }
    public function restaurar(Prediccion $prediccion) { $anteriores = $prediccion->toArray(); $prediccion->update(['estado' => 'registrada']); AuditoriaService::registrar('predicciones', 'restaurar', 'Prediccion restaurada.', Prediccion::class, (string) $prediccion->id_prediccion, $anteriores, $prediccion->fresh()->toArray()); return back()->with('success', 'Prediccion restaurada correctamente.'); }

    private function viewData(string $title, string $subtitle, string $module, $items = null, $item = null): array
    {
        return [
            'title' => $title, 'subtitle' => $subtitle, 'module' => $module, 'route' => 'admin.predicciones', 'items' => $items, 'item' => $item,
            'filters' => [
                ['name' => 'id_partido', 'label' => 'Partido', 'options' => Partido::orderByDesc('fecha_partido')->pluck('id_partido', 'id_partido')->toArray()],
            ],
            'fields' => [
                ['name' => 'goles_local_predicho', 'label' => 'Goles local predicho', 'type' => 'number'],
                ['name' => 'goles_visitante_predicho', 'label' => 'Goles visitante predicho', 'type' => 'number'],
                ['name' => 'resultado_predicho', 'label' => 'Resultado predicho', 'type' => 'text'],
                ['name' => 'puntos_obtenidos', 'label' => 'Puntos obtenidos', 'type' => 'number'],
                ['name' => 'estado', 'label' => 'Estado', 'type' => 'select', 'options' => ['registrada' => 'registrada', 'bloqueada' => 'bloqueada', 'calculada' => 'calculada', 'anulada' => 'anulada']],
            ],
            'columns' => ['usuario.email' => 'Usuario', 'partido.id_partido' => 'Partido', 'resultado_predicho' => 'Resultado', 'puntos_obtenidos' => 'Puntos', 'estado' => 'Estado'],
        ];
    }
}
