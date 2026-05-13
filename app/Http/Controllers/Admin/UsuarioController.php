<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditoriaService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UsuarioController extends Controller
{
    public function index(Request $request)
    {
        $usuarios = User::with('codigoQr')
            ->when($request->filled('buscar'), function ($query) use ($request) {
                $buscar = $request->string('buscar')->toString();

                $query->where(function ($query) use ($buscar) {
                    $query->where('nombre', 'like', "%{$buscar}%")
                        ->orWhere('apellido_paterno', 'like', "%{$buscar}%")
                        ->orWhere('apellido_materno', 'like', "%{$buscar}%")
                        ->orWhere('email', 'like', "%{$buscar}%")
                        ->orWhere('ci', 'like', "%{$buscar}%")
                        ->orWhere('telefono', 'like', "%{$buscar}%");
                });
            })
            ->when($request->filled('rol'), fn ($query) => $query->where('rol', $request->rol))
            ->when($request->filled('estado'), fn ($query) => $query->where('estado', $request->estado))
            ->orderByDesc('id')
            ->paginate(25)
            ->withQueryString();

        $resumen = [
            'total' => User::count(),
            'activos' => User::where('estado', 'activo')->count(),
            'inactivos' => User::where('estado', 'inactivo')->count(),
            'bloqueados' => User::where('estado', 'bloqueado')->count(),
            'admins' => User::where('rol', 'admin')->count(),
            'usuarios' => User::where('rol', 'usuario')->count(),
        ];

        return view('admin.usuarios.index', compact('usuarios', 'resumen'));
    }

    public function show(User $user)
    {
        $user->load('codigoQr')->loadCount('predicciones');

        return view('admin.usuarios.show', compact('user'));
    }

    public function activar(User $user)
    {
        $anteriores = $user->toArray();
        $user->update(['estado' => 'activo']);
        AuditoriaService::registrar('usuarios', 'activar', 'Usuario activado.', User::class, (string) $user->id, $anteriores, $user->fresh()->toArray());

        return back()->with('success', 'Usuario activado correctamente.');
    }

    public function desactivar(Request $request, User $user)
    {
        if ($request->user()->is($user)) {
            return back()->withErrors(['usuario' => 'No puedes desactivar tu propia cuenta.']);
        }

        if ($this->dejariaSinAdminActivo($user)) {
            return back()->withErrors(['usuario' => 'No puedes dejar el sistema sin administradores activos.']);
        }

        $anteriores = $user->toArray();
        $user->update(['estado' => 'inactivo']);
        AuditoriaService::registrar('usuarios', 'desactivar', 'Usuario desactivado.', User::class, (string) $user->id, $anteriores, $user->fresh()->toArray());

        return back()->with('success', 'Usuario desactivado correctamente.');
    }

    public function bloquear(Request $request, User $user)
    {
        if ($request->user()->is($user)) {
            return back()->withErrors(['usuario' => 'No puedes bloquear tu propia cuenta.']);
        }

        if ($this->dejariaSinAdminActivo($user)) {
            return back()->withErrors(['usuario' => 'No puedes dejar el sistema sin administradores activos.']);
        }

        $anteriores = $user->toArray();
        $user->update(['estado' => 'bloqueado']);
        AuditoriaService::registrar('usuarios', 'bloquear', 'Usuario bloqueado.', User::class, (string) $user->id, $anteriores, $user->fresh()->toArray());

        return back()->with('success', 'Usuario bloqueado correctamente.');
    }

    public function cambiarRol(Request $request, User $user)
    {
        $data = $request->validate([
            'rol' => ['required', Rule::in(['admin', 'usuario'])],
        ]);

        if ($user->rol === 'admin' && $data['rol'] === 'usuario' && $user->estado === 'activo' && $this->adminActivos() <= 1) {
            return back()->withErrors(['usuario' => 'No puedes dejar el sistema sin administradores activos.']);
        }

        $anteriores = $user->toArray();
        $user->update(['rol' => $data['rol']]);
        AuditoriaService::registrar('usuarios', 'cambiar_rol', 'Rol de usuario actualizado.', User::class, (string) $user->id, $anteriores, $user->fresh()->toArray());

        return back()->with('success', 'Rol de usuario actualizado correctamente.');
    }

    private function dejariaSinAdminActivo(User $user): bool
    {
        return $user->rol === 'admin'
            && $user->estado === 'activo'
            && $this->adminActivos() <= 1;
    }

    private function adminActivos(): int
    {
        return User::where('rol', 'admin')->where('estado', 'activo')->count();
    }
}
