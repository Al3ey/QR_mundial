@extends('layouts.admin')

@section('title', 'Detalle de auditoria')

@section('content')
    <header class="admin-page-header">
        <p class="admin-page-kicker">Auditoria</p>
        <h1 class="admin-page-title">{{ $log->modulo }} / {{ $log->accion }}</h1>
        <p class="admin-page-subtitle">{{ $log->descripcion ?? 'Registro de auditoria administrativa.' }}</p>
    </header>

    <section class="admin-card admin-detail-grid">
        <div class="admin-detail-list">
            <p><strong>Fecha:</strong> {{ $log->created_at?->format('d/m/Y H:i:s') }}</p>
            <p><strong>Usuario:</strong> {{ $log->usuario?->email ?? 'Sistema' }}</p>
            <p><strong>Modulo:</strong> {{ $log->modulo }}</p>
            <p><strong>Accion:</strong> {{ $log->accion }}</p>
            <p><strong>Entidad:</strong> {{ $log->entidad_tipo ? class_basename($log->entidad_tipo).' #'.$log->entidad_id : 'No aplica' }}</p>
            <p><strong>IP:</strong> {{ $log->ip ?? 'No registrada' }}</p>
            <p><strong>User agent:</strong> {{ $log->user_agent ?? 'No registrado' }}</p>
        </div>
        <div class="admin-detail-list">
            <h2>Datos anteriores</h2>
            <pre class="admin-log-json">{{ json_encode($log->datos_anteriores, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) ?: 'null' }}</pre>
            <h2>Datos nuevos</h2>
            <pre class="admin-log-json">{{ json_encode($log->datos_nuevos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) ?: 'null' }}</pre>
        </div>
    </section>
@endsection
