<?php

namespace App\Http\Controllers;

use App\Models\Votacion;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class VotacionController extends Controller
{
    use AuthorizesRequests;
    
    // RF04: CRUD de votaciones (solo admin)
    public function index(Request $request)
    {
        $query = Votacion::with('opciones');

        // RF08: Búsqueda por título
        if ($request->filled('q')) {
            $query->where('titulo', 'LIKE', '%' . $request->q . '%')
                  ->orWhere('descripcion', 'LIKE', '%' . $request->q . '%');
        }

        // RF07: Filtros
        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        $votaciones = $query->latest()->paginate(10);
        
        // Actualizar estados automáticamente
        foreach ($votaciones as $votacion) {
            $votacion->actualizarEstado();
        }
        
        return view('votaciones.index', compact('votaciones'));
    }

    public function create()
    {
        $this->authorize('create', Votacion::class);
        return view('votaciones.create');
    }

    public function store(Request $request)
    {
        $this->authorize('create', Votacion::class);
        
        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after:fecha_inicio',
            'opciones' => 'required|array|min:2',
            'opciones.*.nombre' => 'required|string|max:255',
        ]);

        $votacion = Votacion::create([
            'titulo' => $validated['titulo'],
            'descripcion' => $validated['descripcion'],
            'fecha_inicio' => $validated['fecha_inicio'],
            'fecha_fin' => $validated['fecha_fin'],
            'created_by' => auth()->id(),
            'estado' => 'activa'
        ]);

        foreach ($validated['opciones'] as $opcion) {
            $votacion->opciones()->create(['nombre' => $opcion['nombre']]);
        }

        return redirect()->route('votaciones.index')
            ->with('success', 'Votación creada exitosamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(Votacion $votacion)
    {
        // Actualizar estado según las fechas
        $votacion->actualizarEstado();
        
        $votacion->load('opciones');
        $yaVoto = auth()->user()->haVotadoEn($votacion->id);
        
        return view('votaciones.show', compact('votacion', 'yaVoto'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Votacion $votacion)
    {
        $this->authorize('update', $votacion);
        $votacion->load('opciones');
        return view('votaciones.edit', compact('votacion'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Votacion $votacion)
    {
        $this->authorize('update', $votacion);
        
        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after:fecha_inicio',
            'estado' => 'required|in:activa,inactiva,completada',
        ]);

        $votacion->update($validated);

        return redirect()->route('votaciones.index')
            ->with('success', 'Votación actualizada exitosamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Votacion $votacion)
    {
        $this->authorize('delete', $votacion);
        
        $votacion->delete();
        
        return redirect()->route('votaciones.index')
            ->with('success', 'Votación eliminada exitosamente');
    }

    // RF08: Búsqueda
    public function search(Request $request)
    {
        $query = $request->input('q');
        $votaciones = Votacion::where('titulo', 'LIKE', "%{$query}%")
            ->orWhere('descripcion', 'LIKE', "%{$query}%")
            ->paginate(10);

        return view('votaciones.index', compact('votaciones', 'query'));
    }
}
