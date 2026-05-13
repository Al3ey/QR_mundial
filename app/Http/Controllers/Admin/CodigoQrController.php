<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CodigoQr;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CodigoQrController extends Controller
{
    public function index()
    {
        $codigos = CodigoQr::with('usuario')
            ->orderByDesc('id_qr')
            ->get();

        return view('admin.codigos_qr.index', compact('codigos'));
    }

    public function generar(Request $request)
    {
        $request->validate([
            'cantidad' => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        $codigosGenerados = [];

        for ($i = 1; $i <= $request->cantidad; $i++) {
            $token = Str::random(64);

            $codigoQr = CodigoQr::create([
                'codigo' => 'QR-' . strtoupper(Str::random(10)),
                'token_hash' => hash('sha256', $token),
                'estado' => 'disponible',
            ]);

            $url = url('/registro-qr/' . $token);

            $codigosGenerados[] = [
                'codigo' => $codigoQr->codigo,
                'url' => $url,
            ];
        }

        return back()->with('codigos_generados', $codigosGenerados);
    }
}