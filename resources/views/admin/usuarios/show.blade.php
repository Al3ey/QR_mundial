@extends('layouts.admin')

@section('title', 'Detalle usuario '.$user->nombre)

@section('content')
    <header class="admin-page-header">
        <p class="admin-page-kicker">Detalle de usuario</p>
        <h1 class="admin-page-title">{{ $user->nombre }} {{ $user->apellido_paterno }}</h1>
        <p class="admin-page-subtitle">Datos principales, QR asociado y controles administrativos de cuenta.</p>
    </header>

    <section class="admin-card admin-detail-grid">
        <div class="admin-detail-list">
            <span class="role-badge {{ $user->rol }}">{{ $user->rol }}</span>
            <span class="status-badge {{ $user->estado }}">{{ $user->estado }}</span>
            <p><strong>Nombre completo:</strong> {{ $user->nombre }} {{ $user->apellido_paterno }} {{ $user->apellido_materno }}</p>
            <p><strong>Email:</strong> {{ $user->email }}</p>
            <p><strong>Telefono:</strong> {{ $user->telefono ?? 'Sin telefono' }}</p>
            <p><strong>CI:</strong> {{ $user->ci ?? 'Sin CI' }}</p>
            <p><strong>Fecha de registro:</strong> {{ $user->fecha_registro?->format('d/m/Y H:i') ?? $user->created_at?->format('d/m/Y H:i') }}</p>
            <p><strong>Predicciones asociadas:</strong> {{ $user->predicciones_count }}</p>
            <p><strong>QR asociado:</strong> {{ $user->codigoQr?->codigo ?? 'Sin QR' }}</p>
        </div>

        <div class="admin-actions detail-actions">
            @if($user->estado !== 'activo')
                <form method="POST" action="{{ route('admin.usuarios.activar', $user) }}">
                    @csrf
                    @method('PATCH')
                    <button class="admin-button admin-button-success" type="submit">Activar usuario</button>
                </form>
            @endif
            @if($user->estado !== 'inactivo')
                <form method="POST" action="{{ route('admin.usuarios.desactivar', $user) }}">
                    @csrf
                    @method('PATCH')
                    <button class="admin-button admin-button-warning" type="submit">Desactivar usuario</button>
                </form>
            @endif
            @if($user->estado !== 'bloqueado')
                <form method="POST" action="{{ route('admin.usuarios.bloquear', $user) }}">
                    @csrf
                    @method('PATCH')
                    <button class="admin-button admin-button-danger" type="submit">Bloquear usuario</button>
                </form>
            @endif
            <form method="POST" action="{{ route('admin.usuarios.rol', $user) }}">
                @csrf
                @method('PATCH')
                <input type="hidden" name="rol" value="{{ $user->rol === 'admin' ? 'usuario' : 'admin' }}">
                <button class="admin-button admin-button-primary" type="submit">
                    {{ $user->rol === 'admin' ? 'Cambiar a usuario' : 'Cambiar a admin' }}
                </button>
            </form>
        </div>
    </section>
@endsection
