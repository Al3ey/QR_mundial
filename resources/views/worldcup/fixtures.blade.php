@extends('layouts.public')

@section('content')
<div class="worldcup-container">
    <header class="worldcup-header">
        <h1>Todos los Fixtures</h1>

        <form method="GET" action="{{ route('worldcup.fixtures.date') }}" class="date-filter">
            <input type="date" name="date" value="{{ $date ?? now()->format('Y-m-d') }}" max="{{ now()->format('Y-m-d') }}">
            <button type="submit" class="btn btn-primary">Buscar</button>
        </form>
    </header>

    @if(!empty($fixtures['response']))
        <div class="matches-grid">
            @foreach($fixtures['response'] as $fixture)
                @php
                    $fecha = \Carbon\Carbon::parse($fixture['fixture']['date']);
                    $estado = $fixture['fixture']['status']['short'] ?? 'NS';
                @endphp

                <article class="match-card compact">
                    <div class="match-datetime">
                        <span class="match-date">{{ $fecha->format('d M') }}</span>
                        <span class="match-time">{{ $fecha->format('H:i') }}</span>
                    </div>

                    <div class="match-teams">
                        <div class="match-team home">
                            @if($fixture['teams']['home']['logo'])
                                <img src="{{ $fixture['teams']['home']['logo'] }}" alt="" class="team-logo small">
                            @endif
                            <span>{{ $fixture['teams']['home']['name'] }}</span>
                        </div>

                        <div class="match-score">
                            @if($fixture['goals']['home'] !== null)
                                <span>{{ $fixture['goals']['home'] }} - {{ $fixture['goals']['away'] }}</span>
                            @else
                                <span class="vs-small">VS</span>
                            @endif
                        </div>

                        <div class="match-team away">
                            @if($fixture['teams']['away']['logo'])
                                <img src="{{ $fixture['teams']['away']['logo'] }}" alt="" class="team-logo small">
                            @endif
                            <span>{{ $fixture['teams']['away']['name'] }}</span>
                        </div>
                    </div>

                    <span class="status-badge {{ strtolower($estado) }}">{{ $estado }}</span>
                </article>
            @endforeach
        </div>
    @else
        <div class="worldcup-empty">
            <p>No hay partidos para esta fecha.</p>
        </div>
    @endif

    <div class="worldcup-nav">
        <a href="{{ route('worldcup.index') }}" class="btn btn-outline">Volver a hoy</a>
    </div>
</div>
@endsection