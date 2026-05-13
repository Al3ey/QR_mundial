<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Equipo;
use App\Services\AuditoriaService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EquipoController extends Controller
{
    public function index(Request $request)
    {
        $items = Equipo::query()
            ->when($request->filled('buscar'), fn ($q) => $q->where('nombre', 'like', '%'.$request->buscar.'%')->orWhere('codigo_fifa', 'like', '%'.$request->buscar.'%'))
            ->when($request->filled('estado'), fn ($q) => $q->where('estado', $request->estado))
            ->orderBy('nombre')
            ->paginate(25)
            ->withQueryString();

        return view('admin.equipos.index', $this->viewData('Equipos', 'Gestiona selecciones, codigos FIFA y estado competitivo.', 'equipos', $items));
    }

    public function create()
    {
        return view('admin.equipos.create', $this->viewData('Crear equipo', 'Registra un equipo del torneo.', 'equipos'));
    }

    public function store(Request $request)
    {
        $equipo = Equipo::create($this->validated($request));
        AuditoriaService::registrar('equipos', 'crear', 'Equipo creado.', Equipo::class, (string) $equipo->id_equipo, null, $equipo->toArray());

        return redirect()->route('admin.equipos.index')->with('success', 'Equipo creado correctamente.');
    }

    public function show(Equipo $equipo)
    {
        return view('admin.equipos.show', $this->viewData('Detalle equipo', 'Informacion del equipo registrado.', 'equipos', item: $equipo));
    }

    public function edit(Equipo $equipo)
    {
        return view('admin.equipos.edit', $this->viewData('Editar equipo', 'Actualiza los datos del equipo.', 'equipos', item: $equipo));
    }

    public function update(Request $request, Equipo $equipo)
    {
        $anteriores = $equipo->toArray();
        $equipo->update($this->validated($request, $equipo));
        AuditoriaService::registrar('equipos', 'actualizar', 'Equipo actualizado.', Equipo::class, (string) $equipo->id_equipo, $anteriores, $equipo->fresh()->toArray());

        return redirect()->route('admin.equipos.index')->with('success', 'Equipo actualizado correctamente.');
    }

    public function activar(Equipo $equipo)
    {
        $anteriores = $equipo->toArray();
        $equipo->update(['estado' => 'activo']);
        AuditoriaService::registrar('equipos', 'activar', 'Equipo activado.', Equipo::class, (string) $equipo->id_equipo, $anteriores, $equipo->fresh()->toArray());

        return back()->with('success', 'Equipo activado correctamente.');
    }

    public function desactivar(Equipo $equipo)
    {
        $anteriores = $equipo->toArray();
        $equipo->update(['estado' => 'inactivo']);
        AuditoriaService::registrar('equipos', 'desactivar', 'Equipo desactivado.', Equipo::class, (string) $equipo->id_equipo, $anteriores, $equipo->fresh()->toArray());

        return back()->with('success', 'Equipo desactivado correctamente.');
    }

    private function validated(Request $request, ?Equipo $equipo = null): array
    {
        return $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'codigo_fifa' => ['nullable', 'string', 'max:10', Rule::unique('equipos', 'codigo_fifa')->ignore($equipo?->id_equipo, 'id_equipo')],
            'bandera' => ['nullable', 'string', 'max:255'],
            'estado' => ['required', Rule::in(['activo', 'inactivo'])],
        ]);
    }

    private function viewData(string $title, string $subtitle, string $module, $items = null, $item = null): array
    {
        return [
            'title' => $title,
            'subtitle' => $subtitle,
            'module' => $module,
            'route' => 'admin.equipos',
            'items' => $items,
            'item' => $item,
            'fields' => [
                ['name' => 'nombre', 'label' => 'Nombre', 'type' => 'text'],
                ['name' => 'codigo_fifa', 'label' => 'Codigo FIFA', 'type' => 'text'],
                ['name' => 'bandera', 'label' => 'Bandera', 'type' => 'text'],
                ['name' => 'estado', 'label' => 'Estado', 'type' => 'select', 'options' => ['activo' => 'activo', 'inactivo' => 'inactivo']],
            ],
            'columns' => ['nombre' => 'Nombre', 'codigo_fifa' => 'Codigo FIFA', 'bandera' => 'Bandera', 'estado' => 'Estado'],
        ];
    }
}
