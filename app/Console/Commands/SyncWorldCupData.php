<?php

namespace App\Console\Commands;

use App\Services\FootballService;
use App\Services\WorldCupSyncService;
use App\Models\Liga;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SyncWorldCupData extends Command
{
    protected $signature = 'worldcup:sync
                            {--full : Sincronizar equipos completos y todos los fixtures}
                            {--date= : Fecha especifica para sincronizar (YYYY-MM-DD)}';

    protected $description = 'Sincroniza datos del Mundial desde API-Football';

    public function handle(FootballService $football, WorldCupSyncService $sync): int
    {
        $liga = Liga::where('nombre', 'Copa Mundial 2026')->first();

        if (!$liga) {
            $this->error('No se encontro la liga "Copa Mundial 2026". Ejecuta los seeders primero.');
            Log::error('WorldCupSync: Liga Copa Mundial 2026 no encontrada');
            return Command::FAILURE;
        }

        $ligaId = $liga->id_liga;

        if ($this->option('full')) {
            $this->info('=== Sincronizacion completa del Mundial ===');
            $this->syncFull($football, $sync, $ligaId);
            return Command::SUCCESS;
        }

        if ($date = $this->option('date')) {
            $this->info("=== Sincronizando fixtures para {$date} ===");
            $this->syncByDate($football, $sync, $ligaId, $date);
            return Command::SUCCESS;
        }

        $this->info('=== Sincronizando fixtures de hoy ===');
        $this->syncByDate($football, $sync, $ligaId, now()->format('Y-m-d'));
        return Command::SUCCESS;
    }

    private function syncFull(FootballService $football, WorldCupSyncService $sync, int $ligaId): void
    {
        $this->info('Sincronizando equipos...');
        $football->withoutSync()->syncTeams();

        $this->info('Sincronizando todos los fixtures...');
        $count = $football->withoutSync()->syncAllFixtures();

        $this->info('Equipos sincronizados desde API.');
        $this->info('Partidos sincronizados: ' . count($count));
        $this->info('=== Sincronizacion completa finalizada ===');
        $this->info('Requests API usadas hoy: ' . $football->getRequestsUsedToday());

        Log::info('WorldCupSync: Sincronizacion completa ejecutada');
    }

    private function syncByDate(FootballService $football, WorldCupSyncService $sync, int $ligaId, string $date): void
    {
        $fixtures = $football->getFixturesByDate($date);

        if (empty($fixtures['response'])) {
            $this->warn("No hay fixtures para la fecha {$date}");
            return;
        }

        $count = $sync->syncMatches($fixtures['response'], $ligaId);
        $this->info('Partidos sincronizados: ' . count($count));
        $this->info('Requests API usadas hoy: ' . $football->getRequestsUsedToday());

        Log::info("WorldCupSync: Sincronizacion de fecha {$date} ejecutada", ['partidos' => count($count)]);
    }
}