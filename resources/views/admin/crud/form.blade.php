@extends('layouts.admin')

@section('title', $title)

@section('content')
    <header class="admin-page-header">
        <p class="admin-page-kicker">{{ strtoupper($module) }}</p>
        <h1 class="admin-page-title">{{ $title }}</h1>
        <p class="admin-page-subtitle">{{ $subtitle }}</p>
    </header>

    <section class="admin-card">
        <form class="admin-form-grid" method="POST" action="{{ $item ? route($route.'.update', $item) : route($route.'.store') }}">
            @csrf
            @if($item)
                @method('PUT')
            @endif

            @foreach($fields as $field)
                @php
                    $rawValue = old($field['name'], data_get($item, $field['name']));
                    if ($rawValue instanceof \Carbon\CarbonInterface && ($field['type'] ?? '') === 'datetime-local') {
                        $rawValue = $rawValue->format('Y-m-d\TH:i');
                    } elseif ($rawValue instanceof \Carbon\CarbonInterface && ($field['type'] ?? '') === 'date') {
                        $rawValue = $rawValue->format('Y-m-d');
                    }
                @endphp
                <div class="admin-field {{ ($field['type'] ?? '') === 'textarea' ? 'full' : '' }}">
                    <label for="{{ $field['name'] }}">{{ $field['label'] }}</label>
                    @if(($field['type'] ?? 'text') === 'select')
                        <select class="admin-select" id="{{ $field['name'] }}" name="{{ $field['name'] }}">
                            @if($field['nullable'] ?? false)
                                <option value="">Sin asignar</option>
                            @endif
                            @foreach($field['options'] as $key => $label)
                                <option value="{{ $key }}" @selected((string) $rawValue === (string) $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    @elseif(($field['type'] ?? 'text') === 'textarea')
                        <textarea class="admin-input admin-textarea" id="{{ $field['name'] }}" name="{{ $field['name'] }}">{{ $rawValue }}</textarea>
                    @else
                        <input class="admin-input" id="{{ $field['name'] }}" type="{{ $field['type'] ?? 'text' }}" name="{{ $field['name'] }}" value="{{ $rawValue }}">
                    @endif
                    @error($field['name'])
                        <small class="admin-field-error">{{ $message }}</small>
                    @enderror
                </div>
            @endforeach

            <div class="admin-actions full">
                <button class="admin-button admin-button-primary" type="submit">Guardar</button>
                <a class="admin-button admin-button-muted" href="{{ route($route.'.index') }}">Volver</a>
            </div>
        </form>
    </section>
@endsection
