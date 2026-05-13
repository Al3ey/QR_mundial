<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\CodigoQr;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class RegistroQrController extends Controller
{
    public function mostrarFormulario(string $token)
    {
        $tokenHash = hash('sha256', $token);

        $codigoQr = CodigoQr::where('token_hash', $tokenHash)->first();

        if (!$codigoQr) {
            abort(404, 'El código QR no existe.');
        }

        if (!$codigoQr->estaDisponible()) {
            return view('auth.qr_usado');
        }

        return view('auth.registro_qr', [
            'token' => $token,
            'codigoQr' => $codigoQr,
        ]);
    }

    public function registrar(Request $request, string $token)
    {
        $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'apellido_paterno' => ['required', 'string', 'max:100'],
            'apellido_materno' => ['nullable', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'telefono' => ['nullable', 'string', 'max:30'],
            'ci' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $tokenHash = hash('sha256', $token);

        try {
            $usuario = DB::transaction(function () use ($request, $tokenHash) {
                $codigoQr = CodigoQr::where('token_hash', $tokenHash)
                    ->lockForUpdate()
                    ->first();

                if (!$codigoQr) {
                    abort(404, 'El código QR no existe.');
                }

                if (!$codigoQr->estaDisponible()) {
                    abort(403, 'Este código QR ya fue utilizado.');
                }

                $usuario = User::create([
                    'nombre' => $request->nombre,
                    'apellido_paterno' => $request->apellido_paterno,
                    'apellido_materno' => $request->apellido_materno,
                    'email' => $request->email,
                    'telefono' => $request->telefono,
                    'ci' => $request->ci,
                    'password' => Hash::make($request->password),
                    'rol' => 'usuario',
                    'estado' => 'activo',
                    'fecha_registro' => now(),
                ]);

                $codigoQr->update([
                    'id_usuario' => $usuario->id,
                    'estado' => 'usado',
                    'fecha_uso' => now(),
                ]);

                return $usuario;
            });

            Auth::login($usuario);

            return redirect()->route('onboarding.show');

        } catch (\Throwable $e) {
            return back()->withErrors([
                'qr' => 'No se pudo completar el registro. Puede que este QR ya haya sido utilizado.',
            ]);
        }
    }
}
