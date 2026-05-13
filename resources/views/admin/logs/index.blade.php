@extends('layouts.admin')

@section('title', 'Logs / Auditoria')

@section('content')
    <header class="admin-page-header">
        <p class="admin-page-kicker">Seguridad</p>
        <h1 class="admin-page-title">Logs / Auditoria</h1>
        <p class="admin-page-subtitle">Trazabilidad de acciones administrativas, cambios de estado y operaciones sensibles.</p>
    </header>

    <section class="admin-card">
        <form method="GET" action="{{ route('admin.logs.index') }}" class="admin-filter-bar">
            <div class="admin-field">
                <label for="id_usuario">Usuario</label>
                <select class="admin-select" id="id_usuario" name="id_usuario">
                    <option value="">Todos</option>
                    @foreach($usuarios as $id => $email)
                        <option value="{{ $id }}" @selected((string) request('id_usuario') === (string) $id)>{{ $email }}</option>
                    @endforeach
                </select>
            </div>
            <div class="admin-field">
                <label for="modulo">Modulo</label>
                <input class="admin-input" id="modulo" name="modulo" value="{{ request('modulo') }}" placeholder="usuarios, equipos, qrs">
            </div>
            <div class="admin-field">
                <label for="accion">Accion</label>
                <input class="admin-input" id="accion" name="accion" value="{{ request('accion') }}" placeholder="crear, actualizar">
            </div>
            <div class="admin-field">
                <label for="desde">Desde</label>
                <input class="admin-input" id="desde" type="date" name="desde" value="{{ request('desde') }}">
            </div>
            <div class="admin-field">
                <label for="hasta">Hasta</label>
                <input class="admin-input" id="hasta" type="date" name="hasta" value="{{ request('hasta') }}">
            </div>
            <button class="admin-button admin-button-primary" type="submit">Filtrar</button>
            <a class="admin-button admin-button-muted" href="{{ route('admin.logs.index') }}">Limpiar</a>
        </form>
    </section>

    <section class="admin-card">
        <div class="admin-table-wrapper">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Usuario</th>
                        <th>Modulo</th>
                        <th>Accion</th>
                        <th>Entidad</th>
                        <th>IP</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td>{{ $log->created_at?->format('d/m/Y H:i') }}</td>
                            <td>{{ $log->usuario?->email ?? 'Sistema' }}</td>
                            <td>{{ $log->modulo }}</td>
                            <td>{{ $log->accion }}</td>
                            <td>{{ $log->entidad_tipo ? class_basename($log->entidad_tipo).' #'.$log->entidad_id : 'No aplica' }}</td>
                            <td>{{ $log->ip ?? 'No registrada' }}</td>
                            <td><a class="admin-button admin-button-muted" href="{{ route('admin.logs.show', $log) }}">Ver detalle</a></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="admin-empty-state">No hay logs registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="admin-pagination">{{ $logs->links() }}</div>
    </section>
@endsection
