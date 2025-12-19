<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PerfilController extends Controller
{
    // RF11: Ver y editar perfil
    public function edit()
    {
        return view('perfil.edit', ['user' => auth()->user()]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . auth()->id(),
        ]);

        auth()->user()->update($validated);

        return back()->with('success', 'Perfil actualizado correctamente');
    }

    // RF12: Historial de participación
    public function historial()
    {
        $votos = auth()->user()->votos()
            ->with(['votacion', 'opcion'])
            ->latest()
            ->paginate(10);

        return view('perfil.historial', compact('votos'));
    }
}
