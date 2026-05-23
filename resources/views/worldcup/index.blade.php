@extends('layouts.public')

@section('content')
<div class="worldcup-container">
    <header class="worldcup-header">
        <h1>Partidos de Hoy</h1>
        <p class="worldcup-date">{{ now()->format('d M Y') }}</p>
    </header>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    @if(empty($todayFixtures['response']))
        <div class="worldcup-empty">
            <p>No hay partidos programados para hoy.</p>
            <a href="{{ route('worldcup.fixtures') }}" class="btn btn-primary">Ver todos los fixtures</a>
        </div>
    @else
        <div class="matches-grid">
            @foreach($todayFixtures['response'] as $fixture)
                @php
                    $apiId = $fixture['fixture']['id'];
                    $partido = $partidos[$apiId] ?? null;
                    $prediccion = $predicciones[$apiId] ?? null;
                    $fecha = \Carbon\Carbon::parse($fixture['fixture']['date']);
                    $estado = $fixture['fixture']['status']['short'] ?? 'NS';
                    $puedePredecir = $estado === 'NS' && !$prediccion && $fecha->subMinutes(5)->isFuture();
                @endphp

                <article class="match-card" data-fixture="{{ $apiId }}">
                    <div class="match-datetime">
                        <span class="match-time">{{ $fecha->format('H:i') }}</span>
                        <span class="match-league">{{ $fixture['league']['name'] }}</span>
                    </div>

                    <div class="match-teams">
                        <div class="match-team home">
                            @if($fixture['teams']['home']['logo'])
                                <img src="{{ $fixture['teams']['home']['logo'] }}" alt="{{ $fixture['teams']['home']['name'] }}" class="team-logo">
                            @endif
                            <span class="team-name">{{ $fixture['teams']['home']['name'] }}</span>
                        </div>

                        <div class="match-score">
                            @if($fixture['goals']['home'] !== null && $fixture['goals']['away'] !== null)
                                <span class="score-display">{{ $fixture['goals']['home'] }} - {{ $fixture['goals']['away'] }}</span>
                            @else
                                <span class="vs">VS</span>
                            @endif
                        </div>

                        <div class="match-team away">
                            @if($fixture['teams']['away']['logo'])
                                <img src="{{ $fixture['teams']['away']['logo'] }}" alt="{{ $fixture['teams']['away']['name'] }}" class="team-logo">
                            @endif
                            <span class="team-name">{{ $fixture['teams']['away']['name'] }}</span>
                        </div>
                    </div>

                    <div class="match-status-row">
                        <span class="status-badge {{ strtolower($estado) }}">{{ $estado }}</span>
                        @if($fixture['fixture']['venue']['name'])
                            <span class="match-venue">{{ $fixture['fixture']['venue']['name'] }}</span>
                        @endif
                    </div>

                    <div class="match-actions">
                        @if($prediccion)
                            <div class="prediction-made">
                                <span>Tu prediccion: {{ $prediccion->goles_local_predicho }} - {{ $prediccion->goles_visitante_predicho }}</span>
                                <span class="prediction-result">{{ $prediccion->resultado_predicho }}</span>
                            </div>
                        @elseif($estado === 'NS' && $fecha->subMinutes(5)->isFuture())
                            <button type="button" class="btn-prediction" onclick="openPredictionModal({{ $apiId }}, {{ $partido?->id_partido ?? 'null' }}, '{{ $fixture['teams']['home']['name'] }}', '{{ $fixture['teams']['away']['name'] }}', '{{ $fecha->format('Y-m-d H:i:s') }}')">
                                Hacer prediccion
                            </button>
                        @elseif($estado !== 'NS')
                            <span class="match-closed">Partido cerrado</span>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    @endif

    <div class="worldcup-nav">
        <a href="{{ route('worldcup.fixtures') }}" class="btn btn-outline">Ver todos los fixtures</a>
        <a href="{{ route('worldcup.yesterday') }}" class="btn btn-outline">Partidos de ayer</a>
    </div>
</div>

@include('worldcup.partials.prediction-modal')
@endsection

@section('scripts')
<script>
function openPredictionModal(fixtureId, partidoId, homeTeam, awayTeam, matchDate) {
    document.getElementById('fixtureId').value = fixtureId;
    document.getElementById('partidoId').value = partidoId;
    document.getElementById('matchInfo').textContent = homeTeam + ' vs ' + awayTeam;
    document.getElementById('matchDateTime').textContent = matchDate.replace('T', ' ').substring(0, 16);
    document.getElementById('predictionModal').classList.add('active');
}

function closePredictionModal() {
    document.getElementById('predictionModal').classList.remove('active');
    document.getElementById('predictionForm').reset();
}

document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('predictionForm').addEventListener('submit', function(e) {
        const submitBtn = this.querySelector('button[type="submit"]');
        submitBtn.disabled = true;
        submitBtn.textContent = 'Guardando...';
    });
});
</script>
@endsection