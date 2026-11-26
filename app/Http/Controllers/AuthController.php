<?php

namespace App\Http\Controllers;

use App\Enums\PerfilUsuario;
use App\Enums\StatusUsuario;
use App\Http\Requests\Auth\RegistrarRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function registrar(RegistrarRequest $request): RedirectResponse
    {
        $usuario = new User($request->validated());
        $usuario->role = PerfilUsuario::Cliente->value; // cadastro público = sempre leitor
        $usuario->save(); // o cast "hashed" já faz o hash da senha

        return redirect()->route('login')
            ->with('sucesso', 'Conta criada com sucesso! Faça seu login.');
    }

    public function logar(Request $request): RedirectResponse
    {
        $credenciais = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credenciais, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'As credenciais fornecidas não correspondem aos nossos registros.'])
                ->onlyInput('email');
        }

        if (Auth::user()->status === StatusUsuario::Bloqueado->value) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withErrors(['email' => 'Sua conta está bloqueada. Procure o balcão de atendimento.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate(); // evita session fixation

        return redirect()->intended(route('dashboard'));
    }

    public function sair(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
