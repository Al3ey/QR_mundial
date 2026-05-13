<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditoriaLog;
use App\Models\User;
use Illuminate\Http\Request;

class AuditoriaLogController extends Controller
{
    public function index(Request $request)
    {
        $logs = AuditoriaLog::with('usuario')
            ->when($request->filled('id_usuario'), fn ($q) => $q->where('id_usuario', $request->id_usuario))
            ->when($request->filled('modulo'), fn ($q) => $q->where('modulo', 'like', '%'.$request->modulo.'%'))
            ->when($request->filled('accion'), fn ($q) => $q->where('accion', 'like', '%'.$request->accion.'%'))
            ->when($request->filled('desde'), fn ($q) => $q->whereDate('created_at', '>=', $request->desde))
            ->when($request->filled('hasta'), fn ($q) => $q->whereDate('created_at', '<=', $request->hasta))
            ->orderByDesc('id_log')
            ->paginate(30)
            ->withQueryString();

        $usuarios = User::orderBy('email')->pluck('email', 'id');

        return view('admin.logs.index', compact('logs', 'usuarios'));
    }

    public function show(AuditoriaLog $log)
    {
        $log->load('usuario');

        return view('admin.logs.show', compact('log'));
    }
}
