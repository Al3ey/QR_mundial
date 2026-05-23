<?php

namespace App\Services;

use App\Models\Equipo;
use App\Models\EquipoLiga;
use App\Models\Partido;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class WorldCupSyncService
{
    public function syncTeams(array $apiTeams, int $ligaId): array
    {
        $synced = [];

        foreach ($apiTeams as $apiTeam) {
            $apiId = $apiTeam['id'];
            $existing = Equipo::findByApiId($apiId);

            if ($existing) {
                $existing->update([
                    'logo' => $apiTeam['logo'] ?? $existing->logo,
                    'pais' => $apiTeam['country'] ?? $existing->pais,
                ]);
                $synced[] = $existing;
                Log::info("WorldCupSync: Equipo actualizado", ['id' => $existing->id_equipo, 'nombre' => $existing->nombre]);
            } else {
                $equipo = Equipo::create([
                    'nombre' => $apiTeam['name'],
                    'codigo_fifa' => $apiTeam['code'] ?? null,
                    'id_api_externo' => $apiId,
                    'logo' => $apiTeam['logo'] ?? null,
                    'pais' => $apiTeam['country'] ?? null,
                    'estado' => 'activo',
                ]);

                EquipoLiga::updateOrCreate(
                    ['id_equipo' => $equipo->id_equipo, 'id_liga' => $ligaId],
                    ['id_equipo' => $equipo->id_equipo, 'id_liga' => $ligaId]
                );

                $synced[] = $equipo;
                Log::info("WorldCupSync: Equipo creado", ['id' => $equipo->id_equipo, 'nombre' => $equipo->nombre]);
            }
        }

        return $synced;
    }

    public function syncMatches(array $apiFixtures, int $ligaId): array
    {
        $synced = [];

        foreach ($apiFixtures as $fixture) {
            $apiId = $fixture['fixture']['id'];
            $apiTeamHome = $fixture['teams']['home'];
            $apiTeamAway = $fixture['teams']['away'];

            $equipoLocal = Equipo::findByApiId($apiTeamHome['id']);
            $equipoVisitante = Equipo::findByApiId($apiTeamAway['id']);

            if (!$equipoLocal || !$equipoVisitante) {
                Log::warning("WorldCupSync: Equipos no encontrados para fixture", [
                    'fixture_id' => $apiId,
                    'home' => $apiTeamHome['id'] ?? 'N/A',
                    'away' => $apiTeamAway['id'] ?? 'N/A',
                ]);
                continue;
            }

            $fechaPartido = \Carbon\Carbon::parse($fixture['fixture']['date']);
            $estado = Partido::mapStatusFromApi($fixture['fixture']['status']['short']);
            $golesLocal = $fixture['goals']['home'];
            $golesVisitante = $fixture['goals']['away'];
            $estadio = $fixture['fixture']['venue']['name'] ?? null;
            $fase = $fixture['league']['round'] ?? null;

            $partido = Partido::findByApiId($apiId);

            if ($partido) {
                $partido->update([
                    'fecha_partido' => $fechaPartido,
                    'estado' => $estado,
                    'goles_local' => $golesLocal,
                    'goles_visitante' => $golesVisitante,
                    'estadio' => $estadio,
                    'fase' => $fase,
                ]);
                $synced[] = $partido;
                Log::info("WorldCupSync: Partido actualizado", ['id' => $partido->id_partido, 'api_id' => $apiId]);
            } else {
                $partido = Partido::create([
                    'id_api_externo' => $apiId,
                    'id_liga' => $ligaId,
                    'id_equipo_local' => $equipoLocal->id_equipo,
                    'id_equipo_visitante' => $equipoVisitante->id_equipo,
                    'fecha_partido' => $fechaPartido,
                    'estado' => $estado,
                    'goles_local' => $golesLocal,
                    'goles_visitante' => $golesVisitante,
                    'estadio' => $estadio,
                    'fase' => $fase,
                ]);
                $synced[] = $partido;
                Log::info("WorldCupSync: Partido creado", ['id' => $partido->id_partido, 'api_id' => $apiId]);
            }
        }

        return $synced;
    }
}