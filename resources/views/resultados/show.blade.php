@extends('layouts.app')

@section('title', 'Resultados - ' . $votacion->titulo)

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card">
            <div class="card-header text-white d-flex justify-content-between align-items-center" style="background-color: #92c3a8;">
                <h4 class="mb-0">
                    <i class="bi bi-bar-chart"></i> Resultados: {{ $votacion->titulo }}
                </h4>
                @if(auth()->user()->isAdmin())
                    <!-- RF10: Exportar resultados -->
                    <a href="{{ route('resultados.exportar', $votacion) }}" class="btn btn-light btn-sm">
                        <i class="bi bi-download"></i> Exportar CSV
                    </a>
                @endif
            </div>
            <div class="card-body">
                @if($votacion->descripcion)
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> {{ $votacion->descripcion }}
                    </div>
                @endif

                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h3 class="display-4" style="color: #428765;">{{ $totalVotos }}</h3>
                                <p class="mb-0">Total de Votos</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h3 class="display-4" style="color: #63a482;">{{ $votacion->opciones->count() }}</h3>
                                <p class="mb-0">Opciones</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- RF09: Visualización de resultados con porcentajes -->
                <h5 class="mb-3">Distribución de Votos:</h5>

                @foreach($resultados as $resultado)
                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="mb-0">{{ $resultado['nombre'] }}</h6>
                            <span class="badge" style="background-color: #428765; color: white;">
                                {{ $resultado['votos'] }} votos ({{ $resultado['porcentaje'] }}%)
                            </span>
                        </div>
                        <div class="progress" style="height: 30px;">
                            <div class="progress-bar progress-bar-striped progress-bar-animated" 
                                 style="background-color: {{ $resultado['porcentaje'] > 50 ? '#63a482' : '#92c3a8' }}; width: {{ $resultado['porcentaje'] }}%"
                                 aria-valuenow="{{ $resultado['porcentaje'] }}" 
                                 aria-valuemin="0" 
                                 aria-valuemax="100">
                                {{ $resultado['porcentaje'] }}%
                            </div>
                        </div>
                    </div>
                @endforeach

                @if($totalVotos == 0)
                    <div class="alert alert-warning text-center">
                        <i class="bi bi-info-circle"></i> Aún no hay votos registrados para esta votación.
                    </div>
                @endif

                <hr class="my-4">

                <div class="text-center">
                    <a href="{{ route('votaciones.index') }}" style="background-color: #428765; color: white;" class="btn btn-primary">
                        <i class= "bi bi-arrow-left"></i> Volver a Votaciones
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection