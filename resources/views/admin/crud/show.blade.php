@extends('layouts.admin')

@section('title', $title)

@section('content')
    <header class="admin-page-header">
        <p class="admin-page-kicker">{{ strtoupper($module) }}</p>
        <h1 class="admin-page-title">{{ $title }}</h1>
        <p class="admin-page-subtitle">{{ $subtitle }}</p>
    </header>

    <section class="admin-card">
        <div class="admin-detail-list">
            @foreach($columns as $key => $label)
                @php($value = data_get($item, $key))
                <p>
                    <strong>{{ $label }}:</strong>
                    @if($key === 'estado')
                        <span class="status-badge {{ $value }}">{{ $value }}</span>
                    @elseif($value instanceof \Carbon\CarbonInterface)
                        {{ $value->format('d/m/Y H:i') }}
                    @else
                        {{ $value ?? 'No registrado' }}
                    @endif
                </p>
            @endforeach
        </div>

        <div class="admin-actions">
            <a class="admin-button admin-button-muted" href="{{ route($route.'.index') }}">Volver</a>
            @if(Route::has($route.'.edit'))
                <a class="admin-button admin-button-primary" href="{{ route($route.'.edit', $item) }}">Editar</a>
            @endif
            @include('admin.crud.partials.actions', ['module' => $module, 'item' => $item])
        </div>
    </section>
@endsection
