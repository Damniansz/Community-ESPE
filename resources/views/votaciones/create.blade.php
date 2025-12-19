@extends('layouts.app')

@section('title', 'Crear Votación')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header text-white" style="background-color: #63a482;">
                <h4 class="mb-0">
                    <i class="bi bi-plus-circle"></i> Nueva Votación
                </h4>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('votaciones.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="titulo" class="form-label">
                            <i class="bi bi-card-text"></i> Título de la Votación *
                        </label>
                        <input type="text" 
                               class="form-control @error('titulo') is-invalid @enderror" 
                               id="titulo" 
                               name="titulo" 
                               value="{{ old('titulo') }}" 
                               required>
                        @error('titulo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="descripcion" class="form-label">
                            <i class="bi bi-text-paragraph"></i> Descripción
                        </label>
                        <textarea class="form-control @error('descripcion') is-invalid @enderror" 
                                  id="descripcion" 
                                  name="descripcion" 
                                  rows="3">{{ old('descripcion') }}</textarea>
                        @error('descripcion')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="fecha_inicio" class="form-label">
                                <i class="bi bi-calendar-event"></i> Fecha de Inicio *
                            </label>
                            <input type="datetime-local" 
                                   class="form-control @error('fecha_inicio') is-invalid @enderror" 
                                   id="fecha_inicio" 
                                   name="fecha_inicio" 
                                   value="{{ old('fecha_inicio') }}" 
                                   required>
                            @error('fecha_inicio')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="fecha_fin" class="form-label">
                                <i class="bi bi-calendar-check"></i> Fecha de Fin *
                            </label>
                            <input type="datetime-local" 
                                   class="form-control @error('fecha_fin') is-invalid @enderror" 
                                   id="fecha_fin" 
                                   name="fecha_fin" 
                                   value="{{ old('fecha_fin') }}" 
                                   required>
                            @error('fecha_fin')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <hr class="my-4">

                    <h5 class="mb-3">
                        <i class="bi bi-list-check"></i> Opciones de Votación
                    </h5>

                    <div id="opciones-container">
                        <div class="mb-3 opcion-item">
                            <div class="input-group">
                                <span class="input-group-text">1</span>
                                <input type="text" 
                                       class="form-control" 
                                       name="opciones[0][nombre]" 
                                       placeholder="Nombre de la opción" 
                                       required>
                            </div>
                        </div>
                        <div class="mb-3 opcion-item">
                            <div class="input-group">
                                <span class="input-group-text">2</span>
                                <input type="text" 
                                       class="form-control" 
                                       name="opciones[1][nombre]" 
                                       placeholder="Nombre de la opción" 
                                       required>
                            </div>
                        </div>
                    </div>

                    <button type="button" class="btn btn-secondary mb-3" id="add-opcion">
                        <i class="bi bi-plus"></i> Agregar Opción
                    </button>

                    <hr>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('votaciones.index') }}" class="btn btn-secondary">
                            <i class="bi bi-x-circle"></i> Cancelar
                        </a>
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check-circle"></i> Crear Votación
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let opcionCount = 2;
    
    document.getElementById('add-opcion').addEventListener('click', function() {
        const container = document.getElementById('opciones-container');
        const newOpcion = document.createElement('div');
        newOpcion.className = 'mb-3 opcion-item';
        newOpcion.innerHTML = `
            <div class="input-group">
                <span class="input-group-text">${opcionCount + 1}</span>
                <input type="text" 
                       class="form-control" 
                       name="opciones[${opcionCount}][nombre]" 
                       placeholder="Nombre de la opción" 
                       required>
                <button type="button" class="btn btn-danger remove-opcion">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        `;
        container.appendChild(newOpcion);
        opcionCount++;
    });

    document.addEventListener('click', function(e) {
        if (e.target.closest('.remove-opcion')) {
            e.target.closest('.opcion-item').remove();
        }
    });
</script>
@endpush