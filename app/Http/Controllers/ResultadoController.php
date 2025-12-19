<?php

namespace App\Http\Controllers;

use App\Models\Votacion;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ResultadoController extends Controller
{
    use AuthorizesRequests;
    
    // RF09: Visualización de resultados
    public function show(Votacion $votacion)
    {
        $totalVotos = $votacion->votos()->count();
        
        $resultados = $votacion->opciones()->withCount('votos')->get()->map(function($opcion) use ($totalVotos) {
            return [
                'nombre' => $opcion->nombre,
                'votos' => $opcion->votos_count,
                'porcentaje' => $totalVotos > 0 ? round(($opcion->votos_count / $totalVotos) * 100, 2) : 0
            ];
        });

        return view('resultados.show', compact('votacion', 'resultados', 'totalVotos'));
    }

    // RF10: Exportar resultados (solo admin)
    public function exportar(Votacion $votacion)
    {
        $this->authorize('viewAny', Votacion::class);

        $resultados = $votacion->opciones()->withCount('votos')->get();
        $totalVotos = $votacion->votos()->count();

        $csv = "Votación: {$votacion->titulo}\n";
        $csv .= "Fecha: " . now()->format('Y-m-d H:i:s') . "\n";
        $csv .= "Total de votos: {$totalVotos}\n\n";
        $csv .= "Opción,Votos,Porcentaje\n";

        foreach ($resultados as $resultado) {
            $porcentaje = $totalVotos > 0 ? round(($resultado->votos_count / $totalVotos) * 100, 2) : 0;
            $csv .= "\"{$resultado->nombre}\",{$resultado->votos_count},{$porcentaje}%\n";
        }

        return response($csv)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', "attachment; filename=resultados_{$votacion->id}.csv");
    }
}
