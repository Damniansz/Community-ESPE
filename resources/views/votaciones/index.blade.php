@extends('layouts.app')

@section('title', 'Votaciones')

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h2><i class="bi bi-list-ul"></i> Votaciones Disponibles</h2>
    </div>
    <div class="col-md-4 text-end">
        @if(auth()->user()->isAdmin())
            <a href="{{ route('votaciones.create') }}" class="btn btn-success">
                <i class="bi bi-plus-circle"></i> Nueva Votación
            </a>
        @endif
    </div>
</div>

<!-- RF08: Búsqueda por título -->
<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('votaciones.index') }}" method="GET" class="row g-3">
            <div class="col-md-5">
                <input type="text" 
                       class="form-control" 
                       name="q" 
                       placeholder="Buscar votación..." 
                       value="{{ request('q') }}">
            </div>
            <!-- RF07: Filtros -->
            <div class="col-md-4">
                <select class="form-select" name="estado">
                    <option value="">Todos los estados</option>
                    <option value="activa" {{ request('estado') == 'activa' ? 'selected' : '' }}>
                        Activas
                    </option>
                    <option value="inactiva" {{ request('estado') == 'inactiva' ? 'selected' : '' }}>
                        Inactivas
                    </option>
                    <option value="completada" {{ request('estado') == 'completada' ? 'selected' : '' }}>
                        Completadas
                    </option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn w-100" style="background-color: #428765; color: white;">
                    <i class="bi bi-search"></i> Buscar
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Lista de votaciones -->
@forelse($votaciones as $votacion)
    <div class="card mb-3">
        <div class="card-body">
            <div class="row">
                <div class="col-md-8">
                    <h5 class="card-title">
                        {{ $votacion->titulo }}
                        @if($votacion->estado == 'activa')
                            <span class="badge" style="background-color: #63a482; color: white;">Activa</span>
                        @elseif($votacion->estado == 'completada')
                            <span class="badge bg-secondary">Completada</span>
                        @else
                            <span class="badge bg-warning text-dark">Inactiva</span>
                        @endif
                    </h5>
                    <p class="card-text text-muted">{{ $votacion->descripcion }}</p>
                    <p class="mb-1">
                        <i class="bi bi-calendar-event"></i> 
                        <strong>Inicio:</strong> {{ $votacion->fecha_inicio->format('d/m/Y H:i') }}
                    </p>
                    <p class="mb-1">
                        <i class="bi bi-calendar-check"></i> 
                        <strong>Fin:</strong> {{ $votacion->fecha_fin->format('d/m/Y H:i') }}
                    </p>
                    <p class="mb-0">
                        <i class="bi bi-people"></i> 
                        <strong>Votos:</strong> {{ $votacion->votos->count() }}
                    </p>
                </div>
                <div class="col-md-4 d-flex align-items-center justify-content-end">
                    <div class="btn-group-vertical w-100" role="group">
                        @if(auth()->user()->haVotadoEn($votacion->id))
                            <a href="{{ route('resultados.show', $votacion) }}" class="btn" style="background-color: #92c3a8; color: white;">
                                <i class="bi bi-bar-chart"></i> Ver Resultados
                            </a>
                            <button class="btn btn-secondary" disabled>
                                <i class="bi bi-check-circle"></i> Ya Votaste
                            </button>
                        @elseif($votacion->estaActiva())
                            <a href="{{ route('votaciones.show', $votacion) }}" class="btn btn-vote" style="background-color: #428765; color: white;">
                                <i class="bi bi-hand-index"></i> Votar Ahora
                            </a>
                        @else
                            <a href="{{ route('resultados.show', $votacion) }}" class="btn" style="background-color: #92c3a8; color: white;">
                                <i class="bi bi-bar-chart"></i> Ver Resultados
                            </a>
                        @endif

                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('votaciones.edit', $votacion) }}" class="btn" style="background-color: #bdddc9; color: #204535;">
                                <i class="bi bi-pencil"></i> Editar
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@empty
    <div class="alert alert-info text-center">
        <i class="bi bi-info-circle"></i> No hay votaciones disponibles en este momento.
    </div>
@endforelse

<!-- Paginación -->
<div class="d-flex justify-content-center">
    {{ $votaciones->links() }}
</div>
@endsection