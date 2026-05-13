@extends('layouts.admin')

@section('title', 'Detalle QR '.$codigoQr->codigo)

@section('content')
    <header class="admin-page-header">
        <p class="admin-page-kicker">Detalle de acceso</p>
        <h1 class="admin-page-title">{{ $codigoQr->codigo }}</h1>
        <p class="admin-page-subtitle">Visualiza la imagen QR, su URL de registro y el estado operativo del acceso.</p>
    </header>

    <section class="admin-card admin-detail-grid">
        <div>
            @if($codigoQr->imagenUrl())
                <img class="qr-preview" src="{{ $codigoQr->imagenUrl() }}" alt="QR {{ $codigoQr->codigo }}">
            @else
                <p class="admin-muted">Este QR no tiene imagen registrada.</p>
            @endif
        </div>
        <div class="admin-detail-list">
            <span class="status-badge {{ strtolower($codigoQr->estado) }}">{{ $codigoQr->estado }}</span>
            <p><strong>URL de registro:</strong> {{ $urlRegistro ?? 'No disponible para codigos antiguos sin token cifrado' }}</p>
            <p><strong>Usuario asociado:</strong> {{ $codigoQr->usuario?->nombre ?? 'Sin usuario' }} {{ $codigoQr->usuario?->apellido_paterno }}</p>
            <p><strong>Generado por:</strong> {{ $codigoQr->generadoPor?->nombre ?? 'No registrado' }}</p>
            <p><strong>Fecha generacion:</strong> {{ $codigoQr->fecha_generacion?->format('d/m/Y H:i') ?? 'No registrada' }}</p>
            <p><strong>Fecha uso:</strong> {{ $codigoQr->fecha_uso?->format('d/m/Y H:i') ?? 'No usado' }}</p>

            <div class="admin-actions">
                @if($urlRegistro)
                    <a class="admin-button admin-button-muted" href="{{ $urlRegistro }}" target="_blank" rel="noopener">Abrir URL</a>
                @endif
                @if($codigoQr->ruta_imagen_qr)
                    <a class="admin-button admin-button-primary" href="{{ route('admin.codigos_qr.descargar', $codigoQr) }}">Descargar QR</a>
                @endif
            </div>
        </div>
    </section>
@endsection
