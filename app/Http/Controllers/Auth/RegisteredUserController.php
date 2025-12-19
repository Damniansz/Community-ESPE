<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        // RF01: Validar correo  @espe.edu.ec
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required', 
                'string', 
                'email', 
                'max:255', 
                'unique:users',
                'regex:/@espe\.edu\.ec$/' // Solo correos @espe.edu.ec
            ],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ], [
            'email.regex' => 'El correo debe ser una dirección @espe.edu.ec'
        ]);

        // RF02: Crear usuario con rol votante por defecto
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'votante', // Rol por defecto
        ]);

        event(new Registered($user));

        Auth::login($user);

        // RF14: Mostrar tutorial en el primer login
        return redirect(route('votaciones.index'))
            ->with('show_tutorial', true);
    }
}
