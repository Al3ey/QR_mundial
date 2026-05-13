<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Premio;
use App\Services\AuditoriaService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PremioController extends Controller
{
    public function index(Request $request)
    {
        $items = Premio::query()
            ->when($request->filled('buscar'), fn ($q) => $q->where('nombre', 'like', '%'.$request->buscar.'%'))
            ->when($request->filled('estado'), fn ($q) => $q->where('estado', $request->estado))
            ->orderBy('posicion_ganadora')
            ->paginate(25)
            ->withQueryString();

        return view('admin.premios.index', $this->viewData('Premios', 'Gestiona premios por posicion y entrega.', 'premios', $items));
    }

    public function create() { return view('admin.premios.create', $this->viewData('Crear premio', 'Registra un premio del torneo.', 'premios')); }
    public function show(Premio $premio) { return view('admin.premios.show', $this->viewData('Detalle premio', 'Informacion del premio.', 'premios', item: $premio)); }
    public function edit(Premio $premio) { return view('admin.premios.edit', $this->viewData('Editar premio', 'Actualiza datos del premio.', 'premios', item: $premio)); }

    public function store(Request $request)
    {
        $premio = Premio::create($this->validated($request));
        AuditoriaService::registrar('premios', 'crear', 'Premio creado.', Premio::class, (string) $premio->id_premio, null, $premio->toArray());
        return redirect()->route('admin.premios.index')->with('success', 'Premio creado correctamente.');
    }

    public function update(Request $request, Premio $premio)
    {
        $anteriores = $premio->toArray();
        $premio->update($this->validated($request));
        AuditoriaService::registrar('premios', 'actualizar', 'Premio actualizado.', Premio::class, (string) $premio->id_premio, $anteriores, $premio->fresh()->toArray());
        return redirect()->route('admin.premios.index')->with('success', 'Premio actualizado correctamente.');
    }

    public function activar(Premio $premio) { $anteriores = $premio->toArray(); $premio->update(['estado' => 'activo']); AuditoriaService::registrar('premios', 'activar', 'Premio activado.', Premio::class, (string) $premio->id_premio, $anteriores, $premio->fresh()->toArray()); return back()->with('success', 'Premio activado correctamente.'); }
    public function desactivar(Premio $premio) { $anteriores = $premio->toArray(); $premio->update(['estado' => 'inactivo']); AuditoriaService::registrar('premios', 'desactivar', 'Premio desactivado.', Premio::class, (string) $premio->id_premio, $anteriores, $premio->fresh()->toArray()); return back()->with('success', 'Premio desactivado correctamente.'); }
    public function marcarEntregado(Premio $premio) { $anteriores = $premio->toArray(); $premio->update(['estado' => 'entregado']); AuditoriaService::registrar('premios', 'marcar_entregado', 'Premio marcado como entregado.', Premio::class, (string) $premio->id_premio, $anteriores, $premio->fresh()->toArray()); return back()->with('success', 'Premio marcado como entregado.'); }

    private function validated(Request $request): array
    {
        return $request->validate([
            'nombre' => ['required', 'string', 'max:150'],
            'descripcion' => ['nullable', 'string'],
            'posicion_ganadora' => ['required', 'integer', 'min:1'],
            'estado' => ['required', Rule::in(['activo', 'inactivo', 'entregado'])],
        ]);
    }

    private function viewData(string $title, string $subtitle, string $module, $items = null, $item = null): array
    {
        return [
            'title' => $title, 'subtitle' => $subtitle, 'module' => $module, 'route' => 'admin.premios', 'items' => $items, 'item' => $item,
            'fields' => [
                ['name' => 'nombre', 'label' => 'Nombre', 'type' => 'text'],
                ['name' => 'descripcion', 'label' => 'Descripcion', 'type' => 'textarea'],
                ['name' => 'posicion_ganadora', 'label' => 'Posicion ganadora', 'type' => 'number'],
                ['name' => 'estado', 'label' => 'Estado', 'type' => 'select', 'options' => ['activo' => 'activo', 'inactivo' => 'inactivo', 'entregado' => 'entregado']],
            ],
            'columns' => ['nombre' => 'Nombre', 'posicion_ganadora' => 'Posicion', 'estado' => 'Estado'],
        ];
    }
}
