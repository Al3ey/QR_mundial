<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }

        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $loginValido = Auth::attempt([
            'email' => $request->email,
            'password' => $request->password,
            'estado' => 'activo',
        ]);

        if (!$loginValido) {
            $usuario = User::where('email', $request->email)->first();

            if ($usuario && Hash::check($request->password, $usuario->password) && $usuario->estado !== 'activo') {
                throw ValidationException::withMessages([
                    'email' => 'Tu cuenta esta inactiva o bloqueada. Contacta con el administrador.',
                ]);
            }

            throw ValidationException::withMessages([
                'email' => 'Las credenciales ingresadas no son correctas.',
            ]);
        }

        $request->session()->regenerate();

        return $this->redirectByRole(Auth::user());
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    private function redirectByRole(User $user)
    {
        if ($user->rol === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if (! $user->onboarding_completado) {
            return redirect()->route('onboarding.show');
        }

        return redirect()->route('dashboard');
    }
}
