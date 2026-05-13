@extends('layouts.admin')

@section('title', 'Usuarios')

@section('content')
    <header class="admin-page-header">
        <p class="admin-page-kicker">Seguridad</p>
        <h1 class="admin-page-title">Usuarios</h1>
        <p class="admin-page-subtitle">Administra participantes, estados y roles del sistema.</p>
    </header>

    <section class="admin-kpi-grid">
        <article class="admin-kpi-card"><strong class="admin-kpi-value">{{ $resumen['total'] }}</strong><span class="admin-kpi-label">Total usuarios</span></article>
        <article class="admin-kpi-card"><strong class="admin-kpi-value">{{ $resumen['activos'] }}</strong><span class="admin-kpi-label">Activos</span></article>
        <article class="admin-kpi-card"><strong class="admin-kpi-value">{{ $resumen['inactivos'] }}</strong><span class="admin-kpi-label">Inactivos</span></article>
        <article class="admin-kpi-card"><strong class="admin-kpi-value">{{ $resumen['bloqueados'] }}</strong><span class="admin-kpi-label">Bloqueados</span></article>
        <article class="admin-kpi-card"><strong class="admin-kpi-value">{{ $resumen['admins'] }}</strong><span class="admin-kpi-label">Administradores</span></article>
        <article class="admin-kpi-card"><strong class="admin-kpi-value">{{ $resumen['usuarios'] }}</strong><span class="admin-kpi-label">Usuarios normales</span></article>
    </section>

    <section class="admin-card">
        <form method="GET" action="{{ route('admin.usuarios.index') }}" class="admin-filter-bar">
            <div class="admin-field">
                <label for="buscar">Buscar</label>
                <input class="admin-input" id="buscar" type="search" name="buscar" value="{{ request('buscar') }}" placeholder="Nombre, apellido, email, CI o telefono">
            </div>
            <div class="admin-field">
                <label for="rol">Rol</label>
                <select class="admin-select" id="rol" name="rol">
                    <option value="">Todos</option>
                    <option value="admin" @selected(request('rol') === 'admin')>admin</option>
                    <option value="usuario" @selected(request('rol') === 'usuario')>usuario</option>
                </select>
            </div>
            <div class="admin-field">
                <label for="estado">Estado</label>
                <select class="admin-select" id="estado" name="estado">
                    <option value="">Todos</option>
                    <option value="activo" @selected(request('estado') === 'activo')>activo</option>
                    <option value="inactivo" @selected(request('estado') === 'inactivo')>inactivo</option>
                    <option value="bloqueado" @selected(request('estado') === 'bloqueado')>bloqueado</option>
                </select>
            </div>
            <button class="admin-button admin-button-primary" type="submit">Buscar</button>
            <a class="admin-button admin-button-muted" href="{{ route('admin.usuarios.index') }}">Limpiar</a>
        </form>
    </section>

    <section class="admin-card">
        <div class="admin-card-header">
            <div>
                <h2>Listado de usuarios</h2>
                <p>Los usuarios no se eliminan fisicamente; se activan, desactivan o bloquean.</p>
            </div>
        </div>
        <div class="admin-table-wrapper">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Nombre completo</th>
                        <th>Email</th>
                        <th>Telefono</th>
                        <th>CI</th>
                        <th>Rol</th>
                        <th>Estado</th>
                        <th>QR asociado</th>
                        <th>Fecha registro</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($usuarios as $usuario)
                        <tr>
                            <td><strong>{{ $usuario->nombre }} {{ $usuario->apellido_paterno }} {{ $usuario->apellido_materno }}</strong></td>
                            <td>{{ $usuario->email }}</td>
                            <td>{{ $usuario->telefono ?? 'Sin telefono' }}</td>
                            <td>{{ $usuario->ci ?? 'Sin CI' }}</td>
                            <td><span class="role-badge {{ $usuario->rol }}">{{ $usuario->rol }}</span></td>
                            <td><span class="status-badge {{ $usuario->estado }}">{{ $usuario->estado }}</span></td>
                            <td>{{ $usuario->codigoQr?->codigo ?? 'Sin QR' }}</td>
                            <td>{{ $usuario->fecha_registro?->format('d/m/Y H:i') ?? $usuario->created_at?->format('d/m/Y H:i') }}</td>
                            <td>
                                <div class="admin-actions">
                                    <a class="admin-button admin-button-muted" href="{{ route('admin.usuarios.show', $usuario) }}">Ver detalle</a>
                                    @if($usuario->estado !== 'activo')
                                        <form method="POST" action="{{ route('admin.usuarios.activar', $usuario) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button class="admin-button admin-button-success" type="submit">Activar</button>
                                        </form>
                                    @endif
                                    @if($usuario->estado !== 'inactivo')
                                        <form method="POST" action="{{ route('admin.usuarios.desactivar', $usuario) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button class="admin-button admin-button-warning" type="submit">Desactivar</button>
                                        </form>
                                    @endif
                                    @if($usuario->estado !== 'bloqueado')
                                        <form method="POST" action="{{ route('admin.usuarios.bloquear', $usuario) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button class="admin-button admin-button-danger" type="submit">Bloquear</button>
                                        </form>
                                    @endif
                                    <form method="POST" action="{{ route('admin.usuarios.rol', $usuario) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="rol" value="{{ $usuario->rol === 'admin' ? 'usuario' : 'admin' }}">
                                        <button class="admin-button admin-button-primary" type="submit">
                                            {{ $usuario->rol === 'admin' ? 'Cambiar a usuario' : 'Cambiar a admin' }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="admin-empty-state">No se encontraron usuarios con los filtros actuales.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="admin-pagination">{{ $usuarios->links() }}</div>
    </section>
@endsection
