@extends('layouts.admin')

@section('title', $title)

@section('content')
    <header class="admin-page-header">
        <p class="admin-page-kicker">{{ strtoupper($module) }}</p>
        <h1 class="admin-page-title">{{ $title }}</h1>
        <p class="admin-page-subtitle">{{ $subtitle }}</p>
    </header>

    <section class="admin-card">
        <form method="GET" action="{{ route($route.'.index') }}" class="admin-filter-bar">
            <div class="admin-field">
                <label for="buscar">Buscar</label>
                <input class="admin-input" id="buscar" type="search" name="buscar" value="{{ request('buscar') }}" placeholder="Buscar registros">
            </div>
            <div class="admin-field">
                <label for="estado">Estado</label>
                <select class="admin-select" id="estado" name="estado">
                    <option value="">Todos</option>
                    @foreach(['activo','inactivo','activa','inactiva','programado','en_vivo','finalizado','suspendido','cancelado','registrada','bloqueada','calculada','anulada','entregado','pendiente','enviada','leida','cancelada'] as $estado)
                        <option value="{{ $estado }}" @selected(request('estado') === $estado)>{{ $estado }}</option>
                    @endforeach
                </select>
            </div>
            @foreach($filters ?? [] as $filter)
                <div class="admin-field">
                    <label for="{{ $filter['name'] }}">{{ $filter['label'] }}</label>
                    @if(($filter['type'] ?? 'select') === 'date')
                        <input class="admin-input" id="{{ $filter['name'] }}" type="date" name="{{ $filter['name'] }}" value="{{ request($filter['name']) }}">
                    @else
                        <select class="admin-select" id="{{ $filter['name'] }}" name="{{ $filter['name'] }}">
                            <option value="">Todos</option>
                            @foreach($filter['options'] as $key => $label)
                                <option value="{{ $key }}" @selected((string) request($filter['name']) === (string) $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    @endif
                </div>
            @endforeach
            <button class="admin-button admin-button-primary" type="submit">Filtrar</button>
            <a class="admin-button admin-button-muted" href="{{ route($route.'.index') }}">Limpiar</a>
            @if(Route::has($route.'.create'))
                <a class="admin-button admin-button-success" href="{{ route($route.'.create') }}">Crear</a>
            @endif
        </form>
        @if($module === 'ranking')
            <form class="admin-toolbar-form" method="POST" action="{{ route('admin.ranking.recalcular') }}">
                @csrf
                @method('PATCH')
                <button class="admin-button admin-button-warning" type="submit">Recalcular ranking</button>
            </form>
        @endif
    </section>

    <section class="admin-card">
        <div class="admin-card-header">
            <div>
                <h2>Listado</h2>
                <p>Acciones administrativas con conservacion de historial.</p>
            </div>
        </div>

        <div class="admin-table-wrapper">
            <table class="admin-table">
                <thead>
                    <tr>
                        @foreach($columns as $label)
                            <th>{{ $label }}</th>
                        @endforeach
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $item)
                        <tr>
                            @foreach($columns as $key => $label)
                                @php($value = data_get($item, $key))
                                <td>
                                    @if($key === 'estado')
                                        <span class="status-badge {{ $value }}">{{ $value }}</span>
                                    @elseif($value instanceof \Carbon\CarbonInterface)
                                        {{ $value->format('d/m/Y H:i') }}
                                    @else
                                        {{ $value ?? 'No registrado' }}
                                    @endif
                                </td>
                            @endforeach
                            <td>
                                <div class="admin-actions">
                                    <a class="admin-button admin-button-muted" href="{{ route($route.'.show', $item) }}">Ver</a>
                                    @if(Route::has($route.'.edit'))
                                        <a class="admin-button admin-button-primary" href="{{ route($route.'.edit', $item) }}">Editar</a>
                                    @endif

                                    @include('admin.crud.partials.actions', ['module' => $module, 'item' => $item])
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ count($columns) + 1 }}" class="admin-empty-state">No hay registros para mostrar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="admin-pagination">{{ $items->links() }}</div>
    </section>
@endsection
