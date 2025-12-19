<?php

namespace App\Http\Controllers;

use App\Models\Voto;
use App\Models\Votacion;
use App\Models\Opcion;
use Illuminate\Http\Request;

class VotoController extends Controller
{
    // RF05: Votar
    public function votar(Request $request, Votacion $votacion)
    {
        // Verificar que la votación esté activa
        if (!$votacion->estaActiva()) {
            return back()->with('error', 'Esta votación no está activa');
        }

        // RF06: Prevenir doble voto
        if (auth()->user()->haVotadoEn($votacion->id)) {
            return back()->with('error', 'Ya has votado en esta votación');
        }

        $validated = $request->validate([
            'opcion_id' => 'required|exists:opciones,id'
        ]);

        // Verificar que la opción pertenezca a esta votación
        $opcion = Opcion::where('id', $validated['opcion_id'])
            ->where('votacion_id', $votacion->id)
            ->firstOrFail();

        Voto::create([
            'user_id' => auth()->id(),
            'votacion_id' => $votacion->id,
            'opcion_id' => $opcion->id
        ]);

        return redirect()->route('resultados.show', $votacion)
            ->with('success', '¡Tu voto ha sido registrado!');
    }
}
