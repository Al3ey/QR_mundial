<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Equipo;
use App\Models\Liga;
use App\Models\Notificacion;
use App\Models\Partido;
use App\Models\User;
use App\Services\AuditoriaService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class NotificacionController extends Controller
{
    public function index(Request $request)
    {
        $items = Notificacion::with(['usuario', 'partido', 'equipo', 'liga'])
            ->when($request->filled('buscar'), fn ($q) => $q->where('titulo', 'like', '%'.$request->buscar.'%')->orWhere('tipo', 'like', '%'.$request->buscar.'%'))
            ->when($request->filled('estado'), fn ($q) => $q->where('estado', $request->estado))
            ->orderByDesc('id_notificacion')
            ->paginate(25)
            ->withQueryString();

        return view('admin.notificaciones.index', $this->viewData('Notificaciones', 'Programa, edita y controla comunicaciones del torneo.', 'notificaciones', $items));
    }

    public function create() { return view('admin.notificaciones.create', $this->viewData('Crear notificacion', 'Programa una comunicacion para un usuario.', 'notificaciones')); }
    public function show(Notificacion $notificacion) { $notificacion->load(['usuario', 'partido', 'equipo', 'liga']); return view('admin.notificaciones.show', $this->viewData('Detalle notificacion', 'Informacion de la notificacion.', 'notificaciones', item: $notificacion)); }
    public function edit(Notificacion $notificacion) { return view('admin.notificaciones.edit', $this->viewData('Editar notificacion', 'Actualiza la comunicacion.', 'notificaciones', item: $notificacion)); }

    public function store(Request $request)
    {
        $notificacion = Notificacion::create($this->validated($request));
        AuditoriaService::registrar('notificaciones', 'crear', 'Notificacion creada.', Notificacion::class, (string) $notificacion->id_notificacion, null, $notificacion->toArray());
        return redirect()->route('admin.notificaciones.index')->with('success', 'Notificacion creada correctamente.');
    }

    public function update(Request $request, Notificacion $notificacion)
    {
        $anteriores = $notificacion->toArray();
        $notificacion->update($this->validated($request));
        AuditoriaService::registrar('notificaciones', 'actualizar', 'Notificacion actualizada.', Notificacion::class, (string) $notificacion->id_notificacion, $anteriores, $notificacion->fresh()->toArray());
        return redirect()->route('admin.notificaciones.index')->with('success', 'Notificacion actualizada correctamente.');
    }

    public function cancelar(Notificacion $notificacion) { $anteriores = $notificacion->toArray(); $notificacion->update(['estado' => 'cancelada']); AuditoriaService::registrar('notificaciones', 'cancelar', 'Notificacion cancelada.', Notificacion::class, (string) $notificacion->id_notificacion, $anteriores, $notificacion->fresh()->toArray()); return back()->with('success', 'Notificacion cancelada correctamente.'); }
    public function marcarEnviada(Notificacion $notificacion) { $anteriores = $notificacion->toArray(); $notificacion->update(['estado' => 'enviada', 'fecha_envio' => now()]); AuditoriaService::registrar('notificaciones', 'marcar_enviada', 'Notificacion marcada como enviada.', Notificacion::class, (string) $notificacion->id_notificacion, $anteriores, $notificacion->fresh()->toArray()); return back()->with('success', 'Notificacion marcada como enviada.'); }

    private function validated(Request $request): array
    {
        return $request->validate([
            'id_usuario' => ['required', 'exists:users,id'],
            'id_partido' => ['nullable', 'exists:partidos,id_partido'],
            'id_equipo' => ['nullable', 'exists:equipos,id_equipo'],
            'id_liga' => ['nullable', 'exists:ligas,id_liga'],
            'titulo' => ['required', 'string', 'max:150'],
            'mensaje' => ['required', 'string'],
            'tipo' => ['required', 'string', 'max:50'],
            'estado' => ['required', Rule::in(['pendiente', 'enviada', 'leida', 'cancelada'])],
            'fecha_programada' => ['nullable', 'date'],
            'fecha_envio' => ['nullable', 'date'],
            'fecha_lectura' => ['nullable', 'date'],
        ]);
    }

    private function viewData(string $title, string $subtitle, string $module, $items = null, $item = null): array
    {
        return [
            'title' => $title, 'subtitle' => $subtitle, 'module' => $module, 'route' => 'admin.notificaciones', 'items' => $items, 'item' => $item,
            'fields' => [
                ['name' => 'id_usuario', 'label' => 'Usuario', 'type' => 'select', 'options' => User::orderBy('email')->pluck('email', 'id')->toArray()],
                ['name' => 'id_partido', 'label' => 'Partido', 'type' => 'select', 'options' => Partido::orderByDesc('fecha_partido')->pluck('id_partido', 'id_partido')->toArray(), 'nullable' => true],
                ['name' => 'id_equipo', 'label' => 'Equipo', 'type' => 'select', 'options' => Equipo::orderBy('nombre')->pluck('nombre', 'id_equipo')->toArray(), 'nullable' => true],
                ['name' => 'id_liga', 'label' => 'Liga', 'type' => 'select', 'options' => Liga::orderBy('nombre')->pluck('nombre', 'id_liga')->toArray(), 'nullable' => true],
                ['name' => 'titulo', 'label' => 'Titulo', 'type' => 'text'],
                ['name' => 'mensaje', 'label' => 'Mensaje', 'type' => 'textarea'],
                ['name' => 'tipo', 'label' => 'Tipo', 'type' => 'select', 'options' => [
                    'partido_cercano' => 'partido_cercano',
                    'partido_en_vivo' => 'partido_en_vivo',
                    'prediccion_pendiente' => 'prediccion_pendiente',
                    'ranking_actualizado' => 'ranking_actualizado',
                    'premio' => 'premio',
                    'general' => 'general',
                ]],
                ['name' => 'estado', 'label' => 'Estado', 'type' => 'select', 'options' => ['pendiente' => 'pendiente', 'enviada' => 'enviada', 'leida' => 'leida', 'cancelada' => 'cancelada']],
                ['name' => 'fecha_programada', 'label' => 'Fecha programada', 'type' => 'datetime-local'],
                ['name' => 'fecha_envio', 'label' => 'Fecha envio', 'type' => 'datetime-local'],
                ['name' => 'fecha_lectura', 'label' => 'Fecha lectura', 'type' => 'datetime-local'],
            ],
            'columns' => ['usuario.email' => 'Usuario', 'titulo' => 'Titulo', 'tipo' => 'Tipo', 'estado' => 'Estado', 'fecha_programada' => 'Programada'],
        ];
    }
}
