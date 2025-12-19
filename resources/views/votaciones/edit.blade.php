@extends('layouts.app')

@section('title', 'Editar Votación')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header" style="background-color: #bdddc9;">
                <h4 class="mb-0">
                    <i class="bi bi-pencil-square"></i> Editar Votación
                </h4>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('votaciones.update', $votacion) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="titulo" class="form-label">
                            <i class="bi bi-card-text"></i> Título de la Votación *
                        </label>
                        <input type="text" 
                               class="form-control @error('titulo') is-invalid @enderror" 
                               id="titulo" 
                               name="titulo" 
                               value="{{ old('titulo', $votacion->titulo) }}" 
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
                                  rows="3">{{ old('descripcion', $votacion->descripcion) }}</textarea>
                        @error('descripcion')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="estado" class="form-label">
                            <i class="bi bi-toggle-on"></i> Estado *
                        </label>
                        <select class="form-select @error('estado') is-invalid @enderror" 
                                id="estado" 
                                name="estado" 
                                required>
                            <option value="activa" {{ old('estado', $votacion->estado) == 'activa' ? 'selected' : '' }}>
                                Activa
                            </option>
                            <option value="inactiva" {{ old('estado', $votacion->estado) == 'inactiva' ? 'selected' : '' }}>
                                Inactiva
                            </option>
                            <option value="completada" {{ old('estado', $votacion->estado) == 'completada' ? 'selected' : '' }}>
                                Completada
                            </option>
                        </select>
                        @error('estado')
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
                                   value="{{ old('fecha_inicio', $votacion->fecha_inicio->format('Y-m-d\TH:i')) }}" 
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
                                   value="{{ old('fecha_fin', $votacion->fecha_fin->format('Y-m-d\TH:i')) }}" 
                                   required>
                            @error('fecha_fin')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <hr class="my-4">

                    <!-- Mostrar opciones existentes (solo lectura si ya hay votos) -->
                    <h5 class="mb-3">
                        <i class="bi bi-list-check"></i> Opciones de Votación
                    </h5>

                    @if($votacion->votos->count() > 0)
                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle"></i> 
                            No se pueden modificar las opciones porque ya hay votos registrados.
                        </div>
                        @foreach($votacion->opciones as $opcion)
                            <div class="card mb-2">
                                <div class="card-body">
                                    <strong>{{ $opcion->nombre }}</strong>
                                    <span class="badge float-end" style="background-color: #92c3a8; color: white;">
                                        {{ $opcion->votos->count() }} votos
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i> 
                            Para editar opciones, primero elimina esta votación y crea una nueva.
                        </div>
                        @foreach($votacion->opciones as $opcion)
                            <div class="card mb-2">
                                <div class="card-body">
                                    {{ $opcion->nombre }}
                                </div>
                            </div>
                        @endforeach
                    @endif

                    <hr class="my-4">

                    <div class="d-flex justify-content-between">
                        <div>
                            <a href="{{ route('votaciones.index') }}" class="btn btn-secondary">
                                <i class="bi bi-x-circle"></i> Cancelar
                            </a>
                            @if($votacion->votos->count() == 0)
                                <button type="button" 
                                        class="btn btn-danger" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#deleteModal">
                                    <i class="bi bi-trash"></i> Eliminar
                                </button>
                            @endif
                        </div>
                        <button type="submit" class="btn" style="background-color: #bdddc9; color: #204535;">
                            <i class="bi bi-check-circle"></i> Guardar Cambios
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal de confirmación para eliminar -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="bi bi-exclamation-triangle"></i> Confirmar Eliminación
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>¿Estás seguro de que deseas eliminar esta votación?</p>
                <p class="text-danger"><strong>Esta acción no se puede deshacer.</strong></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <form method="POST" action="{{ route('votaciones.destroy', $votacion) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash"></i> Eliminar
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection