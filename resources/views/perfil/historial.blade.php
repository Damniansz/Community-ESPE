@extends('layouts.app')

@section('title', 'Mi Historial')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card">
            <div class="card-header text-white" style="background-color: #92c3a8;">
                <h4 class="mb-0">
                    <i class="bi bi-clock-history"></i> Historial de Participación
                </h4>
            </div>
            <div class="card-body">
                <!-- Resumen estadístico -->
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="card bg-light text-center">
                            <div class="card-body">
                                <h3 class="display-5" style="color: #428765;">{{ $votos->total() }}</h3>
                                <p class="mb-0">Total de Votos</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-light text-center">
                            <div class="card-body">
                                <h3 class="display-5" style="color: #63a482;">
                                    {{ auth()->user()->votos()->whereHas('votacion', function($q) {
                                        $q->where('estado', 'activa');
                                    })->count() }}
                                </h3>
                                <p class="mb-0">En Votaciones Activas</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-light text-center">
                            <div class="card-body">
                                <h3 class="display-5 text-secondary">
                                    {{ auth()->user()->votos()->whereHas('votacion', function($q) {
                                        $q->where('estado', 'completada');
                                    })->count() }}
                                </h3>
                                <p class="mb-0">En Votaciones Completadas</p>
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <!-- RF12: Lista de votaciones en las que ha participado -->
                <h5 class="mb-3">Mis Votaciones:</h5>

                @forelse($votos as $voto)
                    <div class="card mb-3">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <h5 class="card-title">
                                        {{ $voto->votacion->titulo }}
                                        @if($voto->votacion->estado == 'activa')
                                            <span class="badge bg-success">Activa</span>
                                        @elseif($voto->votacion->estado == 'completada')
                                            <span class="badge bg-secondary">Completada</span>
                                        @else
                                            <span class="badge bg-warning text-dark">Inactiva</span>
                                        @endif
                                    </h5>
                                    
                                    <p class="mb-2">
                                        <i class="bi bi-hand-index" style="color: #428765;"></i> 
                                        <strong>Tu voto:</strong> 
                                        <span class="badge" style="background-color: #428765; color: white;">{{ $voto->opcion->nombre }}</span>
                                    </p>
                                    
                                    <p class="mb-1 text-muted">
                                        <i class="bi bi-calendar"></i> 
                                        Votaste el: {{ $voto->created_at->format('d/m/Y H:i') }}
                                    </p>
                                    
                                    <p class="mb-0 text-muted">
                                        <i class="bi bi-people"></i> 
                                        Total de votos: {{ $voto->votacion->votos->count() }}
                                    </p>
                                </div>
                                <div class="col-md-4 text-end">
                                    <a href="{{ route('resultados.show', $voto->votacion) }}" 
                                       class="btn btn-sm" style="background-color: #92c3a8; color: white;">
                                        <i class="bi bi-bar-chart"></i> Ver Resultados
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="alert alert-info text-center">
                        <i class="bi bi-info-circle"></i> 
                        Aún no has participado en ninguna votación.
                        <br>
                        <a href="{{ route('votaciones.index') }}" class="btn mt-3" style="background-color: #428765; color: white;">
                            <i class="bi bi-list-ul"></i> Ver Votaciones Disponibles
                        </a>
                    </div>
                @endforelse

                <!-- Paginación -->
                @if($votos->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        {{ $votos->links() }}
                    </div>
                @endif

                <hr class="my-4">

                <div class="text-center">
                    <a href="{{ route('votaciones.index') }}" class="btn" style="background-color: #428765; color: white;">
                        <i class="bi bi-arrow-left"></i> Volver a Votaciones
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection