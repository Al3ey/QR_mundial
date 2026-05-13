<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Liga;
use App\Services\AuditoriaService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LigaController extends Controller
{
    public function index(Request $request)
    {
        $items = Liga::query()
            ->when($request->filled('buscar'), fn ($q) => $q->where('nombre', 'like', '%'.$request->buscar.'%'))
            ->when($request->filled('estado'), fn ($q) => $q->where('estado', $request->estado))
            ->orderByDesc('id_liga')
            ->paginate(25)
            ->withQueryString();

        return view('admin.ligas.index', $this->viewData('Ligas', 'Administra fases, grupos o ligas del torneo.', 'ligas', $items));
    }

    public function create() { return view('admin.ligas.create', $this->viewData('Crear liga', 'Registra una liga o fase.', 'ligas')); }
    public function show(Liga $liga) { return view('admin.ligas.show', $this->viewData('Detalle liga', 'Informacion de la liga.', 'ligas', item: $liga)); }
    public function edit(Liga $liga) { return view('admin.ligas.edit', $this->viewData('Editar liga', 'Actualiza la liga.', 'ligas', item: $liga)); }

    public function store(Request $request)
    {
        $liga = Liga::create($this->validated($request));
        AuditoriaService::registrar('ligas', 'crear', 'Liga creada.', Liga::class, (string) $liga->id_liga, null, $liga->toArray());
        return redirect()->route('admin.ligas.index')->with('success', 'Liga creada correctamente.');
    }

    public function update(Request $request, Liga $liga)
    {
        $anteriores = $liga->toArray();
        $liga->update($this->validated($request));
        AuditoriaService::registrar('ligas', 'actualizar', 'Liga actualizada.', Liga::class, (string) $liga->id_liga, $anteriores, $liga->fresh()->toArray());
        return redirect()->route('admin.ligas.index')->with('success', 'Liga actualizada correctamente.');
    }

    public function activar(Liga $liga) { $anteriores = $liga->toArray(); $liga->update(['estado' => 'activa']); AuditoriaService::registrar('ligas', 'activar', 'Liga activada.', Liga::class, (string) $liga->id_liga, $anteriores, $liga->fresh()->toArray()); return back()->with('success', 'Liga activada correctamente.'); }
    public function desactivar(Liga $liga) { $anteriores = $liga->toArray(); $liga->update(['estado' => 'inactiva']); AuditoriaService::registrar('ligas', 'desactivar', 'Liga desactivada.', Liga::class, (string) $liga->id_liga, $anteriores, $liga->fresh()->toArray()); return back()->with('success', 'Liga desactivada correctamente.'); }

    private function validated(Request $request): array
    {
        return $request->validate([
            'nombre' => ['required', 'string', 'max:150'],
            'descripcion' => ['nullable', 'string'],
            'fecha_inicio' => ['nullable', 'date'],
            'fecha_fin' => ['nullable', 'date', 'after_or_equal:fecha_inicio'],
            'estado' => ['required', Rule::in(['activa', 'inactiva'])],
        ]);
    }

    private function viewData(string $title, string $subtitle, string $module, $items = null, $item = null): array
    {
        return [
            'title' => $title, 'subtitle' => $subtitle, 'module' => $module, 'route' => 'admin.ligas', 'items' => $items, 'item' => $item,
            'fields' => [
                ['name' => 'nombre', 'label' => 'Nombre', 'type' => 'text'],
                ['name' => 'descripcion', 'label' => 'Descripcion', 'type' => 'textarea'],
                ['name' => 'fecha_inicio', 'label' => 'Fecha inicio', 'type' => 'date'],
                ['name' => 'fecha_fin', 'label' => 'Fecha fin', 'type' => 'date'],
                ['name' => 'estado', 'label' => 'Estado', 'type' => 'select', 'options' => ['activa' => 'activa', 'inactiva' => 'inactiva']],
            ],
            'columns' => ['nombre' => 'Nombre', 'fecha_inicio' => 'Inicio', 'fecha_fin' => 'Fin', 'estado' => 'Estado'],
        ];
    }
}
