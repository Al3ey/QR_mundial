<?php
namespace App\Console\Commands;

use App\Services\FootballService;
use Illuminate\Console\Command;

class WarmFootballCache extends Command
{
    protected $signature   = 'football:warm-cache';
    protected $description = 'Precarga datos estáticos del Mundial 2026';

    public function handle(FootballService $football): void
    {
        $this->info('Cargando equipos...');
        $football->getTeams();

        $this->info('Cargando fixtures...');
        $football->getAllFixtures();

        $this->info('✓ Caché listo. Requests usadas hoy: ' . $football->getRequestsUsedToday());
    }
}
