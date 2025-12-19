@extends('layouts.app')

@section('title', $votacion->titulo)

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header text-white" style="background-color: #428765;">
                <h4 class="mb-0">
                    <i class="bi bi-hand-index"></i> {{ $votacion->titulo }}
                </h4>
            </div>
            <div class="card-body">
                @if($votacion->descripcion)
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> {{ $votacion->descripcion }}
                    </div>
                @endif

                <div class="mb-4">
                    <p class="mb-2">
                        <i class="bi bi-calendar-range"></i> 
                        <strong>Período:</strong> 
                        {{ $votacion->fecha_inicio->format('d/m/Y H:i') }} - 
                        {{ $votacion->fecha_fin->format('d/m/Y H:i') }}
                    </p>
                    <p class="mb-2">
                        <i class="bi bi-info-circle"></i> 
                        <strong>Estado:</strong> 
                        <span class="badge bg-{{ $votacion->estado === 'activa' ? 'success' : 'secondary' }}">
                            {{ ucfirst($votacion->estado) }}
                        </span>
                    </p>
                    <p class="mb-0">
                        <i class="bi bi-people"></i> 
                        <strong>Total de votos:</strong> {{ $votacion->votos->count() }}
                    </p>
                </div>

                @if($yaVoto)
                    <!-- El usuario ya votó -->
                    <div class="alert alert-info">
                        <i class="bi bi-check-circle-fill"></i> 
                        <strong>¡Ya has votado en esta votación!</strong><br>
                        Puedes ver los resultados haciendo clic en el botón de abajo.
                    </div>
                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('votaciones.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Volver
                        </a>
                        <a href="{{ route('resultados.show', $votacion) }}" class="btn" style="background-color: #428765; color: white;">
                            <i class="bi bi-bar-chart"></i> Ver Resultados
                        </a>
                    </div>
                @elseif(!$votacion->estaActiva())
                    <!-- La votación no está activa -->
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle"></i> 
                        <strong>Esta votación no está activa.</strong><br>
                        @if($votacion->estado === 'completada')
                            La votación ha finalizado.
                        @else
                            La votación aún no ha comenzado o está inactiva.
                        @endif
                    </div>
                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('votaciones.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Volver
                        </a>
                        <a href="{{ route('resultados.show', $votacion) }}" class="btn btn-primary">
                            <i class="bi bi-bar-chart"></i> Ver Resultados
                        </a>
                    </div>
                @else
                    <!-- RF05: Formulario de votación -->
                <form method="POST" action="{{ route('votaciones.votar', $votacion) }}" id="voteForm">
                    @csrf

                    <h5 class="mb-3">Selecciona tu opción:</h5>

                    @foreach($votacion->opciones as $opcion)
                        <div class="card mb-3 opcion-card" style="cursor: pointer;">
                            <div class="card-body">
                                <div class="form-check">
                                    <input class="form-check-input" 
                                           type="radio" 
                                           name="opcion_id" 
                                           id="opcion_{{ $opcion->id }}" 
                                           value="{{ $opcion->id }}" 
                                           required>
                                    <label class="form-check-label w-100" 
                                           for="opcion_{{ $opcion->id }}" 
                                           style="cursor: pointer;">
                                        <h5 class="mb-1">{{ $opcion->nombre }}</h5>
                                        @if($opcion->descripcion)
                                            <p class="text-muted mb-0">{{ $opcion->descripcion }}</p>
                                        @endif
                                    </label>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <!-- RF06: Prevención de doble voto -->
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle"></i> 
                        <strong>Importante:</strong> Solo puedes votar una vez. 
                        Asegúrate de tu elección antes de confirmar.
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('votaciones.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Volver
                        </a>
                        <button type="submit" class="btn btn-lg" style="background-color: #63a482; color: white;" id="confirmVoteBtn">
                            <i class="bi bi-check-circle"></i> Confirmar Voto
                        </button>
                    </div>
                </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Efecto visual al seleccionar opción
    document.querySelectorAll('.opcion-card').forEach(card => {
        card.addEventListener('click', function() {
            document.querySelectorAll('.opcion-card').forEach(c => {
                c.classList.remove('border-primary', 'bg-light');
            });
            this.classList.add('border-primary', 'bg-light');
            this.querySelector('input[type="radio"]').checked = true;
        });
    });

    // Confirmación antes de votar
    document.getElementById('voteForm').addEventListener('submit', function(e) {
        const selectedOption = document.querySelector('input[name="opcion_id"]:checked');
        if (!selectedOption) {
            e.preventDefault();
            alert('Por favor selecciona una opción antes de votar.');
            return;
        }
        
        const opcionLabel = document.querySelector(`label[for="opcion_${selectedOption.value}"] h5`).textContent;
        if (!confirm(`¿Estás seguro de votar por: "${opcionLabel}"?\n\nEsta acción no se puede deshacer.`)) {
            e.preventDefault();
        }
    });
</script>
@endpush