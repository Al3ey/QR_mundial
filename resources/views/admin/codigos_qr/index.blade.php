@extends('layouts.admin')

@section('title', 'Codigos QR')

@section('content')
    <header class="admin-page-header">
        <p class="admin-page-kicker">Accesos QR</p>
        <h1 class="admin-page-title">Codigos QR</h1>
        <p class="admin-page-subtitle">Genera, controla y descarga los accesos unicos del torneo.</p>
    </header>

    <section class="admin-kpi-grid">
        <article class="admin-kpi-card"><strong class="admin-kpi-value">{{ $resumen['total'] }}</strong><span class="admin-kpi-label">Total QRs</span></article>
        <article class="admin-kpi-card"><strong class="admin-kpi-value">{{ $resumen['disponibles'] }}</strong><span class="admin-kpi-label">Disponibles</span></article>
        <article class="admin-kpi-card"><strong class="admin-kpi-value">{{ $resumen['usados'] }}</strong><span class="admin-kpi-label">Usados</span></article>
        <article class="admin-kpi-card"><strong class="admin-kpi-value">{{ $resumen['bloqueados'] }}</strong><span class="admin-kpi-label">Bloqueados</span></article>
        <article class="admin-kpi-card"><strong class="admin-kpi-value">{{ $resumen['deshabilitados'] }}</strong><span class="admin-kpi-label">Deshabilitados</span></article>
    </section>

    <section class="admin-card">
        <div class="admin-card-header">
            <div>
                <h2>Generar nuevos accesos</h2>
                <p>Cada QR generado sera unico y se podra usar una sola vez.</p>
            </div>
        </div>
        <form method="POST" action="{{ route('admin.codigos_qr.generar') }}" class="admin-form-inline">
            @csrf
            <div class="admin-field">
                <label for="cantidad">Cantidad</label>
                <input class="admin-input" id="cantidad" type="number" name="cantidad" min="1" max="100" required value="{{ old('cantidad', 1) }}">
            </div>
            <button class="admin-button admin-button-primary" type="submit">Generar QRs</button>
        </form>
    </section>

    @if(session('codigos_generados'))
        <section class="admin-card">
            <div class="admin-card-header">
                <div>
                    <h2>QRs generados</h2>
                    <p>Imagen real, URL de registro y descarga lista para impresion.</p>
                </div>
            </div>
            <div class="qr-card-grid">
                @foreach(session('codigos_generados') as $qr)
                    <article class="qr-card">
                        <span class="admin-page-kicker">Codigo</span>
                        <strong>{{ $qr['codigo'] }}</strong>
                        @if($qr['imagen_url'])
                            <img class="qr-preview" src="{{ $qr['imagen_url'] }}" alt="QR {{ $qr['codigo'] }}">
                        @endif
                        <a class="qr-url" href="{{ $qr['url'] }}" target="_blank" rel="noopener">{{ $qr['url'] }}</a>
                        <div class="admin-actions">
                            <a class="admin-button admin-button-muted" href="{{ $qr['url'] }}" target="_blank" rel="noopener">Abrir URL</a>
                            <a class="admin-button admin-button-primary" href="{{ route('admin.codigos_qr.descargar', $qr['id_qr']) }}">Descargar QR</a>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @endif

    <section class="admin-card">
        <div class="admin-card-header">
            <div>
                <h2>Listado general</h2>
                <p>Historial completo de accesos y cambios de estado.</p>
            </div>
        </div>

        <div class="admin-table-wrapper">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Codigo</th>
                        <th>QR miniatura</th>
                        <th>Estado</th>
                        <th>Usuario asociado</th>
                        <th>Generado por</th>
                        <th>Fecha generacion</th>
                        <th>Fecha uso</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($codigos as $codigo)
                        <tr>
                            <td><strong>{{ $codigo->codigo }}</strong></td>
                            <td>
                                @if($codigo->imagenUrl())
                                    <img class="qr-miniature" src="{{ $codigo->imagenUrl() }}" alt="QR {{ $codigo->codigo }}">
                                @else
                                    <span class="admin-muted">Sin imagen</span>
                                @endif
                            </td>
                            <td><span class="status-badge {{ $codigo->estado }}">{{ $codigo->estado }}</span></td>
                            <td>{{ $codigo->usuario ? $codigo->usuario->nombre.' '.$codigo->usuario->apellido_paterno : 'Sin usuario' }}</td>
                            <td>{{ $codigo->generadoPor?->nombre ?? 'No registrado' }}</td>
                            <td>{{ $codigo->fecha_generacion?->format('d/m/Y H:i') ?? 'No registrada' }}</td>
                            <td>{{ $codigo->fecha_uso?->format('d/m/Y H:i') ?? 'No usado' }}</td>
                            <td>
                                <div class="admin-actions">
                                    <a class="admin-button admin-button-muted" href="{{ route('admin.codigos_qr.show', $codigo) }}">Ver QR</a>
                                    @if($codigo->ruta_imagen_qr)
                                        <a class="admin-button admin-button-primary" href="{{ route('admin.codigos_qr.descargar', $codigo) }}">Descargar</a>
                                    @endif
                                    @if($codigo->estado === 'disponible')
                                        <form method="POST" action="{{ route('admin.codigos_qr.bloquear', $codigo) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button class="admin-button admin-button-warning" type="submit">Bloquear</button>
                                        </form>
                                    @endif
                                    @if($codigo->estado === 'bloqueado' && $codigo->id_usuario === null && $codigo->fecha_uso === null)
                                        <form method="POST" action="{{ route('admin.codigos_qr.reactivar', $codigo) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button class="admin-button admin-button-success" type="submit">Reactivar</button>
                                        </form>
                                    @endif
                                    @if(in_array($codigo->estado, ['disponible', 'bloqueado'], true) && $codigo->id_usuario === null && $codigo->fecha_uso === null)
                                        <form method="POST" action="{{ route('admin.codigos_qr.deshabilitar', $codigo) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button class="admin-button admin-button-danger" type="submit">Deshabilitar</button>
                                        </form>
                                    @endif
                                    @if($codigo->estado === 'deshabilitado' && $codigo->id_usuario === null && $codigo->fecha_uso === null)
                                        <form method="POST" action="{{ route('admin.codigos_qr.restaurar', $codigo) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button class="admin-button admin-button-success" type="submit">Restaurar</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="admin-empty-state">Todavia no hay codigos QR generados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="admin-pagination">{{ $codigos->links() }}</div>
    </section>
@endsection
