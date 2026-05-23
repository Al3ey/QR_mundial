@extends('layouts.public')

@section('content')
<div class="worldcup-container">
    <header class="worldcup-header">
        <h1>Equipos del Mundial 2026</h1>
        <p class="worldcup-subtitle">{{ count($teams['response'] ?? []) }} selecciones participantes</p>
    </header>

    @if(!empty($teams['response']))
        <div class="teams-grid">
            @foreach($teams['response'] as $team)
                <article class="team-card">
                    @if($team['logo'])
                        <img src="{{ $team['logo'] }}" alt="{{ $team['name'] }}" class="team-logo-large">
                    @else
                        <div class="team-logo-placeholder">{{ substr($team['name'], 0, 2) }}</div>
                    @endif
                    <h3>{{ $team['name'] }}</h3>
                    @if($team['code'])
                        <span class="team-code">{{ $team['code'] }}</span>
                    @endif
                    @if($team['country'])
                        <span class="team-country">{{ $team['country'] }}</span>
                    @endif
                </article>
            @endforeach
        </div>
    @else
        <div class="worldcup-empty">
            <p>No se pudieron cargar los equipos.</p>
        </div>
    @endif

    <div class="worldcup-nav">
        <a href="{{ route('worldcup.index') }}" class="btn btn-outline">Volver a partidos</a>
    </div>
</div>

<style>
.teams-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
    gap: 16px;
    margin-top: 24px;
}

.team-card {
    background: linear-gradient(145deg, rgba(255,255,255,0.08), rgba(255,255,255,0.03));
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 16px;
    padding: 20px;
    text-align: center;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.team-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.3);
}

.team-logo-large {
    width: 80px;
    height: 80px;
    object-fit: contain;
    margin-bottom: 12px;
}

.team-logo-placeholder {
    width: 80px;
    height: 80px;
    background: rgba(255,255,255,0.1);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    font-weight: bold;
    color: #666;
    margin: 0 auto 12px;
}

.team-card h3 {
    color: white;
    font-size: 1rem;
    margin: 0 0 8px;
    font-family: 'Oswald', sans-serif;
}

.team-code {
    display: inline-block;
    background: rgba(0, 119, 230, 0.2);
    color: #dbeafe;
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: bold;
    margin-bottom: 4px;
}

.team-country {
    display: block;
    color: #888;
    font-size: 0.8rem;
}
</style>
@endsection