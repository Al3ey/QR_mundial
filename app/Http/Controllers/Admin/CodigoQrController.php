<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CodigoQr;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\SvgWriter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Services\AuditoriaService;

class CodigoQrController extends Controller
{
    public function index()
    {
        $codigos = CodigoQr::with(['usuario', 'generadoPor'])
            ->orderByDesc('id_qr')
            ->paginate(25);

        $resumen = [
            'total' => CodigoQr::count(),
            'disponibles' => CodigoQr::where('estado', 'disponible')->count(),
            'usados' => CodigoQr::where('estado', 'usado')->count(),
            'bloqueados' => CodigoQr::where('estado', 'bloqueado')->count(),
            'deshabilitados' => CodigoQr::where('estado', 'deshabilitado')->count(),
        ];

        return view('admin.codigos_qr.index', compact('codigos', 'resumen'));
    }

    public function generar(Request $request)
    {
        $request->validate([
            'cantidad' => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        $codigosGenerados = [];

        for ($i = 1; $i <= $request->cantidad; $i++) {
            $token = $this->generarTokenUnico();
            $codigo = $this->generarCodigoUnico();
            $url = url('/registro-qr/'.$token);
            $rutaImagen = $this->guardarQrSvg($codigo, $url);

            $codigoQr = CodigoQr::create([
                'codigo' => $codigo,
                'token_hash' => hash('sha256', $token),
                'token_encriptado' => Crypt::encryptString($token),
                'estado' => 'disponible',
                'ruta_imagen_qr' => $rutaImagen,
                'generado_por' => $request->user()->id,
                'fecha_generacion' => now(),
            ]);

            $codigosGenerados[] = [
                'id_qr' => $codigoQr->id_qr,
                'codigo' => $codigoQr->codigo,
                'url' => $url,
                'imagen_url' => $codigoQr->imagenUrl(),
            ];
        }

        AuditoriaService::registrar('codigos_qr', 'generar', 'Lote de QRs generado.', null, null, null, ['cantidad' => $request->cantidad]);

        return back()
            ->with('success', 'QRs generados correctamente.')
            ->with('codigos_generados', $codigosGenerados);
    }

    public function show(CodigoQr $codigoQr)
    {
        $codigoQr->load(['usuario', 'generadoPor']);

        return view('admin.codigos_qr.show', [
            'codigoQr' => $codigoQr,
            'urlRegistro' => $this->urlRegistroDesdeQr($codigoQr),
        ]);
    }

    public function descargar(CodigoQr $codigoQr)
    {
        if (!$codigoQr->ruta_imagen_qr || !Storage::disk('public')->exists($codigoQr->ruta_imagen_qr)) {
            return back()->withErrors(['qr' => 'Este codigo QR no tiene una imagen disponible para descargar.']);
        }

        AuditoriaService::registrar('codigos_qr', 'descargar', 'QR descargado.', CodigoQr::class, (string) $codigoQr->id_qr, null, $codigoQr->toArray());

        return Storage::disk('public')->download(
            $codigoQr->ruta_imagen_qr,
            $codigoQr->codigo.'.svg',
            ['Content-Type' => 'image/svg+xml']
        );
    }

    public function bloquear(CodigoQr $codigoQr)
    {
        if ($codigoQr->estado !== 'disponible') {
            return back()->withErrors(['qr' => 'Solo se pueden bloquear codigos QR disponibles.']);
        }

        $anteriores = $codigoQr->toArray();
        $codigoQr->update(['estado' => 'bloqueado']);
        AuditoriaService::registrar('codigos_qr', 'bloquear', 'Codigo QR bloqueado.', CodigoQr::class, (string) $codigoQr->id_qr, $anteriores, $codigoQr->fresh()->toArray());

        return back()->with('success', 'Codigo QR bloqueado correctamente.');
    }

    public function reactivar(CodigoQr $codigoQr)
    {
        if ($codigoQr->estado === 'usado') {
            return back()->withErrors(['qr' => 'No se puede reactivar un QR usado.']);
        }

        if ($codigoQr->estado !== 'bloqueado' || $codigoQr->id_usuario !== null || $codigoQr->fecha_uso !== null) {
            return back()->withErrors(['qr' => 'Solo se pueden reactivar QRs bloqueados sin usuario ni fecha de uso.']);
        }

        $anteriores = $codigoQr->toArray();
        $codigoQr->update(['estado' => 'disponible']);
        AuditoriaService::registrar('codigos_qr', 'reactivar', 'Codigo QR reactivado.', CodigoQr::class, (string) $codigoQr->id_qr, $anteriores, $codigoQr->fresh()->toArray());

        return back()->with('success', 'Codigo QR reactivado correctamente.');
    }

    public function deshabilitar(CodigoQr $codigoQr)
    {
        if ($codigoQr->estado === 'usado') {
            return back()->withErrors(['qr' => 'No se puede deshabilitar un QR usado.']);
        }

        if (!in_array($codigoQr->estado, ['disponible', 'bloqueado'], true) || $codigoQr->id_usuario !== null || $codigoQr->fecha_uso !== null) {
            return back()->withErrors(['qr' => 'Solo se pueden deshabilitar QRs disponibles o bloqueados sin uso.']);
        }

        $anteriores = $codigoQr->toArray();
        $codigoQr->update(['estado' => 'deshabilitado']);
        AuditoriaService::registrar('codigos_qr', 'deshabilitar', 'Codigo QR deshabilitado.', CodigoQr::class, (string) $codigoQr->id_qr, $anteriores, $codigoQr->fresh()->toArray());

        return back()->with('success', 'Codigo QR deshabilitado correctamente.');
    }

    public function restaurar(CodigoQr $codigoQr)
    {
        if ($codigoQr->estado !== 'deshabilitado' || $codigoQr->id_usuario !== null || $codigoQr->fecha_uso !== null) {
            return back()->withErrors(['qr' => 'Solo se pueden restaurar QRs deshabilitados sin usuario ni fecha de uso.']);
        }

        $anteriores = $codigoQr->toArray();
        $codigoQr->update(['estado' => 'disponible']);
        AuditoriaService::registrar('codigos_qr', 'restaurar', 'Codigo QR restaurado.', CodigoQr::class, (string) $codigoQr->id_qr, $anteriores, $codigoQr->fresh()->toArray());

        return back()->with('success', 'Codigo QR restaurado correctamente.');
    }

    private function generarCodigoUnico(): string
    {
        do {
            $codigo = 'QR-'.strtoupper(Str::random(10));
        } while (CodigoQr::where('codigo', $codigo)->exists());

        return $codigo;
    }

    private function generarTokenUnico(): string
    {
        do {
            $token = Str::random(64);
            $tokenHash = hash('sha256', $token);
        } while (CodigoQr::where('token_hash', $tokenHash)->exists());

        return $token;
    }

    private function guardarQrSvg(string $codigo, string $url): string
    {
        $qrCode = new QrCode(
            data: $url,
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::High,
            size: 420,
            margin: 16,
            roundBlockSizeMode: RoundBlockSizeMode::Margin
        );

        $result = (new SvgWriter())->write($qrCode);
        $ruta = 'qrs/'.$codigo.'.svg';

        Storage::disk('public')->put($ruta, $result->getString());

        return $ruta;
    }

    private function urlRegistroDesdeQr(CodigoQr $codigoQr): ?string
    {
        if (!$codigoQr->token_encriptado) {
            return null;
        }

        try {
            return url('/registro-qr/'.Crypt::decryptString($codigoQr->token_encriptado));
        } catch (\Throwable) {
            return null;
        }
    }
}
