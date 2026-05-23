<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class FootballService
{
    private const LEAGUE_ID = 1;
    private const SEASON    = 2026;

    private const TTL = [
        'static' => 60 * 60 * 24,
        'daily'  => 60 * 60 * 6,
    ];

    private function get(string $endpoint, array $params = [], int $ttl = self::TTL['daily']): array
    {
        $cacheKey = 'wc2026_' . $endpoint . '_' . md5(serialize($params));

        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        $used = Cache::get('apifootball_requests_today', 0);
        if ($used >= 90) {
            Log::warning("API-Football: límite cerca ({$used}/100).");
            return Cache::get($cacheKey, []);
        }

        $response = Http::withHeaders([
            'x-apisports-key' => config('services.apifootball.key'),
        ])->get(config('services.apifootball.url') . '/' . $endpoint, $params);

        if (!$response->successful()) {
            Log::error("API-Football {$response->status()} en {$endpoint}");
            return [];
        }

        $data = $response->json();
        Cache::put($cacheKey, $data, $ttl);

        Cache::put(
            'apifootball_requests_today',
            $used + 1,
            now()->endOfDay()->diffInSeconds(now())
        );

        return $data;
    }

    private function getLigaId(): int
    {
        $liga = \App\Models\Liga::where('nombre', 'Copa Mundial 2026')->first();
        return $liga?->id_liga ?? 0;
    }

    public function getTeams(): array
    {
        return $this->get('teams', [
            'league' => self::LEAGUE_ID,
            'season' => self::SEASON,
        ], self::TTL['static']);
    }

    public function syncTeams(): array
    {
        $data = $this->getTeams();
        $ligaId = $this->getLigaId();

        if (!empty($data['response']) && $ligaId > 0) {
            $sync = app(WorldCupSyncService::class);
            return $sync->syncTeams($data['response'], $ligaId);
        }

        return [];
    }

    public function getAllFixtures(): array
    {
        return $this->get('fixtures', [
            'league' => self::LEAGUE_ID,
            'season' => self::SEASON,
        ], self::TTL['static']);
    }

    public function syncAllFixtures(): array
    {
        $data = $this->getAllFixtures();
        $ligaId = $this->getLigaId();

        if (!empty($data['response']) && $ligaId > 0) {
            $sync = app(WorldCupSyncService::class);
            $teamsData = $this->getTeams();
            if (!empty($teamsData['response'])) {
                $sync->syncTeams($teamsData['response'], $ligaId);
            }
            return $sync->syncMatches($data['response'], $ligaId);
        }

        return [];
    }

    public function getTodayFixtures(): array
    {
        return $this->get('fixtures', [
            'league' => self::LEAGUE_ID,
            'season' => self::SEASON,
            'date'   => now()->format('Y-m-d'),
        ], self::TTL['daily']);
    }

    public function getYesterdayFixtures(): array
    {
        return $this->get('fixtures', [
            'league' => self::LEAGUE_ID,
            'season' => self::SEASON,
            'date'   => now()->subDay()->format('Y-m-d'),
        ], self::TTL['static']);
    }

    public function getFixturesByDate(string $date): array
    {
        $ttl = $date < now()->format('Y-m-d')
            ? self::TTL['static']
            : self::TTL['daily'];

        return $this->get('fixtures', [
            'league' => self::LEAGUE_ID,
            'season' => self::SEASON,
            'date'   => $date,
        ], $ttl);
    }

    public function getRequestsUsedToday(): int
    {
        return Cache::get('apifootball_requests_today', 0);
    }
}