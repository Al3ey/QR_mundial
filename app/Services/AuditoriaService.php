<?php

namespace App\Services;

use App\Models\AuditoriaLog;
use Illuminate\Support\Facades\Auth;

class AuditoriaService
{
    public static function registrar(
        string $modulo,
        string $accion,
        ?string $descripcion = null,
        ?string $entidadTipo = null,
        ?string $entidadId = null,
        ?array $datosAnteriores = null,
        ?array $datosNuevos = null
    ): void {
        try {
            $request = request();

            AuditoriaLog::create([
                'id_usuario' => Auth::id(),
                'modulo' => $modulo,
                'accion' => $accion,
                'descripcion' => $descripcion,
                'entidad_tipo' => $entidadTipo,
                'entidad_id' => $entidadId,
                'datos_anteriores' => $datosAnteriores,
                'datos_nuevos' => $datosNuevos,
                'ip' => $request?->ip(),
                'user_agent' => $request?->userAgent(),
                'created_at' => now(),
            ]);
        } catch (\Throwable) {
            report(new \RuntimeException('No se pudo registrar auditoria para '.$modulo.'.'.$accion));
        }
    }
}
