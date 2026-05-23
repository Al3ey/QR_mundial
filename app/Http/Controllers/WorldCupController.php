<?php

namespace App\Http\Controllers;

use App\Models\Prediccion;
use App\Models\Partido;
use App\Services\FootballService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WorldCupController extends Controller
{
    public function __construct(private FootballService $football) {}

    public function index()
    {
        $todayFixtures = $this->football->getTodayFixtures();
        $userId = Auth::id();

        $fixtureIds = collect($todayFixtures['response'] ?? [])->pluck('fixture.id');

        $partidos = Partido::whereIn('id_api_externo', $fixtureIds)->get()->keyBy('id_api_externo');

        $predicciones = Prediccion::where('id_usuario', $userId)
            ->whereIn('id_api_externo', $fixtureIds)
            ->get()
            ->keyBy('id_api_externo');

        return view('worldcup.index', compact('todayFixtures', 'partidos', 'predicciones'));
    }

    public function fixtures()
    {
        $allFixtures = $this->football->getAllFixtures();
        return view('worldcup.fixtures', compact('allFixtures'));
    }

    public function fixturesByDate(Request $request)
    {
        $date = $request->get('date', now()->format('Y-m-d'));
        $fixtures = $this->football->getFixturesByDate($date);
        return view('worldcup.fixtures', compact('fixtures', 'date'));
    }

    public function yesterday()
    {
        $fixtures = $this->football->getYesterdayFixtures();
        return view('worldcup.fixtures', compact('fixtures'));
    }

    public function teams()
    {
        $teams = $this->football->getTeams();
        return view('worldcup.teams', compact('teams'));
    }

    public function storePrediction(Request $request)
    {
        $request->validate([
            'id_partido' => ['required', 'exists:partidos,id_partido'],
            'goles_local_predicho' => ['required', 'integer', 'min:0'],
            'goles_visitante_predicho' => ['required', 'integer', 'min:0'],
            'resultado_predicho' => ['required', 'in:local,empate,visitante'],
        ]);

        $partido = Partido::findOrFail($request->id_partido);

        $limite = $partido->fecha_partido->subMinutes(5);
        if (now()->greaterThan($limite)) {
            return back()->withErrors(['prediccion' => 'El tiempo para hacer predicciones ha finalizado.']);
        }

        $exists = Prediccion::where('id_usuario', Auth::id())
            ->where('id_partido', $request->id_partido)
            ->exists();

        if ($exists) {
            return back()->withErrors(['prediccion' => 'Ya tienes una prediccion para este partido.']);
        }

        Prediccion::create([
            'id_usuario' => Auth::id(),
            'id_partido' => $request->id_partido,
            'id_api_externo' => $partido->id_api_externo,
            'goles_local_predicho' => $request->goles_local_predicho,
            'goles_visitante_predicho' => $request->goles_visitante_predicho,
            'resultado_predicho' => $request->resultado_predicho,
            'puntos_obtenidos' => 0,
            'estado' => 'registrada',
            'fecha_prediccion' => now(),
        ]);

        return redirect()->route('worldcup.index')->with('success', 'Prediccion guardada correctamente.');
    }
}